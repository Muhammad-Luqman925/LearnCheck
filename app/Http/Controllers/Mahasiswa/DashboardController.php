<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\QuizSession;
use App\Models\User;
use App\Services\DiagnosticScoringService;
use App\Services\QuizStandingService;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user() ?? User::find(session('mahasiswa_id'));

        if (! $user) {
            return redirect()->route('login')
                ->with('error', 'Silakan isi data terlebih dahulu.');
        }

        $user->loadMissing(['major', 'class']);

        $sessions = QuizSession::where('user_id', $user->id)
            ->with(['quiz.topics', 'answers'])
            ->orderByDesc('created_at')
            ->get();

        $totalQuiz = $sessions->count();
        $completedSessions = $sessions->whereNotNull('finished_at');
        $completedCount = $completedSessions->count();

        $materiDikerjakan = $sessions
            ->flatMap(fn ($session) => $session->quiz->topics ?? collect())
            ->unique('id');

        $totalMateri = $materiDikerjakan->count();
        $lastQuizDate = $sessions->first()?->created_at?->format('d/m/Y') ?? '-';

        // Rata-rata Mastery 4-Tier lintas sesi selesai
        $masteryValues = $completedSessions->map(function (QuizSession $s) {
            $cnt = $s->answers->count();
            if ($cnt === 0) {
                return null;
            }
            $sum = $s->answers->sum(fn ($a) => DiagnosticScoringService::calculateScore($a));

            return round((($sum / $cnt) / 3.0) * 100, 1);
        })->filter(fn ($v) => $v !== null);

        $avgMastery = $masteryValues->isNotEmpty() ? round($masteryValues->avg(), 1) : 0.0;

        $standingsSummary = QuizStandingService::getUserStandingsSummary((int) $user->id);
        $bestStanding = $standingsSummary['best'];
        $standingsByQuiz = $standingsSummary['by_quiz'];

        $activeSession = $sessions->first(fn (QuizSession $s) => is_null($s->finished_at));

        $summaryHistory = $sessions->take(6)->map(function (QuizSession $session) use ($standingsByQuiz) {
            $jumlahPertanyaan = $session->answers->count();
            $avgScore = 0.0;
            $mastery = 0.0;
            $category = '-';
            $categoryColor = 'gray';

            if ($jumlahPertanyaan > 0) {
                $totalScore = $session->answers->sum(fn ($a) => DiagnosticScoringService::calculateScore($a));
                $avgScore = round($totalScore / $jumlahPertanyaan, 2);
                $mastery = round(($avgScore / 3.0) * 100, 1);
                $cls = DiagnosticScoringService::classifyAverage($avgScore);
                $category = $cls['short'];
                $categoryColor = $cls['tailwind'];
            }

            $status = $session->finished_at
                ? 'Selesai'
                : ($session->stopped_by === 'browser_close' ? 'Terhenti' : 'Sedang Berlangsung');

            $rankInfo = $session->quiz_id ? ($standingsByQuiz[(int) $session->quiz_id] ?? null) : null;

            return [
                'id' => $session->id,
                'quiz_id' => $session->quiz_id,
                'judul' => $session->quiz->title ?? 'Kuis Tanpa Judul',
                'tanggal' => $session->created_at->format('d M Y'),
                'pertanyaan' => $jumlahPertanyaan,
                'status' => $status,
                'is_finished' => ! is_null($session->finished_at),
                'is_stopped' => $session->stopped_by === 'browser_close',
                'mastery_percent' => $mastery,
                'average_score' => $avgScore,
                'category' => $category,
                'category_color' => $categoryColor,
                'rank' => $rankInfo['rank'] ?? null,
            ];
        });

        return view('pages.mahasiswa.dashboard', [
            'user' => $user,
            'summaryHistory' => $summaryHistory,
            'totalQuiz' => $totalQuiz,
            'completedCount' => $completedCount,
            'totalMateri' => $totalMateri,
            'lastQuizDate' => $lastQuizDate,
            'avgMastery' => $avgMastery,
            'bestStanding' => $bestStanding,
            'activeSession' => $activeSession,
        ]);
    }
}
