<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Percayai header X-Forwarded-* di balik SSL proxy Cloudflare / cPanel
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'check.quiz.timer' => \App\Http\Middleware\CheckQuizTimer::class,
            'check.active.session' => \App\Http\Middleware\CheckActiveQuizSession::class,
            'auth.sanctum' => \App\Http\Middleware\AuthSanctumMiddleware::class,
            'auth.dosen' => \App\Http\Middleware\EnsureDosenAuthenticated::class,
            'auth.admin' => \App\Http\Middleware\EnsureAdminAuthenticated::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\TrackWebTraffic::class,
        ]);

        // Kecualikan endpoint beacon dari CSRF
        $middleware->validateCsrfTokens(except: [
            '/mahasiswa/kuis/mark-closed',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function (Response $response, \Throwable $exception, Request $request): Response {
            if ($response->getStatusCode() !== 419) {
                return $response;
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sesi halaman telah berakhir. Silakan muat ulang halaman.',
                ], 419);
            }

            if ($request->is('keluar')) {
                return redirect()->route('guest.home')
                    ->with('info', 'Sesi Anda sudah berakhir.');
            }

            if ($request->is('dashboard/logout')) {
                return redirect()->route('dosen.login')
                    ->with('success', 'Sesi Anda sudah berakhir.');
            }

            if (Auth::check() && ($request->is('login') || $request->is('dashboard/login'))) {
                $user = Auth::user();

                return ($user && ($user->isAdmin() || $user->isDosen()))
                    ? redirect()->route('dosen.dashboard')
                    : redirect()->route('mahasiswa.dashboard');
            }

            if ($request->hasSession()) {
                $request->session()->regenerateToken();
            }

            $fallback = $request->is('dashboard/*')
                ? route('dosen.login', [], false)
                : route('login', [], false);

            return redirect()->back(fallback: $fallback)
                ->withInput($request->except(['password', 'password_confirmation', '_token']))
                ->with('error', 'Sesi halaman sempat berakhir dan telah diperbarui otomatis. Silakan ulangi sekali lagi.');
        });
    })->create();
