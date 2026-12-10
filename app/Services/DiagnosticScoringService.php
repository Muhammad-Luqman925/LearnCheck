<?php

namespace App\Services;

use App\Models\QuizAnswer;
use App\Models\QuizSession;
use Illuminate\Support\Collection;

class DiagnosticScoringService
{
    public const CONFIDENT_VALUES = ['sangat yakin', 'yakin'];

    /**
     * Cek apakah tingkat keyakinan termasuk kategori "Yakin".
     */
    public static function isConfident(?string $confidence): bool
    {
        return in_array(strtolower(trim((string) $confidence)), self::CONFIDENT_VALUES, true);
    }

    /**
     * Hitung skor diagnostik 4-tier (Opsi B — Single Source of Truth):
     * - C && R && K1 && K2       => 3 (Sound Understanding / Paham Benar)
     * - C && R && (!K1 || !K2)   => 2 (Partial Understanding / Paham Parsial)
     * - !C && !R && (!K1 || !K2) => 1 (Weak Misconception / Miskonsepsi Lemah)
     * - Selain itu               => 0 (Strong Misconception / Miskonsepsi Kuat)
     */
    public static function calculateScore(QuizAnswer $answer): int
    {
        $c = (bool) $answer->is_correct_answer;
        $r = (bool) $answer->is_correct_reason;
        $k1 = self::isConfident($answer->confidence_concept);
        $k2 = self::isConfident($answer->confidence_reason);

        if ($c && $r && $k1 && $k2) {
            return 3;
        }

        if ($c && $r && (! $k1 || ! $k2)) {
            return 2;
        }

        if (! $c && ! $r && (! $k1 || ! $k2)) {
            return 1;
        }

        return 0;
    }

    /**
     * Ambil skor dari kolom diagnostic_score jika sudah tersimpan, atau hitung ulang.
     */
    public static function resolveScore(QuizAnswer $answer): int
    {
        if ($answer->diagnostic_score !== null) {
            return (int) $answer->diagnostic_score;
        }

        return self::calculateScore($answer);
    }

    /**
     * Metadata label, warna, dan feedback per skor soal (0–3).
     */
    public static function scoreMeta(int $score): array
    {
        return match ($score) {
            3 => [
                'score' => 3,
                'category' => 'Sound',
                'label' => 'Paham Stabil',
                'color' => 'green',
                'feedback' => 'Pemahaman sangat baik. Jawaban dan alasan konsisten serta yakin.',
            ],
            2 => [
                'score' => 2,
                'category' => 'Partial',
                'label' => 'Paham Parsial',
                'color' => 'yellow',
                'feedback' => 'Konsep dan alasan sudah benar, namun keyakinan masih rendah.',
            ],
            1 => [
                'score' => 1,
                'category' => 'Weak Misconception',
                'label' => 'Miskonsepsi Lemah',
                'color' => 'orange',
                'feedback' => 'Masih ragu terhadap konsep yang salah, perlu latihan tambahan.',
            ],
            default => [
                'score' => 0,
                'category' => 'Strong Misconception',
                'label' => 'Miskonsepsi Kuat',
                'color' => 'red',
                'feedback' => 'Pemahaman salah dengan keyakinan tinggi atau tidak konsisten, perlu remediasi segera.',
            ],
        };
    }

    /**
     * Kategori akhir sesi berdasarkan rata-rata skor (0.0 – 3.0).
     */
    public static function classifyAverage(float $averageScore): array
    {
        if ($averageScore >= 2.5) {
            return [
                'status' => 'Paham Benar (Master)',
                'short' => 'Paham Benar',
                'color' => 'success',
                'tailwind' => 'green',
                'desc' => 'Luar biasa! Jawaban dan alasan konsisten dengan keyakinan tinggi.',
            ];
        }

        if ($averageScore >= 1.5) {
            return [
                'status' => 'Parsial / Transisi',
                'short' => 'Parsial / Transisi',
                'color' => 'warning',
                'tailwind' => 'yellow',
                'desc' => 'Sudah cukup paham, namun keyakinan atau konsistensi alasan masih perlu diperkuat.',
            ];
        }

        if ($averageScore >= 0.5) {
            return [
                'status' => 'Miskonsepsi Lemah',
                'short' => 'Miskonsepsi Lemah',
                'color' => 'orange',
                'tailwind' => 'orange',
                'desc' => 'Terdeteksi banyak keraguan pada konsep yang salah. Perlu pendalaman materi.',
            ];
        }

        return [
            'status' => 'Miskonsepsi Kuat',
            'short' => 'Miskonsepsi Kuat',
            'color' => 'danger',
            'tailwind' => 'red',
            'desc' => 'Perhatian! Memegang konsep yang salah dengan keyakinan tinggi. Perlu remediasi segera.',
        ];
    }

