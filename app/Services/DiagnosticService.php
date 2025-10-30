<?php

namespace App\Services;

use App\Models\QuizSession;
use App\Models\Diagnostic;
use Illuminate\Support\Collection;

class DiagnosticService
{
    /**
     * Hitung dan simpan hasil diagnosis per topik dari jawaban mahasiswa.
     */
    public static function analyze(QuizSession $session): void
    {
        // Ambil semua jawaban mahasiswa yang terkait sesi ini
        $answers = $session->answers()->with('question')->get();

        // Group berdasarkan topik
        $byTopic = $answers->groupBy(fn($ans) => $ans->question->topic_id);

        foreach ($byTopic as $topicId => $topicAnswers) {
            // Hitung total skor dalam 1 topik
            $totalScore = 0;
            $count = $topicAnswers->count();

            foreach ($topicAnswers as $ans) {
                $totalScore += self::calculateScore($ans);
            }

            $average = $count > 0 ? $totalScore / $count : 0;

            // Tentukan kategori akhir berdasarkan skor rata-rata
            $status = self::determineStatus($average);

            // Simpan hasil diagnosis per topik
            Diagnostic::create([
                'quiz_session_id' => $session->id,
                'topic_id' => $topicId,
                'average_score' => round($average, 2),
                'status' => $status,
            ]);
        }

        // Tandai sesi telah selesai
        $session->finished_at = now();
        $session->save();
    }

    /**
     * Hitung skor per soal berdasarkan kombinasi 4-tier.
     */
    public static function calculateScore($answer): int
    {
        $tier1 = $answer->is_correct_answer;
        $tier3 = $answer->is_correct_reason;

        $confidenceAnswer = $answer->confidence_concept;
        $confidenceReason = $answer->confidence_reason;

        $isConfident = in_array($confidenceAnswer, ['Sangat yakin', 'Yakin']) &&
                       in_array($confidenceReason, ['Sangat yakin', 'Yakin']);

        // ---- LOGIKA PENILAIAN 0–3 ----
        if ($tier1 && $tier3) {
            // Tier-1 & Tier-3 benar
            return 3; // Paham benar
        } elseif (($tier1 xor $tier3)) {
            // Salah satu benar → error / lucky guess
            return 2;
        } elseif (!$tier1 && !$tier3) {
            if ($isConfident) {
                return 0; // Miskonsepsi kuat
            } else {
                return 1; // Miskonsepsi lemah
            }
        }

        return 0;
    }

    /**
     * Tentukan kategori akhir berdasarkan nilai rata-rata topik.
     */
    public static function determineStatus(float $avg): string
    {
        if ($avg >= 2.5) {
            return 'paham';
        } elseif ($avg >= 1.5) {
            return 'error';
        } elseif ($avg >= 0.5) {
            return 'miskonsepsi';
        } else {
            return 'tidak_paham';
        }
    }
}
