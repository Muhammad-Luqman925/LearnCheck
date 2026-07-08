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
use Illuminate\Support\Facades\Log;

class KuisController extends Controller
{
    /**
     * Halaman daftar kuis mahasiswa.
     */
    public function index()
    {
        $user = User::find(session('mahasiswa_id'));
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Silakan isi data terlebih dahulu.');
        }

        $quizzes = Quiz::where('is_active', true)->get();
        $sessions = QuizSession::where('user_id', $user->id)->get()->keyBy('quiz_id');

        $daftarKuis = $quizzes->map(function ($quiz) use ($sessions) {
            $session = $sessions->get($quiz->id);
            return [
                'id' => $quiz->id,
                'judul' => $quiz->title,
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

        if (!$quiz->is_active) {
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

        // Simpan tanda lolos verifikasi (session-based)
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
        $user = User::find(session('mahasiswa_id'));
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Silakan isi data terlebih dahulu.');
        }

        $quiz = Quiz::with('topics')->findOrFail($quizId);

        // 🔒 WAJIB lolos verifikasi kode
        if (!session('quiz_access_' . $quiz->id)) {
            return redirect()->route('mahasiswa.kuis')
                ->with('error', 'Akses kuis tidak sah. Masukkan kode kuis terlebih dahulu.');
        }

        // ❗ Cegah bikin session ganda
        $existingSession = QuizSession::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->whereNull('finished_at')
            ->first();

        if ($existingSession) {
            return redirect()->route('mahasiswa.kuis.soal', $existingSession->id);
        }

        // 🔹 Ambil & acak topik
        $topics = $quiz->topics()->pluck('topics.id')->toArray();

        usort($topics, fn () => random_int(-1, 1));
        $topicOrder = array_values($topics);

        // 🔹 Buat sesi baru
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

        // 🔒 Hapus token akses (sekali pakai)
        session()->forget('quiz_access_' . $quiz->id);

        return redirect()->route('mahasiswa.kuis.soal', $session->id);
    }


    /**
     * Halaman pengerjaan kuis (menampilkan soal aktif).
     */
    public function showQuestion(QuizSession $session)
    {
        $user = User::find(session('mahasiswa_id'));
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Silakan isi data terlebih dahulu.');
        }

        // 🔹 Ambil soal aktif dari engine
        $question = AdaptiveEngine::nextQuestion($session);

        if (!$question) {
            return redirect()->route('mahasiswa.kuis.selesai', $session->id)
                ->with('success', 'Kuis selesai! Semua topik telah dikerjakan.');
        }
        if ($session->stopped_by === 'browser_close') {
            return redirect()->route('mahasiswa.dashboard')
                ->with('warning', 'Kuis sebelumnya terhenti. Silakan lanjutkan dari dashboard.');
        }
        // 🔹 Hitung sisa waktu
        $remaining = max((int) now()->diffInSeconds($session->end_time, false), 0);
        if ($remaining <= 0) {
            return redirect()->route('mahasiswa.kuis.selesai', $session->id)
                ->with('info', 'Waktu kuis telah habis.');
        }

        // 🔹 Ambil topik aktif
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
            'totalDuration' => $session->quiz->duration,
            'remainingTime' => $remaining,
        ]);
    }

    /**
     * Simpan jawaban mahasiswa dan lanjut ke soal berikutnya.
     */
    public function storeAnswer(Request $request, QuizSession $session)
        {
            $request->validate([
                'question_id' => 'required|exists:questions,id',
                'selected_answer' => 'required|string',
                'selected_reason' => 'required|string',
                'confidence_concept' => 'required|string',
                'confidence_reason' => 'required|string',
            ]);

            $question = Question::findOrFail($request->question_id);

            // Bandingkan dengan kunci jawaban
            $answerCorrect = trim($request->selected_answer) === trim($question->correct_answer_text);
            $reasonCorrect = trim($request->selected_reason) === trim($question->correct_reason_text);

            // Simpan jawaban (Data ini akan dibaca oleh AdaptiveEngine)
            $answer = QuizAnswer::create([
                'quiz_session_id' => $session->id,
                'question_id' => $question->id,
                'selected_answer' => $request->selected_answer,
                'selected_reason' => $request->selected_reason,
                'confidence_concept' => $request->confidence_concept, // Tier 2
                'confidence_reason' => $request->confidence_reason,   // Tier 4
                'is_correct_answer' => $answerCorrect,               // Tier 1 result
                'is_correct_reason' => $reasonCorrect,               // Tier 3 result
            ]);

            // Refresh session untuk memastikan state terbaru (level, dll) terbaca
            $session->refresh();

            // Jalankan Engine Adaptif
            $nextQuestion = AdaptiveEngine::evaluateNextStep($session, $answer);

            if (!$nextQuestion) {
                // Jika null, berarti semua topik sudah stabil/selesai sesuai jurnal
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
        $user = User::find(session('mahasiswa_id'));

        $answers = $session->answers;
        $totalQuestions = $answers->count();
        $totalCorrect = $answers->where('is_correct_answer', true)
                                ->where('is_correct_reason', true)
                                ->count();
        $totalWrong = $totalQuestions - $totalCorrect;

        // Diagnostik per topik (opsional)
        $diagnostics = $session->diagnostics ?? collect([]);

        return view('pages.mahasiswa.kuis-selesai', compact(
            'user', 'session', 'answers', 'diagnostics',
            'totalQuestions', 'totalCorrect', 'totalWrong'
        ));
    }
        public function markClosed(Request $request)
                {
                    $session = \App\Models\QuizSession::find($request->session_id);

                    if ($session) {
                        // 🔹 Hanya tandai force-close
                        $session->stopped_by = 'browser_close';
                        $session->save();

                        Log::info("Browser close detected for session {$session->id}");

                        return response()->json(['status' => 'ok']);
                    }

                    return response()->json(['status' => 'not_found'], 404);
                }

    /**
 * Lanjutkan kuis yang sempat terputus.
 */
   public function resume(QuizSession $session)
        {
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
