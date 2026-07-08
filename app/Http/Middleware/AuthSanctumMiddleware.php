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
    // 1) Jika user sudah login via session (Auth), biarkan lewat
    if (Auth::check()) {
        return $next($request);
    }

    // 2) Jika belum, coba cari token di cookie / bearer token
    $token = $request->cookie('api_token') ?? $request->bearerToken();

    if (! $token) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    $accessToken = PersonalAccessToken::findToken($token);

    if (! $accessToken) {
        return redirect()->route('login')->with('error', 'Token tidak valid.');
    }

    // 3) Login user berdasarkan tokenable (sanctum)
    Auth::login($accessToken->tokenable);

    return $next($request);
}

}
