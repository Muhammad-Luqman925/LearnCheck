<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Auth;

class AuthSanctumMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            $token = $request->cookie('api_token') ?? $request->bearerToken();

            if (! $token) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }

            $accessToken = PersonalAccessToken::findToken($token);

            if (! $accessToken || ! $accessToken->tokenable) {
                return redirect()->route('login')->with('error', 'Token tidak valid.');
            }

            Auth::login($accessToken->tokenable);
        }

        $user = Auth::user();
        if (! $user || ! $user->isMahasiswa()) {
            abort(403, 'Akses khusus mahasiswa.');
        }

        if ((int) session('mahasiswa_id') !== (int) $user->id) {
            session(['mahasiswa_id' => $user->id]);
        }

        return $next($request);
    }
}
