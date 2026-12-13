<?php

namespace App\Services;

use App\Models\QuizSession;
use Illuminate\Support\Collection;

class QuizStandingService
{
    /**
     * Hitung Overall Standing KHUSUS untuk satu quiz_id (tidak pernah digabung lintas kuis).
     * Hanya menghitung sesi yang sudah selesai (finished_at IS NOT NULL).
     *
     * Urutan peringkat:
     * 1. Mastery % (Rata-rata skor diagnostik 4-tier 0..3 dibagi 3 * 100) DESC
     * 2. Tie-breaker 1: Akurasi Konsep + Alasan (%) DESC
     * 3. Tie-breaker 2: Durasi pengerjaan tercepat (detik) ASC
     * 4. Tie-breaker 3: Waktu selesai lebih awal ASC
     */
    public static function getStandingsForQuiz(int $quizId, array $filters = []): Collection
    {
        $sessions = QuizSession::query()
            ->where('quiz_id', $quizId)
            ->whereNotNull('finished_at')
            ->whereHas('user')
            ->with(['user.class', 'user.major', 'answers'])
            ->when(! empty($filters['class_id']), function ($q) use ($filters) {
                $q->whereHas('user', fn ($u) => $u->where('class_id', $filters['class_id']));
            })
            ->when(! empty($filters['major_id']), function ($q) use ($filters) {
                $q->whereHas('user', fn ($u) => $u->where('major_id', $filters['major_id']));
            })
            ->when(! empty($filters['university']), function ($q) use ($filters) {
                $q->whereHas('user', fn ($u) => $u->where('university', $filters['university']));
            })
            ->get();

        $entries = $sessions->map(function (QuizSession $session) {
            $user = $session->user;
            $answers = $session->answers;
            $totalQuestions = $answers->count();

            $totalScore = $answers->sum(fn ($ans) => DiagnosticScoringService::calculateScore($ans));
            $correctBoth = $answers->filter(fn ($ans) => $ans->is_correct_answer && $ans->is_correct_reason)->count();
            $wrongCount = max(0, $totalQuestions - $correctBoth);

            $rawAverage = $totalQuestions > 0 ? ($totalScore / $totalQuestions) : 0.0;
            $averageScore = round($rawAverage, 2);
            $masteryPercent = $totalQuestions > 0 ? round(($rawAverage / 3.0) * 100, 1) : 0.0;
            $accuracyPercent = $totalQuestions > 0 ? round(($correctBoth / $totalQuestions) * 100, 1) : 0.0;

            $durationSeconds = DiagnosticScoringService::durationSeconds($session);
            $classification = DiagnosticScoringService::classifyAverage($averageScore);

            $className = $user->class?->name;
            $majorName = $user->major?->name;
            $university = $user->university;

            $institutionParts = array_values(array_filter([$className, $majorName ?: $university]));
            $institutionLabel = ! empty($institutionParts) ? implode(' · ', $institutionParts) : ($university ?: 'Peserta');

            return [
                'session_id' => (int) $session->id,
                'quiz_id' => (int) $session->quiz_id,
                'user_id' => (int) $user->id,
                'name' => (string) $user->name,
                'initials' => self::buildInitials($user->name),
                'nim' => (string) ($user->nim ?? '-'),
                'university' => (string) ($university ?? '-'),
                'major_name' => (string) ($majorName ?? '-'),
                'class_name' => (string) ($className ?? '-'),
                'class_id' => $user->class_id ? (int) $user->class_id : null,
                'major_id' => $user->major_id ? (int) $user->major_id : null,
                'institution_label' => $institutionLabel,
                'total_questions' => $totalQuestions,
                'correct_both' => $correctBoth,
                'wrong_count' => $wrongCount,
                'total_score' => (int) $totalScore,
                'average_score' => $averageScore,
                'mastery_percent' => $masteryPercent,
                'accuracy_percent' => $accuracyPercent,
                'category' => $classification['short'],
                'category_status' => $classification['status'],
                'category_color' => $classification['tailwind'],
                'duration_seconds' => $durationSeconds,
                'duration_formatted' => DiagnosticScoringService::formatDuration($session),
                'finished_at' => $session->finished_at,
                'finished_timestamp' => $session->finished_at?->getTimestamp() ?? PHP_INT_MAX,
            ];
        });

        $comparator = function (array $a, array $b): int {
            if ($a['mastery_percent'] !== $b['mastery_percent']) {
                return $b['mastery_percent'] <=> $a['mastery_percent'];
            }

            if ($a['accuracy_percent'] !== $b['accuracy_percent']) {
                return $b['accuracy_percent'] <=> $a['accuracy_percent'];
            }

            if ($a['duration_seconds'] !== $b['duration_seconds']) {
                return $a['duration_seconds'] <=> $b['duration_seconds'];
            }

            return $a['finished_timestamp'] <=> $b['finished_timestamp'];
        };

        // Deduplikasi per user_id (ambil sesi terbaik bila ada >1 sesi selesai di kuis yang sama)
        $deduped = $entries
            ->groupBy('user_id')
            ->map(function (Collection $userEntries) use ($comparator) {
                $arr = $userEntries->all();
                usort($arr, $comparator);

                return $arr[0];
            })
            ->values()
            ->all();

        usort($deduped, $comparator);

        $ranked = collect($deduped)->values()->map(function (array $entry, int $index) {
            $entry['rank'] = $index + 1;

            return $entry;
        });

        // Bila ada filter pencarian teks (nama / NIM / institusi), saring setelah nomor peringkat ditetapkan
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $needle = mb_strtolower($search);
            $ranked = $ranked->filter(function (array $entry) use ($needle) {
                return str_contains(mb_strtolower($entry['name']), $needle)
                    || str_contains(mb_strtolower($entry['nim']), $needle)
                    || str_contains(mb_strtolower($entry['university']), $needle)
                    || str_contains(mb_strtolower($entry['class_name']), $needle);
            })->values();
        }

