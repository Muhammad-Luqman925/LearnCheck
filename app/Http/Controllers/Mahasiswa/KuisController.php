<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizSession;
use App\Models\QuizAnswer;
use App\Models\User;
use App\Models\Question;
use Illuminate\Http\Request;
use App\Services\AdaptiveEngine;
use App\Services\DiagnosticScoringService;
use App\Services\QuizStandingService;
use Illuminate\Support\Facades\Log;

class KuisController extends Controller
{
    private function authorizeSession(QuizSession $session): User
    {
        $user = auth()->user() ?? User::find(session('mahasiswa_id'));

        if (! $user) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        if ((int) $session->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki akses ke sesi kuis ini.');
        }

        return $user;
    }

    /**
     * Halaman daftar kuis mahasiswa.
     */
    public function index()
    {
        $user = auth()->user() ?? User::find(session('mahasiswa_id'));
        if (! $user) {
            return redirect()->route('login')
                ->with('error', 'Silakan isi data terlebih dahulu.');
        }

        $quizzes = Quiz::where('is_active', true)->withCount('topics')->get();
        $sessions = QuizSession::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get()
            ->unique('quiz_id')
            ->keyBy('quiz_id');

        $standingsMap = QuizStandingService::getUserStandingsSummary((int) $user->id)['by_quiz'];

        $daftarKuis = $quizzes->map(function ($quiz) use ($sessions, $standingsMap) {
            $session = $sessions->get($quiz->id);
            $standing = $standingsMap[$quiz->id] ?? null;

            return [
                'id' => $quiz->id,
                'judul' => $quiz->title,
                'deskripsi' => $quiz->description,
                'jumlah_topik' => $quiz->topics_count ?? 0,
                'tanggal' => $session?->created_at ? $session->created_at->format('d M Y') : '-',
                'durasi' => $quiz->duration,
                'status' => $session
                    ? ($session->finished_at
                        ? 'Sudah Dikerjakan'
                        : ($session->stopped_by === 'browser_close' ? 'Terhenti' : 'Sedang Dikerjakan'))
                    : 'Belum Dikerjakan',
                'warna' => $session ? 'green' : 'red',
                'aksi' => $session ? 'Selesai' : 'Mulai Kuis',
                'stopped_by' => $session?->stopped_by,
                'session_id' => $session?->id,
                'session' => $session,
                'standing' => $standing,
            ];
        });

        return view('pages.mahasiswa.kuis', compact('daftarKuis'));
    }

