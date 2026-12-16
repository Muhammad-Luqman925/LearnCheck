<?php

namespace App\Http\Controllers\Dosen;

use App\Exports\RekapHasilKuisExport;
use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Quiz;
use App\Models\QuizSession;
use App\Services\DiagnosticScoringService;
use App\Services\QuizStandingService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class QuizSessionController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $majorId = $request->query('major_id');
        $classId = $request->query('class_id');
        $quizId = $request->query('quiz_id');
        $today = $request->boolean('today');
        $status = $request->query('status', 'all');

        $activeSessionsCount = QuizSession::whereNull('finished_at')->count();

        $sessions = QuizSession::query()
            ->with(['user.class', 'user.major', 'quiz', 'answers'])
            ->when($search !== '', function ($q) use ($search) {
                $q->whereHas('user', function ($u) use ($search) {
                    $u->where('name', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                        ->orWhere('university', 'like', "%{$search}%");
                });
            })
            ->when($today, fn ($q) => $q->whereDate('created_at', now()->toDateString()))
            ->when($status === 'active', fn ($q) => $q->whereNull('finished_at'))
            ->when($status === 'finished', fn ($q) => $q->whereNotNull('finished_at'))
            ->when($majorId, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('major_id', $majorId)))
            ->when($classId, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('class_id', $classId)))
            ->when($quizId, fn ($q) => $q->where('quiz_id', $quizId))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        // Hitung kategori & rata-rata skor (Opsi B) untuk setiap baris halaman saat ini
        $sessions->getCollection()->transform(function (QuizSession $session) {
            $count = $session->answers->count();
            if ($count > 0) {
                $total = $session->answers->sum(fn ($ans) => DiagnosticScoringService::calculateScore($ans));
                $avg = round($total / $count, 2);
                $classification = DiagnosticScoringService::classifyAverage($avg);
                $session->computed_average = $avg;
                $session->computed_category = $classification['short'];
                $session->computed_color = $classification['tailwind'];
            } else {
                $session->computed_average = 0;
                $session->computed_category = '-';
                $session->computed_color = 'gray';
            }

            $session->computed_duration = $session->finished_at
                ? DiagnosticScoringService::formatDuration($session)
                : 'Belum Selesai';

            return $session;
        });

        $majors = Major::orderBy('name')->get();
        $classes = $majorId
            ? ClassModel::where('major_id', $majorId)->orderBy('name')->get()
            : ClassModel::orderBy('name')->get();
        $quizzes = Quiz::orderBy('title')->get();

        return view('dosen.quiz-sessions.index', compact(
            'sessions',
            'majors',
            'classes',
            'quizzes',
            'search',
            'majorId',
            'classId',
            'quizId',
            'today',
            'status',
            'activeSessionsCount'
        ));
    }

    public function show(QuizSession $quizSession)
    {
        $quizSession->load(['user.major', 'user.class', 'quiz.topics']);
        $summary = DiagnosticScoringService::summarizeSession($quizSession);

        return view('dosen.quiz-sessions.show', array_merge($summary, [
            'session' => $quizSession,
            'user' => $quizSession->user,
        ]));
    }

    public function export(Request $request)
    {
        $filters = $request->only(['quiz_id', 'major_id', 'class_id']);
        $filename = 'rekap_hasil_kuis_mahasiswa_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new RekapHasilKuisExport($filters), $filename);
    }

    public function forceFinish(QuizSession $quizSession)
    {
        if ($quizSession->finished_at === null) {
            $quizSession->update(['finished_at' => now()]);
            QuizStandingService::forgetQuizCache($quizSession->quiz_id);
        }

        return back()->with('success', 'Sesi mahasiswa berhasil ditutup paksa.');
    }

    public function destroy(QuizSession $quizSession)
    {
        $quizId = $quizSession->quiz_id;
        $quizSession->delete();
        QuizStandingService::forgetQuizCache($quizId);

        return redirect()->route('dosen.quiz-sessions.index')
            ->with('success', 'Data hasil kuis berhasil dihapus.');
    }
}
