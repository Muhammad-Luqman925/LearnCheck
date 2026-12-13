<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizSession;
use App\Models\Topic;
use App\Models\User;
use App\Services\DiagnosticScoringService;
use App\Services\QuizStandingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $university = $request->query('university');
        $majorId = $request->query('major_id');
        $classId = $request->query('class_id');
        $quizId = $request->query('quiz_id');

        // 1. Overview Stats (4 lightweight COUNT queries)
        $stats = [
            'active_topics' => Topic::where('is_active', true)->count(),
            'total_questions' => Question::count(),
            'total_quizzes' => Quiz::count(),
            'active_students' => QuizSession::distinct('user_id')->count('user_id'),
        ];

        // 2. Filter dropdown options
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
        $quizzes = Quiz::orderBy('title')->get();

        // 3. Sebaran Kategori Pemahaman Mahasiswa (Opsi B)
        $sessions = QuizSession::query()
            ->whereNotNull('finished_at')
            ->with('answers')
            ->when($university, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('university', $university)))
            ->when($majorId, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('major_id', $majorId)))
            ->when($classId, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('class_id', $classId)))
            ->when($quizId, fn ($q) => $q->where('quiz_id', $quizId))
            ->get();

        $categoryCounts = [
            'Paham Benar' => 0,
            'Parsial / Transisi' => 0,
            'Miskonsepsi Lemah' => 0,
            'Miskonsepsi Kuat' => 0,
        ];

        $masteryAccumulator = [];

        foreach ($sessions as $session) {
            $count = $session->answers->count();
            if ($count === 0) {
                continue;
            }

            $totalScore = $session->answers->sum(fn ($ans) => DiagnosticScoringService::calculateScore($ans));
            $avg = $totalScore / $count;
            $masteryAccumulator[] = ($avg / 3.0) * 100;
            $label = DiagnosticScoringService::classifyAverage($avg)['short'];

            if (isset($categoryCounts[$label])) {
                $categoryCounts[$label]++;
            }
        }

        $stats['completed_sessions'] = $sessions->count();
        $stats['avg_mastery'] = count($masteryAccumulator) > 0
            ? round(array_sum($masteryAccumulator) / count($masteryAccumulator), 1)
            : 0.0;

        $spotlightQuiz = $quizId
            ? $quizzes->firstWhere('id', (int) $quizId)
            : $quizzes->first();

        $topStandings = $spotlightQuiz
            ? QuizStandingService::getStandingsForQuiz((int) $spotlightQuiz->id, [
                'university' => $university,
                'major_id' => $majorId,
                'class_id' => $classId,
            ])->take(5)
            : collect();

        // 4. Tingkat Kesulitan Mahasiswa per Topik — 1 SQL GROUP BY (Zero N+1!)
        $difficultyRows = DB::table('topics')
            ->leftJoin('questions', 'questions.topic_id', '=', 'topics.id')
            ->leftJoin('quiz_answers', 'quiz_answers.question_id', '=', 'questions.id')
            ->leftJoin('quiz_sessions', 'quiz_sessions.id', '=', 'quiz_answers.quiz_session_id')
            ->leftJoin('users', 'users.id', '=', 'quiz_sessions.user_id')
            ->whereNull('topics.deleted_at')
            ->when($university, fn ($q) => $q->where('users.university', $university))
            ->when($majorId, fn ($q) => $q->where('users.major_id', $majorId))
            ->when($classId, fn ($q) => $q->where('users.class_id', $classId))
            ->when($quizId, fn ($q) => $q->where('quiz_sessions.quiz_id', $quizId))
            ->groupBy('topics.id', 'topics.name')
            ->orderBy('topics.name')
            ->select([
                'topics.name as topic_name',
                DB::raw('COUNT(quiz_answers.id) as total_answers'),
                DB::raw('SUM(CASE WHEN quiz_answers.is_correct_answer = 0 THEN 1 ELSE 0 END) as wrong_answers'),
            ])
            ->get();

        $topicDifficulty = $difficultyRows->map(function ($row) {
            $total = (int) $row->total_answers;
            $wrong = (int) $row->wrong_answers;

            return [
                'topic' => $row->topic_name,
                'difficulty' => $total > 0 ? round(($wrong / $total) * 100, 1) : 0,
                'total' => $total,
            ];
        });

        return view('dosen.dashboard', [
            'stats' => $stats,
            'universities' => $universities,
            'majors' => $majors,
            'classes' => $classes,
            'quizzes' => $quizzes,
            'filters' => [
                'university' => $university,
                'major_id' => $majorId,
                'class_id' => $classId,
                'quiz_id' => $quizId,
            ],
            'categoryCounts' => $categoryCounts,
            'topicDifficulty' => $topicDifficulty,
            'spotlightQuiz' => $spotlightQuiz,
            'topStandings' => $topStandings,
        ]);
    }
}
