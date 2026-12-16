<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Dosen\AuthController as DosenAuthController;
use App\Http\Controllers\Dosen\ClassModelController as DosenClassController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Dosen\DosenUserController;
use App\Http\Controllers\Dosen\ItemAnalysisController;
use App\Http\Controllers\Dosen\MahasiswaController as DosenMahasiswaController;
use App\Http\Controllers\Dosen\MajorController as DosenMajorController;
use App\Http\Controllers\Dosen\ProfileController as DosenProfileController;
use App\Http\Controllers\Dosen\QuestionController as DosenQuestionController;
use App\Http\Controllers\Dosen\QuizController as DosenQuizController;
use App\Http\Controllers\Dosen\QuizSessionController as DosenQuizSessionController;
use App\Http\Controllers\Dosen\StandingController as DosenStandingController;
use App\Http\Controllers\Dosen\SystemController as DosenSystemController;
use App\Http\Controllers\Dosen\TopicController as DosenTopicController;
use App\Http\Controllers\Dosen\TrafficAnalyticsController;
use App\Http\Controllers\Guest\GuestController;
use App\Http\Controllers\Mahasiswa\DashboardController;
use App\Http\Controllers\Mahasiswa\GuideController;
use App\Http\Controllers\Mahasiswa\KuisController;
use App\Http\Controllers\Mahasiswa\ResultController;
use App\Http\Controllers\Mahasiswa\StandingController as MahasiswaStandingController;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Route;

// ================================
// 🔹 Halaman Umum (Guest)
// ================================
Route::get('/', [GuestController::class, 'home'])->name('guest.home');
Route::get('/tentang', [GuestController::class, 'about'])->name('guest.about');

// Login / Logout / Register Mahasiswa
Route::post('/keluar', [LoginController::class, 'logout'])->name('guest.logout');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:10,1');

// Forgot / Reset Password
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->middleware('throttle:5,1')
    ->name('password.email');

