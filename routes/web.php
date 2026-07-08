<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guest\GuestController;
use App\Http\Controllers\Mahasiswa\DashboardController;
use App\Http\Controllers\Mahasiswa\KuisController;
use App\Http\Controllers\Mahasiswa\GuideController;
use App\Http\Controllers\Mahasiswa\ResultController;
use App\Models\ClassModel;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;




// ================================
// 🔹 Halaman Umum (Guest)
// ================================

Route::get('/', [GuestController::class, 'home'])->name('guest.home');
Route::get('/tentang', [GuestController::class, 'about'])->name('guest.about');

// Login / Logout Mahasiswa
Route::post('/keluar', [LoginController::class, 'logout'])->name('guest.logout');

Route::get('/login', [LoginController::class,'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class,'login']);

Route::get('/register', [RegisterController::class,'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class,'register']);

// forgot/reset (nanti)
Route::get('/forgot-password', [ForgotPasswordController::class,'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class,'sendResetLinkEmail'])->name('password.email');

// RESET PASSWORD
Route::get('/reset-password', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])

    ->name('password.reset');

Route::post('/reset-password', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])
    ->name('password.update');

// ================================
// 🔹 Halaman Mahasiswa (dengan proteksi Sanctum Token)
// ================================

Route::prefix('mahasiswa')
    ->middleware('auth.sanctum') // 🔐 pakai token lintas browser
    ->group(function () {

        // 🏠 Dashboard (pakai middleware auto resume)
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('check.active.session')
            ->name('mahasiswa.dashboard');

        // 📘 Daftar Kuis
        Route::get('/kuis', [KuisController::class, 'index'])
            ->name('mahasiswa.kuis');
        // 🔐 Verifikasi Kode Kuis (AJAX)
        Route::post('/kuis/{quiz}/verifikasi-kode', [KuisController::class, 'verifyCode'])
            ->name('mahasiswa.kuis.verifikasi');
            
        // ▶️ Mulai Kuis
        Route::get('/kuis/{quiz}/mulai', [KuisController::class, 'start'])
            ->name('mahasiswa.kuis.mulai');

        // 🔁 Lanjutkan Kuis
        Route::get('/kuis/{session}/lanjut', [KuisController::class, 'resume'])
            ->name('mahasiswa.kuis.resume');

        // ❌ Tandai Kuis Ditutup Paksa (bebas CSRF → sudah dikecualikan di bootstrap/app.php)
        Route::post('/kuis/mark-closed', [KuisController::class, 'markClosed'])
            ->name('mahasiswa.kuis.markClosed');

        // ⏱️ Sesi aktif (pengerjaan)
        Route::middleware('check.quiz.timer')->group(function () {
            Route::get('/kuis/{session}/soal', [KuisController::class, 'showQuestion'])
                ->name('mahasiswa.kuis.soal');

            Route::post('/kuis/{session}/jawab', [KuisController::class, 'storeAnswer'])
                ->name('mahasiswa.kuis.jawab');
        });

        // 🏁 Selesai Kuis
        Route::get('/kuis/{session}/selesai', [KuisController::class, 'finish'])
            ->name('mahasiswa.kuis.selesai');

        // 📊 Hasil Kuis
        Route::get('/hasil-kuis', [ResultController::class, 'index'])
            ->name('mahasiswa.hasil-kuis');

        Route::get('/hasil-kuis/{session}', [ResultController::class, 'show'])
            ->name('mahasiswa.hasil-kuis.detail');

        Route::get('/hasil-kuis/{session}/cetak', [ResultController::class, 'exportPdf'])
            ->name('mahasiswa.hasil-kuis.cetak');

        // 📖 Panduan
        Route::get('/panduan', [GuideController::class, 'index'])
            ->name('mahasiswa.panduan');
    });

// ================================
// 🔹 Dynamic dropdown kelas (bebas middleware)
// ================================

Route::get('/get-classes/{major}', function ($majorId) {
    $classes = ClassModel::where('major_id', $majorId)->orderBy('name')->get();
    return response()->json($classes);
});
