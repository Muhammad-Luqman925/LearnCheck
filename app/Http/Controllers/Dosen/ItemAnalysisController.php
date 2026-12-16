<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\Topic;
use App\Services\DiagnosticScoringService;
use Illuminate\Http\Request;

class ItemAnalysisController extends Controller
{
    public function index(Request $request)
    {
        $topicId = $request->query('topic_id');
        $quizId = $request->query('quiz_id');
        $difficulty = $request->query('difficulty', '');
        $sort = $request->query('sort', 'misconception_desc');

        $questions = Question::query()
            ->with('topic')
            ->when($topicId, fn ($q) => $q->where('topic_id', $topicId))
            ->when($difficulty !== '', fn ($q) => $q->where('difficulty', $difficulty))
            ->get()
            ->keyBy('id');

        $answersQuery = QuizAnswer::query()
            ->whereIn('question_id', $questions->keys())
            ->when($quizId, fn ($q) => $q->whereHas('session', fn ($s) => $s->where('quiz_id', $quizId)));

        $grouped = $answersQuery->get()->groupBy('question_id');

        $items = $questions->map(function (Question $question) use ($grouped) {
            $answers = $grouped->get($question->id, collect());
            $total = $answers->count();

            $counts = [3 => 0, 2 => 0, 1 => 0, 0 => 0];
            $scoreSum = 0;
            $wrongConcept = 0;
            $wrongReason = 0;

            foreach ($answers as $ans) {
                $score = DiagnosticScoringService::resolveScore($ans);
                $counts[$score] = ($counts[$score] ?? 0) + 1;
                $scoreSum += $score;
                if (! $ans->is_correct_answer) {
                    $wrongConcept++;
                }
                if (! $ans->is_correct_reason) {
                    $wrongReason++;
                }
            }

            $avgScore = $total > 0 ? round($scoreSum / $total, 2) : null;
            $strongMiscPct = $total > 0 ? round(($counts[0] / $total) * 100, 1) : 0.0;
            $soundPct = $total > 0 ? round(($counts[3] / $total) * 100, 1) : 0.0;
            $conceptErrPct = $total > 0 ? round(($wrongConcept / $total) * 100, 1) : 0.0;
            $reasonErrPct = $total > 0 ? round(($wrongReason / $total) * 100, 1) : 0.0;

            return [
                'question' => $question,
                'total' => $total,
                'counts' => $counts,
                'avg_score' => $avgScore,
                'strong_misc_pct' => $strongMiscPct,
                'sound_pct' => $soundPct,
                'concept_err_pct' => $conceptErrPct,
                'reason_err_pct' => $reasonErrPct,
            ];
        })->values();

        $items = match ($sort) {
            'avg_asc' => $items->sortBy(fn ($item) => $item['avg_score'] ?? 99)->values(),
            'sound_desc' => $items->sortByDesc('sound_pct')->values(),
            'total_desc' => $items->sortByDesc('total')->values(),
            default => $items->sortByDesc('strong_misc_pct')->values(),
        };

        $answeredItems = $items->filter(fn ($i) => $i['total'] > 0);
        $summary = [
            'total_questions' => $items->count(),
            'answered_questions' => $answeredItems->count(),
            'avg_strong_misc' => $answeredItems->isNotEmpty()
                ? round($answeredItems->avg('strong_misc_pct'), 1)
                : 0.0,
            'avg_sound' => $answeredItems->isNotEmpty()
                ? round($answeredItems->avg('sound_pct'), 1)
                : 0.0,
        ];

        $topics = Topic::orderBy('name')->get();
        $quizzes = Quiz::orderBy('title')->get();

        return view('dosen.item-analysis.index', compact(
            'items',
            'summary',
            'topics',
            'quizzes',
            'topicId',
            'quizId',
            'difficulty',
            'sort'
        ));
    }
}
