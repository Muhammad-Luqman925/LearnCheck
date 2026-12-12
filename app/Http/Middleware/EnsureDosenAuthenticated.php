<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureDosenAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            return redirect()->route('dosen.login')
                ->with('error', 'Silakan login sebagai dosen/admin terlebih dahulu.');
        }

        $user = Auth::user();
        if (! $user || ! $user->canAccessDosenPanel()) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk dosen dan admin.');
        }

        return $next($request);
    }
}
