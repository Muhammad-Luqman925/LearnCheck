<?php

namespace App\Http\Controllers\Dosen;

use App\Exports\QuizStandingExport;
use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Quiz;
use App\Models\User;
use App\Services\QuizStandingService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class StandingController extends Controller
{
    public function index(Request $request)
    {
        $quizzes = Quiz::query()
            ->withCount(['sessions as completed_sessions_count' => function ($q) {
                $q->whereNotNull('finished_at');
            }])
            ->orderByDesc('is_active')
            ->orderBy('title')
            ->get();

        $requestedQuizId = $request->integer('quiz_id');
        $selectedQuiz = $requestedQuizId
            ? $quizzes->firstWhere('id', $requestedQuizId)
            : ($quizzes->sortByDesc('completed_sessions_count')->first() ?? $quizzes->first());

        $university = $request->query('university');
        $majorId = $request->query('major_id');
        $classId = $request->query('class_id');
        $search = trim((string) $request->query('search', ''));

        $filters = [
            'university' => $university,
            'major_id' => $majorId,
            'class_id' => $classId,
            'search' => $search,
        ];

        $standings = $selectedQuiz
            ? QuizStandingService::getStandingsForQuiz((int) $selectedQuiz->id, $filters)
            : collect();

        $podium = $standings->take(3)->values();

        $avgMastery = $standings->isNotEmpty()
            ? round($standings->avg('mastery_percent'), 1)
            : 0.0;

        $soundCount = $standings->where('category', 'Paham Benar')->count();

        $categoryBreakdown = [
            'Paham Benar' => $standings->where('category', 'Paham Benar')->count(),
            'Parsial / Transisi' => $standings->where('category', 'Parsial / Transisi')->count(),
            'Miskonsepsi Lemah' => $standings->where('category', 'Miskonsepsi Lemah')->count(),
            'Miskonsepsi Kuat' => $standings->where('category', 'Miskonsepsi Kuat')->count(),
        ];

        $masteryBuckets = [
            '0–24%' => $standings->filter(fn ($r) => $r['mastery_percent'] < 25)->count(),
            '25–49%' => $standings->filter(fn ($r) => $r['mastery_percent'] >= 25 && $r['mastery_percent'] < 50)->count(),
            '50–74%' => $standings->filter(fn ($r) => $r['mastery_percent'] >= 50 && $r['mastery_percent'] < 75)->count(),
            '75–89%' => $standings->filter(fn ($r) => $r['mastery_percent'] >= 75 && $r['mastery_percent'] < 90)->count(),
            '90–100%' => $standings->filter(fn ($r) => $r['mastery_percent'] >= 90)->count(),
        ];

        $universities = User::where('role', 'mahasiswa')
            ->whereNotNull('university')
            ->where('university', '!=', '')
            ->distinct()
            ->orderBy('university')
            ->pluck('university');

        $majors = Major::orderBy('name')->get();
        $classes = $majorId
            ? ClassModel::where('major_id', $majorId)->orderBy('name')->get()
            : ClassModel::orderBy('name')->get();

        return view('dosen.standings.index', [
            'quizzes' => $quizzes,
            'selectedQuiz' => $selectedQuiz,
            'standings' => $standings,
            'podium' => $podium,
            'avgMastery' => $avgMastery,
            'soundCount' => $soundCount,
            'categoryBreakdown' => $categoryBreakdown,
            'masteryBuckets' => $masteryBuckets,
            'universities' => $universities,
            'majors' => $majors,
            'classes' => $classes,
            'filters' => $filters,
        ]);
    }

    public function export(Request $request)
    {
        $quizId = $request->integer('quiz_id');
        $quiz = $quizId ? Quiz::findOrFail($quizId) : Quiz::orderBy('id')->firstOrFail();

        $filters = $request->only(['university', 'major_id', 'class_id', 'search']);
        $safeTitle = preg_replace('/[^A-Za-z0-9_\-]/', '_', $quiz->title);
        $filename = 'overall_standing_' . $safeTitle . '_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new QuizStandingExport((int) $quiz->id, $quiz->title, $filters), $filename);
    }

    public function seedDummy()
    {
        @set_time_limit(120);

        try {
            app(\Database\Seeders\DummyShowcaseSeeder::class)->run();
            foreach (Quiz::pluck('id') as $qId) {
                QuizStandingService::forgetQuizCache((int) $qId);
            }

            return redirect()->route('dosen.standings.index')
                ->with('success', 'Data dummy Optika berhasil dibuat (5 kuis, 50 peserta, hasil 4-tier variatif).');
        } catch (\Throwable $e) {
            return redirect()->route('dosen.standings.index')
                ->with('error', 'Gagal membuat data dummy: ' . $e->getMessage());
        }
    }
}
