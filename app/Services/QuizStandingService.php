<?php

namespace App\Services;

use App\Models\QuizSession;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class QuizStandingService
{
    public const CACHE_TTL_SECONDS = 300;

    public static function cacheKey(int $quizId): string
    {
        return "quiz_standings_v2:{$quizId}";
    }

    public static function forgetQuizCache(?int $quizId): void
    {
        if ($quizId) {
            Cache::forget(self::cacheKey($quizId));
        }
    }

    /**
     * Hitung Overall Standing KHUSUS untuk satu quiz_id (tidak pernah digabung lintas kuis).
     * Dioptimasi dengan 1 query agregasi SQL + cache per kuis agar cepat saat traffic tinggi.
     */
    public static function getStandingsForQuiz(int $quizId, array $filters = []): Collection
    {
        $allRanked = Cache::remember(
            self::cacheKey($quizId),
            self::CACHE_TTL_SECONDS,
            fn () => self::computeStandingsForQuiz($quizId)
        );

        $filtered = collect($allRanked);

        if (! empty($filters['class_id'])) {
            $classId = (int) $filters['class_id'];
            $filtered = $filtered->filter(fn (array $row) => $row['class_id'] === $classId);
        }

        if (! empty($filters['major_id'])) {
            $majorId = (int) $filters['major_id'];
            $filtered = $filtered->filter(fn (array $row) => $row['major_id'] === $majorId);
        }

        if (! empty($filters['university'])) {
            $university = (string) $filters['university'];
            $filtered = $filtered->filter(fn (array $row) => $row['university'] === $university);
        }

        // Re-index rank bila filter kohort (kelas/jurusan/universitas) aktif
        if (! empty($filters['class_id']) || ! empty($filters['major_id']) || ! empty($filters['university'])) {
            $filtered = $filtered->values()->map(function (array $entry, int $index) {
                $entry['rank'] = $index + 1;

                return $entry;
            });
        }

        // Filter pencarian teks dilakukan setelah nomor peringkat ditetapkan
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $needle = mb_strtolower($search);
            $filtered = $filtered->filter(function (array $entry) use ($needle) {
                return str_contains(mb_strtolower($entry['name']), $needle)
                    || str_contains(mb_strtolower($entry['nim']), $needle)
                    || str_contains(mb_strtolower($entry['university']), $needle)
                    || str_contains(mb_strtolower($entry['class_name']), $needle);
            });
        }

        return $filtered->values();
    }

    /**
     * Eksekusi 1 query agregasi SQL (tanpa hidrasi ribuan model Eloquent QuizAnswer).
     *
     * @return array<int, array<string, mixed>>
     */
    private static function computeStandingsForQuiz(int $quizId): array
    {
        $scoreExpr = "COALESCE(
            qa.diagnostic_score,
            CASE
                WHEN qa.is_correct_answer = 1 AND qa.is_correct_reason = 1
                     AND LOWER(TRIM(COALESCE(qa.confidence_concept, ''))) IN ('sangat yakin', 'yakin')
                     AND LOWER(TRIM(COALESCE(qa.confidence_reason, ''))) IN ('sangat yakin', 'yakin') THEN 3
                WHEN qa.is_correct_answer = 1 AND qa.is_correct_reason = 1 THEN 2
                WHEN qa.is_correct_answer = 0 AND qa.is_correct_reason = 0
                     AND (
                         LOWER(TRIM(COALESCE(qa.confidence_concept, ''))) NOT IN ('sangat yakin', 'yakin')
                         OR LOWER(TRIM(COALESCE(qa.confidence_reason, ''))) NOT IN ('sangat yakin', 'yakin')
                     ) THEN 1
                ELSE 0
            END
        )";

        $rows = DB::table('quiz_sessions as qs')
            ->join('users as u', 'u.id', '=', 'qs.user_id')
            ->leftJoin('classes as cm', 'cm.id', '=', 'u.class_id')
            ->leftJoin('majors as mj', 'mj.id', '=', 'u.major_id')
            ->leftJoin('quiz_answers as qa', 'qa.quiz_session_id', '=', 'qs.id')
            ->where('qs.quiz_id', $quizId)
            ->whereNotNull('qs.finished_at')
            ->groupBy(
                'qs.id',
                'qs.quiz_id',
                'qs.user_id',
                'qs.started_at',
                'qs.created_at',
                'qs.finished_at',
                'u.name',
                'u.nim',
                'u.university',
                'u.class_id',
                'u.major_id',
                'cm.name',
                'mj.name'
            )
            ->select([
                'qs.id as session_id',
                'qs.quiz_id',
                'qs.user_id',
                'qs.started_at',
                'qs.created_at',
                'qs.finished_at',
                'u.name as user_name',
                'u.nim as user_nim',
                'u.university as user_university',
                'u.class_id',
                'u.major_id',
                'cm.name as class_name',
                'mj.name as major_name',
                DB::raw('COUNT(qa.id) as total_questions'),
                DB::raw("COALESCE(SUM({$scoreExpr}), 0) as total_score"),
                DB::raw('COALESCE(SUM(CASE WHEN qa.is_correct_answer = 1 AND qa.is_correct_reason = 1 THEN 1 ELSE 0 END), 0) as correct_both'),
            ])
            ->get();

        $entries = $rows->map(function (object $row) {
            $totalQuestions = (int) $row->total_questions;
            $totalScore = (int) $row->total_score;
            $correctBoth = (int) $row->correct_both;
            $wrongCount = max(0, $totalQuestions - $correctBoth);

            $rawAverage = $totalQuestions > 0 ? ($totalScore / $totalQuestions) : 0.0;
            $averageScore = round($rawAverage, 2);
            $masteryPercent = $totalQuestions > 0 ? round(($rawAverage / 3.0) * 100, 1) : 0.0;
            $accuracyPercent = $totalQuestions > 0 ? round(($correctBoth / $totalQuestions) * 100, 1) : 0.0;

            $start = $row->started_at ? Carbon::parse($row->started_at) : ($row->created_at ? Carbon::parse($row->created_at) : null);
            $end = $row->finished_at ? Carbon::parse($row->finished_at) : null;
            $durationSeconds = ($start && $end) ? (int) max(0, $start->diffInSeconds($end, false)) : 0;

            $classification = DiagnosticScoringService::classifyAverage($averageScore);

            $className = $row->class_name;
            $majorName = $row->major_name;
            $university = $row->user_university;

            $institutionParts = array_values(array_filter([$className, $majorName ?: $university]));
            $institutionLabel = ! empty($institutionParts) ? implode(' · ', $institutionParts) : ($university ?: 'Peserta');

            return [
                'session_id' => (int) $row->session_id,
                'quiz_id' => (int) $row->quiz_id,
                'user_id' => (int) $row->user_id,
                'name' => (string) $row->user_name,
                'initials' => self::buildInitials($row->user_name),
                'nim' => (string) ($row->user_nim ?? '-'),
                'university' => (string) ($university ?? '-'),
                'major_name' => (string) ($majorName ?? '-'),
                'class_name' => (string) ($className ?? '-'),
                'class_id' => $row->class_id ? (int) $row->class_id : null,
                'major_id' => $row->major_id ? (int) $row->major_id : null,
                'institution_label' => $institutionLabel,
                'total_questions' => $totalQuestions,
                'correct_both' => $correctBoth,
                'wrong_count' => $wrongCount,
                'total_score' => $totalScore,
                'average_score' => $averageScore,
                'mastery_percent' => $masteryPercent,
                'accuracy_percent' => $accuracyPercent,
                'category' => $classification['short'],
                'category_status' => $classification['status'],
                'category_color' => $classification['tailwind'],
                'duration_seconds' => $durationSeconds,
                'duration_formatted' => self::formatSeconds($durationSeconds),
                'finished_at' => $end,
                'finished_timestamp' => $end?->getTimestamp() ?? PHP_INT_MAX,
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

        return collect($deduped)->values()->map(function (array $entry, int $index) {
            $entry['rank'] = $index + 1;

            return $entry;
        })->all();
    }

    /**
     * Cari baris klasemen milik user tertentu pada koleksi standings.
     */
    public static function findUserStanding(Collection $standings, int $userId): ?array
    {
        return $standings->first(fn (array $item) => (int) $item['user_id'] === (int) $userId);
    }

    /**
     * Ringkasan peringkat user pada setiap kuis yang sudah ia selesaikan (memanfaatkan cache per kuis).
     */
    public static function getUserStandingsSummary(int $userId): array
    {
        $completedSessions = QuizSession::query()
            ->where('user_id', $userId)
            ->whereNotNull('finished_at')
            ->with('quiz:id,title')
            ->orderByDesc('finished_at')
            ->get(['id', 'user_id', 'quiz_id', 'finished_at'])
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

    public static function formatSeconds(int $seconds): string
    {
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        if ($hours > 0) {
            return "{$hours} jam {$minutes} menit {$secs} detik";
        }

        return "{$minutes} menit {$secs} detik";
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