    /**
     * Verifikasi kode akses kuis sebelum mulai.
     */
    public function verifyCode(Request $request, Quiz $quiz)
    {
        $request->validate([
            'access_code' => 'required|string',
        ]);

        if (! $quiz->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Kuis tidak aktif.',
            ]);
        }

        if ($quiz->access_code !== $request->access_code) {
            return response()->json([
                'success' => false,
                'message' => 'Kode kuis tidak valid.',
            ]);
        }

        session(['quiz_access_' . $quiz->id => true]);

        return response()->json([
            'success' => true,
            'redirect' => route('mahasiswa.kuis.mulai', $quiz->id),
        ]);
    }

    /**
     * Mulai kuis → buat sesi baru.
     */
    public function start($quizId)
    {
        $user = auth()->user() ?? User::find(session('mahasiswa_id'));
        if (! $user) {
            return redirect()->route('login')
                ->with('error', 'Silakan isi data terlebih dahulu.');
        }

        $quiz = Quiz::with('topics')->findOrFail($quizId);

        if (! $quiz->is_active) {
            return redirect()->route('mahasiswa.kuis')
                ->with('error', 'Kuis sedang tidak aktif.');
        }

        // 🔒 WAJIB lolos verifikasi kode
        if (! session('quiz_access_' . $quiz->id)) {
            return redirect()->route('mahasiswa.kuis')
                ->with('error', 'Akses kuis tidak sah. Masukkan kode kuis terlebih dahulu.');
        }

        // ❗ Cegah bikin session ganda (aktif atau sudah selesai)
        $existingSession = QuizSession::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->latest()
            ->first();

        if ($existingSession) {
            if ($existingSession->finished_at) {
                return redirect()->route('mahasiswa.kuis.selesai', $existingSession->id)
                    ->with('info', 'Anda sudah menyelesaikan kuis ini.');
            }

            return redirect()->route('mahasiswa.kuis.soal', $existingSession->id);
        }

        // 🔹 Ambil & acak topik dengan Fisher-Yates (shuffle)
        $topics = $quiz->topics()->pluck('topics.id')->toArray();
        shuffle($topics);
        $topicOrder = array_values($topics);

        $session = QuizSession::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'started_at' => now(),
            'topic_order' => $topicOrder,
            'end_time' => now()->addSeconds((int) $quiz->duration),
            'current_topic_index' => 0,
            'current_level' => 'sedang',
            'extra_question' => false,
        ]);

        session()->forget('quiz_access_' . $quiz->id);

        return redirect()->route('mahasiswa.kuis.soal', $session->id);
    }

    /**
     * Halaman pengerjaan kuis (menampilkan soal aktif).
     */
    public function showQuestion(QuizSession $session)
    {
        $user = $this->authorizeSession($session);

        if ($session->stopped_by === 'browser_close') {
            return redirect()->route('mahasiswa.dashboard')
                ->with('warning', 'Kuis sebelumnya terhenti. Silakan lanjutkan dari dashboard.');
        }

        // 🔹 Hitung sisa waktu sebelum memanggil engine
        $remaining = $session->end_time
            ? max((int) now()->diffInSeconds($session->end_time, false), 0)
            : (int) ($session->quiz?->duration ?? 0);

        if ($remaining <= 0) {
            $session->update(['finished_at' => now()]);
            QuizStandingService::forgetQuizCache($session->quiz_id);

            return redirect()->route('mahasiswa.kuis.selesai', $session->id)
                ->with('info', 'Waktu kuis telah habis.');
        }

        $question = AdaptiveEngine::nextQuestion($session);

        if (! $question) {
            return redirect()->route('mahasiswa.kuis.selesai', $session->id)
                ->with('success', 'Kuis selesai! Semua topik telah dikerjakan.');
        }

        $topics = is_array($session->topic_order)
            ? $session->topic_order
            : json_decode($session->topic_order ?? '[]', true);

        $topicId = $topics[$session->current_topic_index] ?? null;
        $topic = $topicId ? $session->quiz->topics()->find($topicId) : null;

        return view('pages.mahasiswa.kuis-kerjakan', [
            'user' => $user,
            'session' => $session,
            'quiz' => $session->quiz,
            'question' => $question,
            'topic' => $topic,
            'currentIndex' => $session->answers()->count() + 1,
            'currentTopicNumber' => min(count($topics), ((int) $session->current_topic_index) + 1),
            'totalTopics' => count($topics),
            'totalDuration' => $session->quiz->duration,
            'remainingTime' => $remaining,
        ]);
    }

    /**
     * Simpan jawaban mahasiswa dan lanjut ke soal berikutnya.
     */
    public function storeAnswer(Request $request, QuizSession $session)
    {
        $this->authorizeSession($session);

        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'selected_answer' => 'required|string',
            'selected_reason' => 'required|string',
            'confidence_concept' => 'required|string',
            'confidence_reason' => 'required|string',
        ]);

        // Cegah duplikasi submit (double click)
        $alreadyAnswered = QuizAnswer::where('quiz_session_id', $session->id)
            ->where('question_id', $request->question_id)
            ->exists();

        if ($alreadyAnswered) {
            return redirect()->route('mahasiswa.kuis.soal', $session->id);
        }

        $question = Question::findOrFail($request->question_id);

        $answerCorrect = trim($request->selected_answer) === trim($question->correct_answer_text);
        $reasonCorrect = trim($request->selected_reason) === trim($question->correct_reason_text);

        $nextQuestion = \Illuminate\Support\Facades\DB::transaction(function () use ($session, $question, $request, $answerCorrect, $reasonCorrect) {
            $answer = QuizAnswer::create([
                'quiz_session_id' => $session->id,
                'question_id' => $question->id,
                'selected_answer' => $request->selected_answer,
                'selected_reason' => $request->selected_reason,
                'confidence_concept' => $request->confidence_concept,
                'confidence_reason' => $request->confidence_reason,
                'is_correct_answer' => $answerCorrect,
                'is_correct_reason' => $reasonCorrect,
            ]);

            $session->refresh();

            return AdaptiveEngine::evaluateNextStep($session, $answer);
        });

        if (! $nextQuestion) {
            return redirect()->route('mahasiswa.kuis.selesai', $session->id)
                ->with('success', 'Kuis selesai! Diagnosis telah berhasil disusun.');
        }

        return redirect()->route('mahasiswa.kuis.soal', $session->id);
    }

    /**
     * Halaman ringkasan setelah kuis selesai.
     */
    public function finish(QuizSession $session)
    {
        $user = $this->authorizeSession($session);

        $session->loadMissing(['quiz.topics', 'diagnostics.topic']);
        $summary = DiagnosticScoringService::summarizeSession($session);

        $answers = $summary['answers'];
        $totalQuestions = $summary['jumlahSoal'];
        $totalCorrect = $summary['jumlahBenar'];
        $totalWrong = $summary['totalSalah'];
        $averageScore = $summary['averageScore'];
        $finalResult = $summary['finalResult'];
        $masteryPercent = $totalQuestions > 0 ? round(($averageScore / 3.0) * 100, 1) : 0.0;
        $durasi = $summary['durasi'];
        $topicResults = $summary['topicResults'];
        $diagnostics = $session->diagnostics ?? collect([]);

        $standings = $session->quiz_id
            ? QuizStandingService::getStandingsForQuiz((int) $session->quiz_id)
            : collect();
        $myStanding = QuizStandingService::findUserStanding($standings, (int) $user->id);

        return view('pages.mahasiswa.kuis-selesai', compact(
            'user',
            'session',
            'answers',
            'diagnostics',
            'totalQuestions',
            'totalCorrect',
            'totalWrong',
            'averageScore',
            'finalResult',
            'masteryPercent',
            'durasi',
            'topicResults',
            'standings',
            'myStanding'
        ));
    }

    public function markClosed(Request $request)
    {
        $userId = auth()->id() ?? session('mahasiswa_id');
        $sessionId = $request->input('session_id');

        if (! $sessionId) {
            $decoded = json_decode($request->getContent(), true);
            $sessionId = $decoded['session_id'] ?? null;
        }

        $session = QuizSession::where('id', $sessionId)
            ->where('user_id', $userId)
            ->whereNull('finished_at')
            ->first();

        if ($session) {
            $session->stopped_by = $request->input('reason', 'browser_close');
            $session->save();

            Log::info("Quiz close/violation detected for session {$session->id}");

            return response()->json(['status' => 'ok']);
        }

        return response()->json(['status' => 'not_found'], 404);
    }

    /**
     * Lanjutkan kuis yang sempat terputus.
     */
    public function resume(QuizSession $session)
    {
        $this->authorizeSession($session);

        if ($session->finished_at) {
            return redirect()->route('mahasiswa.kuis.selesai', $session->id)
                ->with('info', 'Kuis ini sudah selesai.');
        }

        if ($session->stopped_by === 'browser_close') {
            $session->stopped_by = null;
            $session->save();
        }

        return redirect()->route('mahasiswa.kuis.soal', $session->id);
    }
}
