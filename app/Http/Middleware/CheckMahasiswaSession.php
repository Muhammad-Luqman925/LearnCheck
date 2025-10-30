<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckMahasiswaSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('mahasiswa_id')) {
            return redirect()->route('guest.login')
                ->with('error', 'Silakan isi identitas terlebih dahulu.');
        }

        return $next($request);
    }
}
