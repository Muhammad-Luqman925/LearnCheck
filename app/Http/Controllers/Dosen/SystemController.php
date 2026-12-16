<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizSession;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

class SystemController extends Controller
{
    public function index()
    {
        $stats = [
            'admins' => User::where('role', 'admin')->count(),
            'dosens' => User::where('role', 'dosen')->count(),
            'students' => User::where('role', 'mahasiswa')->count(),
            'topics' => Topic::count(),
            'questions' => Question::count(),
            'quizzes' => Quiz::count(),
            'sessions_total' => QuizSession::count(),
            'sessions_active' => QuizSession::whereNull('finished_at')->count(),
        ];

        $envInfo = [
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug'),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'db_connection' => config('database.default'),
            'cache_store' => config('cache.default'),
        ];

        return view('dosen.system.index', compact('stats', 'envInfo'));
    }

    public function clearCache()
    {
        Artisan::call('optimize:clear');

        return redirect()->route('dosen.system.index')
            ->with('success', 'Cache aplikasi, route, dan view berhasil dibersihkan.');
    }
}
