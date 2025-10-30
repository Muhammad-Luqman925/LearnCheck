<?php

namespace App\Services;

use App\Models\Question;
use App\Models\QuizSession;
use App\Models\QuizAnswer;
use Illuminate\Support\Facades\Log;
class AdaptiveEngine
{
    /**
     * Evaluasi hasil terakhir dan tentukan langkah berikutnya.
     */
    public static function evaluateNextStep(QuizSession $session, QuizAnswer $lastAnswer)
    {
        $currentLevel = $session->current_level; // ✅ disesuaikan dengan kolom di DB
        $extra = $session->extra_question ?? false;
        $isCorrect = $lastAnswer->is_correct_answer && $lastAnswer->is_correct_reason;

           $session->current_question_index = $session->answers()
        ->whereHas('question', fn($q) => $q->where('topic_id', self::getCurrentTopicId($session)))
        ->count();

        switch ($currentLevel) {
            // =========================
            // 🔹 LEVEL SEDANG
            // =========================
            case 'sedang':
                if ($isCorrect) {
                    $session->current_level = 'sulit';
                    $session->extra_question = false;
                } else {
                    $session->current_level = 'mudah';
                    $session->extra_question = false;
                }
                break;

            // =========================
            // 🔹 LEVEL SULIT
            // =========================
            case 'sulit':
                if ($isCorrect) {
                    if (!$extra) {
                        return self::moveToNextTopic($session, 'paham');
                    } else {
                        return self::moveToNextTopic($session, 'paham_setelah_revisi');
                    }
                } else {
                    if (!$extra) {
                        $session->extra_question = true;
                    } else {
                        return self::moveToNextTopic($session, 'miskonsepsi');
                    }
                }
                break;

            // =========================
            // 🔹 LEVEL MUDAH
            // =========================
            case 'mudah':
                if ($isCorrect) {
                    if (!$extra) {
                        $session->extra_question = true;
                    } else {
                        return self::moveToNextTopic($session, 'paham_dasar');
                    }
                } else {
                    if (!$extra) {
                        $session->extra_question = true;
                    } else {
                        return self::moveToNextTopic($session, 'tidak_paham');
                    }
                }
                break;
        }

        $session->save();
        return self::nextQuestion($session);
    }

    /**
     * Ambil soal berikutnya berdasarkan topik & level aktif.
     */
    /**
 * Ambil soal berikutnya berdasarkan topik & level aktif.
 */
    public static function nextQuestion(QuizSession $session)
        {
            $topicId = self::getCurrentTopicId($session);
            $level = $session->current_level ?? 'sedang';

            // 🔹 Inisialisasi topik kalau belum ada
            if (!$topicId) {
                $quiz = $session->quiz()->with('topics')->first();
                if (!$quiz || $quiz->topics->isEmpty()) {
                    Log::warning("AdaptiveEngine: Tidak ada topik untuk quiz {$session->quiz_id}");
                    return null;
                }

                $session->topic_order = $quiz->topics->pluck('id')->values()->toArray();
                $session->current_topic_index = 0;
                $topicId = $session->topic_order[0];
                $session->save();
            }

            // 🔹 Ambil ID soal yang sudah dijawab
            $answeredIds = $session->answers()->pluck('question_id')->toArray();

            // 🔹 Hitung jumlah soal per topik yang sudah dijawab
            $answeredInTopic = $session->answers()
                ->whereHas('question', fn($q) => $q->where('topic_id', $topicId))
                ->count();

            // 🔹 Batasi 3 soal per topik
            if ($answeredInTopic >= 3) {
                Log::info("AdaptiveEngine: Batas soal per topik tercapai, pindah ke topik berikutnya");
                return self::moveToNextTopic($session);
            }

            // 🔹 Ambil semua soal di level & topik ini
            $availableQuestions = Question::where('topic_id', $topicId)
                ->where('difficulty', $level)
                ->whereNotIn('id', $answeredIds)
                ->orderBy('id', 'asc') // ✅ urutkan berdasarkan ID agar tidak lompat
                ->get();

            // 🔸 Kalau belum ada soal dijawab, acak urutan awal 1x
            if ($answeredInTopic === 0) {
                $availableQuestions = $availableQuestions->shuffle(fn() => random_int(-1, 1));
            }

            // 🔹 Ambil soal berikutnya (urutan stabil)
            $question = $availableQuestions->first();

            // 🔸 Fallback ke level lain kalau level habis
            if (!$question) {
                $fallbackLevels = ['sedang', 'mudah', 'sulit'];
                foreach ($fallbackLevels as $tryLevel) {
                    $availableQuestions = Question::where('topic_id', $topicId)
                        ->where('difficulty', $tryLevel)
                        ->whereNotIn('id', $answeredIds)
                        ->orderBy('id', 'asc')
                        ->get();

                    if ($availableQuestions->isNotEmpty()) {
                        $question = $availableQuestions->first();
                        break;
                    }
                }
            }

            // 🚧 Kalau soal benar-benar habis → pindah topik
            if (!$question) {
                Log::info("AdaptiveEngine: Semua soal di topik {$topicId} telah terjawab, pindah ke topik berikutnya");
                return self::moveToNextTopic($session);
            }

            // 🔹 Update index agar stabil
            $session->current_question_index = $answeredInTopic;
            $session->save();

            Log::info("AdaptiveEngine: Ambil soal #{$question->id} (Topik {$topicId}, Level {$level})");
            return $question;
        }



    /**
     * Pindah ke topik berikutnya.
     */
    public static function moveToNextTopic(QuizSession $session, $status = 'selesai')
        {
            $topics = $session->topic_order ?? [];
            $currentIndex = $session->current_topic_index ?? 0;

            // Simpan hasil diagnostic kalau ada relasi
            if (method_exists($session, 'diagnostics') && !empty($topics)) {
                $session->diagnostics()->create([
                    'topic_id' => $topics[$currentIndex] ?? null,
                    'status' => $status,
                ]);
            }

            $nextIndex = $currentIndex + 1;

            if (!empty($topics) && $nextIndex < count($topics)) {
                $session->current_topic_index = $nextIndex;
                $session->current_question_index = 0;
                $session->current_level = 'sedang'; // reset level ke default
                $session->extra_question = false;
                $session->save();

                Log::info("AdaptiveEngine: Pindah ke topik index {$nextIndex}");
                return self::nextQuestion($session);
            }

            // Semua topik selesai
            $session->finished_at = now();
            $session->save();
            return null;
        }

    /**
     * Ambil ID topik aktif dari urutan topic_order.
     */
    private static function getCurrentTopicId(QuizSession $session)
        {
            $topics = $session->topic_order ?? [];

            if (empty($topics)) {
                $quiz = $session->quiz()->with('topics')->first();
                $topics = $quiz?->topics?->pluck('id')->values()->toArray() ?? [];
                $session->topic_order = $topics;
                $session->save();
            }

            return $topics[$session->current_topic_index] ?? null;
        }
}