        return $ranked;
    }

    /**
     * Cari baris klasemen milik user tertentu pada koleksi standings.
     */
    public static function findUserStanding(Collection $standings, int $userId): ?array
    {
        return $standings->first(fn (array $item) => (int) $item['user_id'] === (int) $userId);
    }

    /**
     * Ringkasan peringkat user pada setiap kuis yang sudah ia selesaikan.
     */
    public static function getUserStandingsSummary(int $userId): array
    {
        $completedSessions = QuizSession::query()
            ->where('user_id', $userId)
            ->whereNotNull('finished_at')
            ->with('quiz')
            ->orderByDesc('finished_at')
            ->get()
            ->unique('quiz_id');

        $byQuiz = [];
        $best = null;

        foreach ($completedSessions as $session) {
            if (! $session->quiz_id) {
                continue;
            }

            $standings = self::getStandingsForQuiz((int) $session->quiz_id);
            $mine = self::findUserStanding($standings, $userId);

            if (! $mine) {
                continue;
            }

            $info = [
                'quiz_id' => (int) $session->quiz_id,
                'quiz_title' => $session->quiz?->title ?? 'Kuis',
                'rank' => $mine['rank'],
                'total_participants' => $standings->count(),
                'mastery_percent' => $mine['mastery_percent'],
                'average_score' => $mine['average_score'],
                'category' => $mine['category'],
                'category_color' => $mine['category_color'],
            ];

            $byQuiz[(int) $session->quiz_id] = $info;

            if ($best === null || $info['rank'] < $best['rank'] || ($info['rank'] === $best['rank'] && $info['mastery_percent'] > $best['mastery_percent'])) {
                $best = $info;
            }
        }

        return [
            'by_quiz' => $byQuiz,
            'best' => $best,
        ];
    }

    public static function buildInitials(?string $name): string
    {
        $words = preg_split('/\s+/', trim((string) $name)) ?: [];
        $letters = collect($words)
            ->filter()
            ->take(2)
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');

        return $letters !== '' ? $letters : 'LC';
    }
}
