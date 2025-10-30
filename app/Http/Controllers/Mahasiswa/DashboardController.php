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
        $userId = session('mahasiswa_id');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('guest.login')
                ->with('error', 'Silakan isi data terlebih dahulu.');
        }

        // 🔹 Ambil semua sesi kuis mahasiswa
        $sessions = QuizSession::where('user_id', $userId)
            ->with(['quiz.topics', 'answers'])
            ->orderByDesc('created_at')
            ->get();

        // 🔹 Total kuis berdasarkan sesi mahasiswa
        $totalQuiz = $sessions->count();

        // 🔹 Ambil topik unik yang sudah dikerjakan mahasiswa
        $materiDikerjakan = $sessions
            ->flatMap(fn($session) => $session->quiz->topics ?? collect())
            ->unique('id');

        $totalMateri = $materiDikerjakan->count();

        // 🔹 Kuis terakhir (jika ada)
        $lastQuizDate = $sessions->first()?->created_at?->format('d/m/Y') ?? '-';

        // 🔹 Riwayat 5 kuis terakhir
        $summaryHistory = $sessions->take(5)->map(function ($session) {
            $jumlahPertanyaan = $session->answers->count();

            $status = '⚠️ Ada Miskonsepsi';
            if ($session->finished_at) {
                $status = '✅ Selesai';
            }

            return [
                'id' => $session->id, // 🟢 Tambahkan ini!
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
