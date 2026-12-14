<?php

namespace App\Services;

use App\Models\Question;
use App\Models\QuizSession;
use App\Models\QuizAnswer;
use Illuminate\Support\Facades\Log;

class AdaptiveEngine
{
    public const MAX_QUESTIONS = 15;

    public const MAX_QUESTIONS_PER_TOPIC = 3;

    public static function calculateDiagnosticScore(QuizAnswer $answer): int
    {
        return DiagnosticScoringService::calculateScore($answer);
    }

    public static function evaluateNextStep(QuizSession $session, QuizAnswer $lastAnswer)
    {
        // 1. Hitung & simpan skor diagnostik (Opsi B)
        $score = self::calculateDiagnosticScore($lastAnswer);
        $lastAnswer->diagnostic_score = $score;
        $lastAnswer->save();

        // 2. Cek limit global 15 soal -> langsung hentikan sesi kuis
        if ($session->answers()->count() >= self::MAX_QUESTIONS) {
            return self::finishSession($session, 'Limit Maksimal Tercapai');
        }

        // 3. Cek stabilitas (2 skor berturut-turut sama atau >= 3 soal di topik ini)
        if (self::isStable($session, $lastAnswer)) {
            return self::moveToNextTopic($session, self::getCategoryName($score));
        }

        // 4. Update level kesulitan adaptif
        if ($score === 3) {
            $session->current_level = 'sulit';
            $session->extra_question = false;
        } elseif ($score === 2) {
            $session->extra_question = true;
        } else {
            $session->current_level = 'mudah';
            $session->extra_question = false;
        }

        $session->save();

        return self::nextQuestion($session, $lastAnswer->question_id);
    }

    /**
     * Cek apakah diagnosis di topik aktif sudah stabil.
     */
    private static function isStable(QuizSession $session, QuizAnswer $lastAnswer): bool
    {
        $topicId = $lastAnswer->question?->topic_id;
        if (! $topicId) {
            return true;
        }

        $topicAnswers = QuizAnswer::query()
            ->select('quiz_answers.id', 'quiz_answers.diagnostic_score')
            ->join('questions', 'questions.id', '=', 'quiz_answers.question_id')
            ->where('quiz_answers.quiz_session_id', $session->id)
            ->where('questions.topic_id', $topicId)
            ->orderByDesc('quiz_answers.id')
            ->get();

        if ($topicAnswers->count() >= self::MAX_QUESTIONS_PER_TOPIC) {
            return true;
        }

        $previousAnswer = $topicAnswers->firstWhere('id', '<', $lastAnswer->id);

        if ($previousAnswer && (int) $lastAnswer->diagnostic_score === (int) $previousAnswer->diagnostic_score) {
            return true;
        }

        return false;
    }

    public static function nextQuestion(QuizSession $session, $excludeId = null)
    {
        if ($session->answers()->count() >= self::MAX_QUESTIONS) {
            return self::finishSession($session, 'Limit Maksimal Tercapai');
        }

        $topicId = self::getCurrentTopicId($session);
        if (! $topicId) {
            return self::finishSession($session, 'Selesai');
        }

        $level = $session->current_level ?? 'sedang';
        $answeredIds = $session->answers()->pluck('question_id')->filter()->toArray();
        if ($excludeId) {
            $answeredIds[] = $excludeId;
        }

        $question = Question::active()
            ->where('topic_id', $topicId)
            ->where('difficulty', $level)
            ->whereNotIn('id', $answeredIds)
            ->first();

        // Fallback ke level lain di topik yang sama
        if (! $question) {
            $question = Question::active()
                ->where('topic_id', $topicId)
                ->whereNotIn('id', $answeredIds)
                ->first();
        }

        if (! $question) {
            return self::moveToNextTopic($session, 'Soal Habis');
        }

        return $question;
    }

    public static function moveToNextTopic(QuizSession $session, string $status = 'selesai')
    {
        $topics = is_array($session->topic_order) ? $session->topic_order : [];
        $currentIndex = (int) $session->current_topic_index;

        if (isset($topics[$currentIndex])) {
            $session->diagnostics()->updateOrCreate(
                ['topic_id' => $topics[$currentIndex]],
                ['status' => $status]
            );
        }

        $nextIndex = $currentIndex + 1;

        if ($nextIndex < count($topics) && $session->answers()->count() < self::MAX_QUESTIONS) {
            $session->current_topic_index = $nextIndex;
            $session->current_level = 'sedang';
            $session->extra_question = false;
            $session->save();

            return self::nextQuestion($session);
        }

        $session->finished_at = now();
        $session->save();
        QuizStandingService::forgetQuizCache($session->quiz_id);

        return null;
    }

    public static function finishSession(QuizSession $session, string $status = 'Selesai'): null
    {
        $topics = is_array($session->topic_order) ? $session->topic_order : [];
        $currentIndex = (int) $session->current_topic_index;

        if (isset($topics[$currentIndex])) {
            $session->diagnostics()->updateOrCreate(
                ['topic_id' => $topics[$currentIndex]],
                ['status' => $status]
            );
        }

        if (! $session->finished_at) {
            $session->finished_at = now();
            $session->save();
            QuizStandingService::forgetQuizCache($session->quiz_id);
        }

        return null;
    }

    private static function getCategoryName(int $score): string
    {
        return DiagnosticScoringService::scoreMeta($score)['category'];
    }

    private static function getCurrentTopicId(QuizSession $session): ?int
    {
        $topics = is_array($session->topic_order) ? $session->topic_order : [];

        return $topics[$session->current_topic_index] ?? null;
    }
}