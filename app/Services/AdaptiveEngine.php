<?php

namespace App\Services;

use App\Models\Question;
use App\Models\QuizSession;
use App\Models\QuizAnswer;
use Illuminate\Support\Facades\Log;

class AdaptiveEngine
{

    public static function calculateDiagnosticScore(QuizAnswer $answer)
    {
        $C = $answer->is_correct_answer ? 1 : 0; 
        $K1 = $answer->confidence_concept === 'Yakin' ? 1 : 0; 
        $R = $answer->is_correct_reason ? 1 : 0; 
        $K2 = $answer->confidence_reason === 'Yakin' ? 1 : 0; 

        if ($C && $R && $K1 && $K2) return 3; // Sound Understanding
        if ($C && $R && (!$K1 || !$K2)) return 2; // Partial Understanding
        if (!$C && !$R && (!$K1 || !$K2)) return 1; // Weak Misconception
        return 0; // Strong Misconception
    }

    public static function evaluateNextStep(QuizSession $session, QuizAnswer $lastAnswer)
    {
        // 1. Hitung & Simpan skor diagnostik
        $score = self::calculateDiagnosticScore($lastAnswer);
        $lastAnswer->diagnostic_score = $score;
        $lastAnswer->save();

        // 🔥 FIX 1: CEK LIMIT GLOBAL 15 SOAL (Dahulukan agar tidak tembus soal 16)
        if ($session->answers()->count() >= 15) {
            return self::moveToNextTopic($session, 'Limit Maksimal Tercapai');
        }

        // 🔥 FIX 2: CEK STABILITAS (Langsung pindah jika 2 jawaban sama berturut-turut)
        if (self::isStable($session, $lastAnswer)) {
            return self::moveToNextTopic($session, self::getCategoryName($score));
        }

        // 3. Logika Update Level (Hanya jalan jika belum stabil & kuota masih ada)
        if ($score == 3) {
            $session->current_level = 'sulit';
            $session->extra_question = false;
        } elseif ($score == 2) {
            $session->extra_question = true; 
        } else {
            $session->current_level = 'mudah';
            $session->extra_question = false;
        }

        $session->save();
        return self::nextQuestion($session, $lastAnswer->question_id);
    }

    /**
     * Cek apakah diagnosis sudah stabil (2x berturut-turut skornya sama).
     */
    private static function isStable(QuizSession $session, QuizAnswer $lastAnswer)
    {
        $topicId = $lastAnswer->question->topic_id;

        // Ambil jawaban sebelumnya di topik yang sama
        $previousAnswer = QuizAnswer::where('quiz_session_id', $session->id)
            ->whereHas('question', fn($q) => $q->where('topic_id', $topicId))
            ->where('id', '<', $lastAnswer->id)
            ->orderBy('id', 'desc')
            ->first();

        // Jika skor sekarang SAMA dengan skor sebelumnya -> STABIL
        if ($previousAnswer && (int)$lastAnswer->diagnostic_score === (int)$previousAnswer->diagnostic_score) {
            return true; 
        }

        // Hitung total jawaban di topik ini
        $answeredInTopic = QuizAnswer::where('quiz_session_id', $session->id)
            ->whereHas('question', fn($q) => $q->where('topic_id', $topicId))
            ->count();

        // 🔥 FIX 3: Batas per topik (agar tidak menghabiskan jatah topik lain)
        if ($answeredInTopic >= 3) {
            return true;
        }

        return false;
    }

    public static function nextQuestion(QuizSession $session, $excludeId = null)
    {
        $topicId = self::getCurrentTopicId($session);
        $level = $session->current_level ?? 'sedang';
        $answeredIds = $session->answers()->pluck('question_id')->toArray();
        if ($excludeId) $answeredIds[] = $excludeId;

        $question = Question::where('topic_id', $topicId)
            ->where('difficulty', $level)
            ->whereNotIn('id', $answeredIds)
            ->first();

        // Fallback jika soal di level tertentu habis
        if (!$question) {
            $question = Question::where('topic_id', $topicId)
                ->whereNotIn('id', $answeredIds)
                ->first();
        }

        if (!$question) {
            return self::moveToNextTopic($session, 'Soal Habis');
        }

        return $question;
    }

    public static function moveToNextTopic(QuizSession $session, $status = 'selesai')
    {
        $topics = $session->topic_order;
        $currentIndex = $session->current_topic_index;

        // Simpan hasil diagnosis topik ke database
        if (isset($topics[$currentIndex])) {
            $session->diagnostics()->updateOrCreate(
                ['topic_id' => $topics[$currentIndex]],
                ['status' => $status]
            );
        }

        $nextIndex = $currentIndex + 1;
        
        // Pindah ke topik berikutnya jika masih ada jatah topik
        if ($nextIndex < count($topics)) {
            $session->current_topic_index = $nextIndex;
            $session->current_level = 'sedang'; 
            $session->extra_question = false;
            $session->save();
            return self::nextQuestion($session);
        }

        // Jika semua topik selesai atau limit global tercapai
        $session->finished_at = now();
        $session->save();
        return null;
    }

    private static function getCategoryName($score) {
        $labels = [3 => 'Sound', 2 => 'Partial', 1 => 'Weak Misconception', 0 => 'Strong Misconception'];
        return $labels[$score] ?? 'Undetermined';
    }

    private static function getCurrentTopicId(QuizSession $session) {
        $topics = $session->topic_order;
        return $topics[$session->current_topic_index] ?? null;
    }
}