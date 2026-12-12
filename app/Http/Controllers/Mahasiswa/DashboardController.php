<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\QuizSession;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user() ?? User::find(session('mahasiswa_id'));

        if (! $user) {
            return redirect()->route('login')
                ->with('error', 'Silakan isi data terlebih dahulu.');
        }

        $sessions = QuizSession::where('user_id', $user->id)
            ->with(['quiz.topics', 'answers'])
            ->orderByDesc('created_at')
            ->get();

        $totalQuiz = $sessions->count();

        $materiDikerjakan = $sessions
            ->flatMap(fn ($session) => $session->quiz->topics ?? collect())
            ->unique('id');

        $totalMateri = $materiDikerjakan->count();
        $lastQuizDate = $sessions->first()?->created_at?->format('d/m/Y') ?? '-';

        $summaryHistory = $sessions->take(5)->map(function ($session) {
            $jumlahPertanyaan = $session->answers->count();

            $status = $session->finished_at
                ? '✅ Selesai'
                : ($session->stopped_by === 'browser_close' ? '⏸️ Terhenti' : '⏳ Sedang Berlangsung');

            return [
                'id' => $session->id,
                'judul' => $session->quiz->title ?? 'Kuis Tanpa Judul',
                'tanggal' => $session->created_at->format('d-m-Y'),
                'pertanyaan' => $jumlahPertanyaan,
                'status' => $status,
            ];
        });

        return view('pages.mahasiswa.dashboard', [
            'user' => $user,
            'summaryHistory' => $summaryHistory,
            'totalQuiz' => $totalQuiz,
            'totalMateri' => $totalMateri,
            'lastQuizDate' => $lastQuizDate,
        ]);
    }
}
