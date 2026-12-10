<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\QuizSession;
use Illuminate\Http\Request;
use App\Models\User;
use App\Services\DiagnosticScoringService;
use Barryvdh\DomPDF\Facade\Pdf;

class ResultController extends Controller
{
    /**
     * 🔹 Daftar hasil kuis mahasiswa
     */
    public function index()
    {
        $userId = auth()->id() ?? session('mahasiswa_id');

        $sessions = QuizSession::where('user_id', $userId)
            ->with(['quiz', 'answers'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($session) {
                $jumlahPertanyaan = $session->answers->count();

                $status = $session->finished_at ? 'Selesai' : 'Sedang Berlangsung';
                $statusColor = $session->finished_at ? 'green' : 'yellow';

                return [
                    'id' => $session->id,
                    'tanggal' => $session->created_at->format('d-m-Y'),
                    'jumlah_pertanyaan' => $jumlahPertanyaan,
                    'status' => $status,
                    'status_color' => $statusColor,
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