Route::get('/reset-password', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
    ->middleware('throttle:5,1')
    ->name('password.update');

// ================================
// 🔹 Panel Dosen / Admin (Custom Blade, Tanpa Filament)
// ================================
Route::prefix('dashboard')->name('dosen.')->group(function () {
    Route::get('/login', [DosenAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [DosenAuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');

    Route::middleware('auth.dosen')->group(function () {
        Route::post('/logout', [DosenAuthController::class, 'logout'])->name('logout');

        // Dashboard Analitik
        Route::get('/', [DosenDashboardController::class, 'index'])->name('dashboard');

        // Overall Standing per Kuis
        Route::get('standings', [DosenStandingController::class, 'index'])->name('standings.index');
        Route::get('standings/export', [DosenStandingController::class, 'export'])->name('standings.export');
        Route::post('standings/seed-dummy', [DosenStandingController::class, 'seedDummy'])->name('standings.seed-dummy');

        // Bank Soal: Topik
        Route::resource('topics', DosenTopicController::class)->except(['show']);
        Route::patch('topics/{topic}/toggle', [DosenTopicController::class, 'toggleActive'])->name('topics.toggle');

        // Bank Soal: Pertanyaan & Import Excel
        Route::get('import-questions', [DosenQuestionController::class, 'importForm'])->name('questions.import');
        Route::post('import-questions', [DosenQuestionController::class, 'importStore'])->name('questions.import.store');
        Route::get('import-questions/sample', [DosenQuestionController::class, 'downloadSample'])->name('questions.import.sample');
        Route::resource('questions', DosenQuestionController::class)->except(['show']);
        Route::patch('questions/{question}/toggle', [DosenQuestionController::class, 'toggleActive'])->name('questions.toggle');

        // Bank Soal: Kuis
        Route::resource('quizzes', DosenQuizController::class)->except(['show']);
        Route::patch('quizzes/{quiz}/toggle', [DosenQuizController::class, 'toggleActive'])->name('quizzes.toggle');

        // Hasil Kuis, Live Monitoring & Export Excel
        Route::get('quiz-sessions', [DosenQuizSessionController::class, 'index'])->name('quiz-sessions.index');
        Route::get('quiz-sessions/export', [DosenQuizSessionController::class, 'export'])->name('quiz-sessions.export');
        Route::get('quiz-sessions/{quizSession}', [DosenQuizSessionController::class, 'show'])->name('quiz-sessions.show');
        Route::patch('quiz-sessions/{quizSession}/force-finish', [DosenQuizSessionController::class, 'forceFinish'])->name('quiz-sessions.force-finish');
        Route::delete('quiz-sessions/{quizSession}', [DosenQuizSessionController::class, 'destroy'])->name('quiz-sessions.destroy');

        // Analisis Butir Soal & Miskonsepsi
        Route::get('item-analysis', [ItemAnalysisController::class, 'index'])->name('item-analysis.index');

        // Manajemen Mahasiswa & Import Excel
        Route::get('mahasiswa/import', [DosenMahasiswaController::class, 'importForm'])->name('mahasiswa.import');
        Route::post('mahasiswa/import', [DosenMahasiswaController::class, 'importStore'])->name('mahasiswa.import.store');
        Route::get('mahasiswa/import/sample', [DosenMahasiswaController::class, 'downloadSample'])->name('mahasiswa.import.sample');
        Route::resource('mahasiswa', DosenMahasiswaController::class)->except(['show']);

        // Master Data: Jurusan & Kelas
        Route::resource('majors', DosenMajorController::class)->except(['show']);
        Route::resource('classes', DosenClassController::class)->except(['show']);

        // Profil & Ubah Password
        Route::get('profile', [DosenProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [DosenProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [DosenProfileController::class, 'updatePassword'])->name('profile.password');

        // Khusus Administrator: Analisis Trafik, Kelola Dosen/Admin & Pengaturan Sistem
        Route::middleware('auth.admin')->group(function () {
            Route::get('traffic', [TrafficAnalyticsController::class, 'index'])->name('traffic.index');
            Route::get('traffic/export', [TrafficAnalyticsController::class, 'export'])->name('traffic.export');
            Route::delete('traffic/prune', [TrafficAnalyticsController::class, 'prune'])->name('traffic.prune');
            Route::resource('users', DosenUserController::class)->except(['show']);
            Route::get('system', [DosenSystemController::class, 'index'])->name('system.index');
            Route::post('system/clear-cache', [DosenSystemController::class, 'clearCache'])->name('system.clear-cache');
        });
    });
});

// ================================
// 🔹 Halaman Mahasiswa
// ================================
Route::prefix('mahasiswa')
    ->middleware('auth.sanctum')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('check.active.session')
            ->name('mahasiswa.dashboard');

        Route::get('/kuis', [KuisController::class, 'index'])->name('mahasiswa.kuis');

        Route::post('/kuis/{quiz}/verifikasi-kode', [KuisController::class, 'verifyCode'])
            ->middleware('throttle:15,1')
            ->name('mahasiswa.kuis.verifikasi');

        Route::get('/kuis/{quiz}/mulai', [KuisController::class, 'start'])->name('mahasiswa.kuis.mulai');
        Route::get('/kuis/{session}/lanjut', [KuisController::class, 'resume'])->name('mahasiswa.kuis.resume');
        Route::post('/kuis/mark-closed', [KuisController::class, 'markClosed'])->name('mahasiswa.kuis.markClosed');

        Route::middleware('check.quiz.timer')->group(function () {
            Route::get('/kuis/{session}/soal', [KuisController::class, 'showQuestion'])->name('mahasiswa.kuis.soal');
            Route::post('/kuis/{session}/jawab', [KuisController::class, 'storeAnswer'])->name('mahasiswa.kuis.jawab');
        });

        Route::get('/kuis/{session}/selesai', [KuisController::class, 'finish'])->name('mahasiswa.kuis.selesai');

        Route::get('/hasil-kuis', [ResultController::class, 'index'])->name('mahasiswa.hasil-kuis');
        Route::get('/hasil-kuis/{session}', [ResultController::class, 'show'])->name('mahasiswa.hasil-kuis.detail');
        Route::get('/hasil-kuis/{session}/cetak', [ResultController::class, 'exportPdf'])->name('mahasiswa.hasil-kuis.cetak');

        Route::get('/standings', [MahasiswaStandingController::class, 'index'])->name('mahasiswa.standings');
        Route::get('/panduan', [GuideController::class, 'index'])->name('mahasiswa.panduan');
    });

// ================================
// 🔹 Dynamic dropdown kelas
// ================================
Route::get('/get-classes/{major}', function ($majorId) {
    $classes = ClassModel::where('major_id', $majorId)->orderBy('name')->get(['id', 'name', 'major_id']);

    return response()->json($classes);
});
