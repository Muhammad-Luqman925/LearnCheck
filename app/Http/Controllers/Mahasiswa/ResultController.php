<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\QuizSession;
use Illuminate\Http\Request;
use App\Models\User;
use App\Services\DiagnosticScoringService;
use App\Services\QuizStandingService;
use Barryvdh\DomPDF\Facade\Pdf;

class ResultController extends Controller
{
    /**
     * 🔹 Daftar hasil kuis mahasiswa
     */
    public function index()
    {
        $userId = auth()->id() ?? session('mahasiswa_id');
        $standingsByQuiz = $userId
            ? QuizStandingService::getUserStandingsSummary((int) $userId)['by_quiz']
            : [];

        $sessions = QuizSession::where('user_id', $userId)
            ->with(['quiz', 'answers'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($session) use ($standingsByQuiz) {
                $jumlahPertanyaan = $session->answers->count();
                $avgScore = 0.0;
                $mastery = 0.0;
                $category = '-';
                $categoryColor = 'gray';

                if ($jumlahPertanyaan > 0) {
                    $sum = $session->answers->sum(fn ($a) => DiagnosticScoringService::calculateScore($a));
                    $avgScore = round($sum / $jumlahPertanyaan, 2);
                    $mastery = round(($avgScore / 3.0) * 100, 1);
                    $cls = DiagnosticScoringService::classifyAverage($avgScore);
                    $category = $cls['short'];
                    $categoryColor = $cls['tailwind'];
                }

                $status = $session->finished_at ? 'Selesai' : 'Sedang Berlangsung';
                $statusColor = $session->finished_at ? 'green' : 'yellow';
                $rankInfo = $session->quiz_id ? ($standingsByQuiz[(int) $session->quiz_id] ?? null) : null;

                return [
                    'id' => $session->id,
                    'quiz_id' => $session->quiz_id,
                    'judul' => $session->quiz?->title ?? 'Kuis Diagnostik',
                    'tanggal' => $session->created_at->format('d M Y'),
                    'jumlah_pertanyaan' => $jumlahPertanyaan,
                    'status' => $status,
                    'status_color' => $statusColor,
                    'is_finished' => ! is_null($session->finished_at),
                    'average_score' => $avgScore,
                    'mastery_percent' => $mastery,
                    'category' => $category,
                    'category_color' => $categoryColor,
                    'durasi' => $session->finished_at ? DiagnosticScoringService::formatDuration($session) : '-',
                    'rank' => $rankInfo['rank'] ?? null,
                    'total_participants' => $rankInfo['total_participants'] ?? null,
                ];
            });

        return view('pages.mahasiswa.hasil-kuis', compact('sessions'));
    }

    /**
     * 🔹 Halaman detail hasil satu kuis + analisis 4-tier (Opsi B)
     */
    public function show(QuizSession $session)
    {
        $authUser = auth()->user();
        $userId = $authUser?->id ?? session('mahasiswa_id');

        if ((int) $session->user_id !== (int) $userId) {
            if (! $authUser || ! $authUser->canAccessDosenPanel()) {
                abort(403, 'Akses ditolak.');
            }
        }

        $user = $session->user ?? $authUser ?? User::find($userId);
        $summary = DiagnosticScoringService::summarizeSession($session);

        $diagnostics = $session->diagnostics()
            ->with(['topic' => fn ($t) => $t->withTrashed()])
            ->get()
            ->map(fn ($d) => [
                'topic' => $d->topic->name ?? '-',
                'status' => ucfirst($d->status ?? '-'),
                'total_score' => $d->total_score ?? 0,
                'num_items' => $d->num_items ?? 0,
            ]);

        return view('pages.mahasiswa.result-detail', array_merge($summary, [
            'user' => $user,
            'session' => $session,
            'diagnostics' => $diagnostics,
        ]));
    }

    /**
     * 🔹 Export hasil ke PDF (menggunakan DiagnosticScoringService Opsi B)
     */
    public function exportPdf(QuizSession $session)
    {
        $authUser = auth()->user();
        $userId = $authUser?->id ?? session('mahasiswa_id');

        if ((int) $session->user_id !== (int) $userId) {
            if (! $authUser || ! $authUser->canAccessDosenPanel()) {
                abort(403, 'Akses ditolak.');
            }
        }

        $user = $session->user ?? $authUser ?? User::find($userId);
        $summary = DiagnosticScoringService::summarizeSession($session);

        $jumlahSoal = $summary['jumlahSoal'];
        $jumlahBenar = $summary['jumlahBenar'];
        $persentase = $jumlahSoal > 0 ? round(($jumlahBenar / $jumlahSoal) * 100, 1) : 0;

        $diagnostics = $session->diagnostics()->with(['topic' => fn ($t) => $t->withTrashed()])->get();

        $pdf = Pdf::loadView('pages.mahasiswa.result-pdf', [
            'user' => $user,
            'session' => $session,
            'answers' => $summary['answers'],
            'jumlahBenar' => $jumlahBenar,
            'jumlahSoal' => $jumlahSoal,
            'persentase' => $persentase,
            'averageScore' => $summary['averageScore'],
            'finalResult' => $summary['finalResult'],
            'diagnostics' => $diagnostics,
            'topicResults' => $summary['topicResults'],
        ])->setPaper('a4', 'portrait');

        $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $user->name ?? 'Mahasiswa');
        $filename = 'Laporan_Kuis_' . $safeName . '_' . now()->format('d-m-Y') . '.pdf';

        return $pdf->download($filename);
    }
}
