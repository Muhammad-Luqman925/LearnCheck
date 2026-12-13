<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizSession;
use App\Models\User;
use App\Services\QuizStandingService;
use Illuminate\Http\Request;

class StandingController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user() ?? User::find(session('mahasiswa_id'));

        if (! $user) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Daftar kuis yang aktif ATAU pernah dikerjakan oleh mahasiswa ini
        $completedQuizIds = QuizSession::where('user_id', $user->id)
            ->whereNotNull('finished_at')
            ->pluck('quiz_id')
            ->unique()
            ->values();

        $quizzes = Quiz::query()
            ->where(function ($q) use ($completedQuizIds) {
                $q->where('is_active', true);
                if ($completedQuizIds->isNotEmpty()) {
                    $q->orWhereIn('id', $completedQuizIds);
                }
            })
            ->withCount(['sessions as completed_participants_count' => function ($q) {
                $q->whereNotNull('finished_at');
            }])
            ->orderByDesc('is_active')
            ->orderBy('title')
            ->get();

        $requestedQuizId = $request->integer('quiz_id');
        $selectedQuiz = null;

        if ($requestedQuizId) {
            $selectedQuiz = $quizzes->firstWhere('id', $requestedQuizId);
        }

        if (! $selectedQuiz && $completedQuizIds->isNotEmpty()) {
            $latestQuizId = QuizSession::where('user_id', $user->id)
                ->whereNotNull('finished_at')
                ->orderByDesc('finished_at')
                ->value('quiz_id');
            $selectedQuiz = $quizzes->firstWhere('id', $latestQuizId);
        }

        if (! $selectedQuiz) {
            $selectedQuiz = $quizzes->first();
        }

        $scope = $request->query('scope', 'all') === 'class' && $user->class_id ? 'class' : 'all';

        $filters = [];
        if ($scope === 'class' && $user->class_id) {
            $filters['class_id'] = (int) $user->class_id;
        }

        $standings = $selectedQuiz
            ? QuizStandingService::getStandingsForQuiz((int) $selectedQuiz->id, $filters)
            : collect();

        $podium = $standings->take(3)->values();
        $myStanding = QuizStandingService::findUserStanding($standings, (int) $user->id);

        return view('pages.mahasiswa.standings', [
            'user' => $user,
            'quizzes' => $quizzes,
            'selectedQuiz' => $selectedQuiz,
            'standings' => $standings,
            'podium' => $podium,
            'myStanding' => $myStanding,
            'scope' => $scope,
        ]);
    }
}