    /**
     * Klasifikasi pola jawaban Tier-1 + Keyakinan Tier-2 untuk donut chart & Excel.
     */
    public static function patternForAnswer(QuizAnswer $answer): string
    {
        $confident = self::isConfident($answer->confidence_concept);

        if ($answer->is_correct_answer) {
            return $confident ? 'Benar + Yakin' : 'Benar + Ragu';
        }

        return $confident ? 'Salah + Yakin' : 'Salah + Ragu';
    }

    /**
     * Format durasi pengerjaan sesi secara aman di Carbon 3 (selalu non-negatif).
     */
    public static function durationSeconds(QuizSession $session): int
    {
        $start = $session->started_at ?? $session->created_at;
        $end = $session->finished_at;

        if (! $start || ! $end) {
            return 0;
        }

        return (int) max(0, $start->diffInSeconds($end, false));
    }

    public static function formatDuration(QuizSession $session): string
    {
        $start = $session->started_at ?? $session->created_at;
        $end = $session->finished_at ?? now();

        if (! $start || ! $end) {
            return '-';
        }

        $seconds = (int) max(0, $start->diffInSeconds($end, false));
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        if ($hours > 0) {
            return "{$hours} jam {$minutes} menit {$secs} detik";
        }

        return "{$minutes} menit {$secs} detik";
    }

    /**
     * Bangun ringkasan analisis lengkap untuk sebuah QuizSession (dipakai Mahasiswa, PDF, dan Dosen).
     */
    public static function summarizeSession(QuizSession $session, ?Collection $answers = null): array
    {
        $answers = $answers ?? $session->answers()
            ->with(['question' => fn ($q) => $q->withTrashed()->with(['topic' => fn ($t) => $t->withTrashed()])])
            ->get();

        $patternCounts = [
            'Benar + Yakin' => 0,
            'Benar + Ragu' => 0,
            'Salah + Yakin' => 0,
            'Salah + Ragu' => 0,
        ];

        $totalScore = 0;
        $jumlahBenar = 0;

        foreach ($answers as $ans) {
            $score = self::calculateScore($ans);
            $meta = self::scoreMeta($score);

            $ans->score_value = $score;
            $ans->score_label = $meta['label'];
            $ans->score_color = $meta['color'];
            $ans->score_feedback = $meta['feedback'];

            $totalScore += $score;

            if ($ans->is_correct_answer && $ans->is_correct_reason) {
                $jumlahBenar++;
            }

            $patternCounts[self::patternForAnswer($ans)]++;
        }

        $jumlahSoal = $answers->count();
        $totalSalah = $jumlahSoal - $jumlahBenar;
        $averageScore = $jumlahSoal > 0 ? round($totalScore / $jumlahSoal, 2) : 0.0;
        $finalResult = self::classifyAverage($averageScore);

        $topics = $session->quiz ? $session->quiz->topics : collect();
        $topicResults = [];
        $topicProgress = [];

        foreach ($topics as $topic) {
            $topicAnswers = $answers->filter(fn ($a) => (int) ($a->question?->topic_id) === (int) $topic->id)->values();

            $topicProgress[] = [
                'topic' => $topic->name,
                'count' => $topicAnswers->count(),
            ];

            if ($topicAnswers->isEmpty()) {
                continue;
            }

            $counts = $topicAnswers->groupBy('score_label')->map->count()->toArray();
            arsort($counts);
            $dominant = array_key_first($counts);

            $details = $topicAnswers->map(fn ($ans, $idx) => [
                'no' => $idx + 1,
                'status' => $ans->score_label,
                'feedback' => $ans->score_feedback,
            ]);

            $topicResults[] = [
                'name' => $topic->name,
                'summary' => "Dominan: {$dominant} ({$counts[$dominant]} dari {$topicAnswers->count()} soal)",
                'details' => $details,
                'total_score' => $topicAnswers->sum('score_value'),
                'average_score' => round($topicAnswers->sum('score_value') / $topicAnswers->count(), 2),
                'count' => $topicAnswers->count(),
            ];
        }

        $topicAccumulatedScores = $answers
            ->groupBy(fn ($a) => $a->question?->topic?->name ?? 'Tanpa Topik')
            ->map(fn ($group, $topicName) => [
                'Nama_Topik' => $topicName,
                'Skor_Akumulasi' => $group->sum('score_value'),
            ])
            ->values();

        return [
            'answers' => $answers,
            'jumlahSoal' => $jumlahSoal,
            'jumlahBenar' => $jumlahBenar,
            'totalSalah' => $totalSalah,
            'totalScore' => $totalScore,
            'averageScore' => $averageScore,
            'finalResult' => $finalResult,
            'patternCounts' => $patternCounts,
            'durasi' => self::formatDuration($session),
            'topicResults' => $topicResults,
            'topicProgress' => collect($topicProgress),
            'topicAccumulatedScores' => $topicAccumulatedScores,
        ];
    }
}
