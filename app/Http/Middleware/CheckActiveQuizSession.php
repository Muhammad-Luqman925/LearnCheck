<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\QuizSession;

class CheckActiveQuizSession
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $mahasiswaId = session('mahasiswa_id');

        // Cek apakah mahasiswa punya sesi kuis yang masih aktif atau terputus
        $activeSession = QuizSession::where('user_id', $mahasiswaId)
            ->whereNull('finished_at')
            ->whereIn('stopped_by', [null, 'browser_close'])
            ->latest()
            ->first();

        if ($activeSession) {
            // Jika sesi belum selesai, redirect langsung ke resume
            return redirect()->route('mahasiswa.kuis.resume', $activeSession->id);
        }

        return $next($request);
    }
}
