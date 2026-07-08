<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
        ->withMiddleware(function (Middleware $middleware): void {
            // 🔹 Middleware alias (punyamu tetap dipertahankan)
            $middleware->alias([
                'check.mahasiswa' => \App\Http\Middleware\CheckMahasiswaSession::class,
                'check.quiz.timer' => \App\Http\Middleware\CheckQuizTimer::class,
                'check.active.session' => \App\Http\Middleware\CheckActiveQuizSession::class,
                'auth.sanctum' => \App\Http\Middleware\AuthSanctumMiddleware::class,


            ]);

            // ✅ kecualikan endpoint beacon dari CSRF
                $middleware->validateCsrfTokens(except: [
                    '/mahasiswa/kuis/mark-closed',
                
            ]);
        })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
