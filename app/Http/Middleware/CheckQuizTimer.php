<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\QuizSession;

class CheckQuizTimer
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $session = $request->route('session');

        // ✅ Pastikan session valid
        if ($session instanceof QuizSession) {

            // 🔹 Jika waktu selesai sudah tercatat → arahkan langsung ke halaman selesai
            if ($session->finished_at) {
                return redirect()
                    ->route('mahasiswa.kuis.selesai', $session->id)
                    ->with('info', 'Kuis ini sudah selesai.');
            }

            // 🔹 Jika ada waktu akhir (end_time) di DB, gunakan itu
            if ($session->end_time && now()->greaterThanOrEqualTo($session->end_time)) {
                $session->update(['finished_at' => now()]);
                return redirect()
                    ->route('mahasiswa.kuis.selesai', $session->id)
                    ->with('info', 'Waktu kuis telah habis. Jawaban otomatis disimpan.');
            }

            // 🔹 (Fallback) jika end_time kosong tapi ada durasi quiz
            if (! $session->end_time && $session->quiz && $session->quiz->duration && $session->started_at) {
                $duration = (int) $session->quiz->duration;
                $elapsed = $session->started_at->diffInSeconds(now());

                if ($elapsed >= $duration) {
                    $session->update(['finished_at' => now()]);
                    return redirect()
                        ->route('mahasiswa.kuis.selesai', $session->id)
                        ->with('info', 'Waktu kuis telah habis. Jawaban otomatis disimpan.');
                }
            }
        }

        // Jika masih aktif → lanjutkan request
        return $next($request);
    }
}
