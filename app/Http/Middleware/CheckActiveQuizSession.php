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
        $mahasiswaId = auth()->id() ?? session('mahasiswa_id');

        if (! $mahasiswaId) {
            return $next($request);
        }

        // Cek apakah mahasiswa punya sesi kuis yang masih aktif atau terputus
        $activeSession = QuizSession::where('user_id', $mahasiswaId)
            ->whereNull('finished_at')
            ->where(function ($query) {
                $query->whereNull('stopped_by')
                    ->orWhere('stopped_by', 'browser_close');
            })
            ->latest()
            ->first();

        if ($activeSession) {
            return redirect()->route('mahasiswa.kuis.resume', $activeSession->id);
        }

        return $next($request);
    }
}
