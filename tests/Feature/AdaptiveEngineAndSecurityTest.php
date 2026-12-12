<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizSession;
use App\Models\Topic;
use App\Models\User;
use App\Services\AdaptiveEngine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdaptiveEngineAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function createStudent(string $nim = '2025001', string $email = 'mhs1@example.com'): User
    {
        return User::create([
            'name' => 'Mahasiswa ' . $nim,
            'nim' => $nim,
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
        ]);
    }

    private function createDosen(): User
    {
        return User::create([
            'name' => 'Dosen Uji',
            'email' => 'dosen@example.com',
            'password' => Hash::make('password123'),
            'role' => 'dosen',
        ]);
    }

    public function test_student_cannot_access_another_students_quiz_session(): void
    {
        $studentA = $this->createStudent('1001', 'a@example.com');
        $studentB = $this->createStudent('1002', 'b@example.com');

        $topic = Topic::create(['name' => 'Cermin Datar', 'is_active' => true]);
        $quiz = Quiz::create([
            'title' => 'Kuis Optik',
            'duration' => 600,
            'is_active' => true,
            'access_code' => 'OPTIK1',
        ]);
        $quiz->topics()->attach($topic->id);

        $sessionA = QuizSession::create([
            'user_id' => $studentA->id,
            'quiz_id' => $quiz->id,
            'started_at' => now(),
            'end_time' => now()->addMinutes(10),
            'topic_order' => [$topic->id],
            'current_topic_index' => 0,
            'current_level' => 'sedang',
        ]);

        $this->actingAs($studentB)
            ->get(route('mahasiswa.kuis.soal', $sessionA))
            ->assertForbidden();

        $this->actingAs($studentB)
            ->get(route('mahasiswa.kuis.selesai', $sessionA))
            ->assertForbidden();
    }

    public function test_dosen_panel_access_control_and_dashboard_render(): void
    {
        $student = $this->createStudent();
        $dosen = $this->createDosen();

        $this->get(route('dosen.dashboard'))
            ->assertRedirect(route('dosen.login'));

        $this->actingAs($student)
            ->get(route('dosen.dashboard'))
            ->assertForbidden();

        $this->actingAs($dosen)
            ->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Analitik');

        $this->actingAs($dosen)
            ->post(route('dosen.topics.store'), [
                'name' => 'Lensa Cembung',
                'description' => 'Materi lensa',
                'is_active' => 1,
            ])
            ->assertRedirect(route('dosen.topics.index'));

        $this->assertDatabaseHas('topics', ['name' => 'Lensa Cembung']);
    }

    public function test_adaptive_engine_stops_strictly_at_15_questions_and_ignores_inactive_questions(): void
    {
        $student = $this->createStudent();
        $topic1 = Topic::create(['name' => 'Topik 1', 'is_active' => true]);
        $topic2 = Topic::create(['name' => 'Topik 2', 'is_active' => true]);

        // Inactive question should never be served
        Question::create([
            'topic_id' => $topic1->id,
            'name' => 'INACTIVE',
            'difficulty' => 'sedang',
            'question_text' => 'Inactive question',
            'correct_answer_text' => 'A',
            'correct_reason_text' => 'R',
            'is_active' => false,
        ]);

        $activeQ = Question::create([
            'topic_id' => $topic1->id,
            'name' => 'ACTIVE1',
            'difficulty' => 'sedang',
            'question_text' => 'Active question',
            'correct_answer_text' => 'A',
            'correct_reason_text' => 'R',
            'is_active' => true,
        ]);

        $quiz = Quiz::create([
            'title' => 'Kuis Limit',
            'duration' => 600,
            'is_active' => true,
            'access_code' => 'LIMIT1',
        ]);
        $quiz->topics()->attach([$topic1->id, $topic2->id]);

        $session = QuizSession::create([
            'user_id' => $student->id,
            'quiz_id' => $quiz->id,
            'started_at' => now(),
            'end_time' => now()->addMinutes(10),
            'topic_order' => [$topic1->id, $topic2->id],
            'current_topic_index' => 0,
            'current_level' => 'sedang',
        ]);

        $picked = AdaptiveEngine::nextQuestion($session);
        $this->assertSame($activeQ->id, $picked->id);

        // Create 15 answers so global limit is reached
        $lastAnswer = null;
        for ($i = 1; $i <= 15; $i++) {
            $q = Question::create([
                'topic_id' => $topic1->id,
                'name' => "Q{$i}",
                'difficulty' => 'sedang',
                'question_text' => "Soal {$i}",
                'correct_answer_text' => 'A',
                'correct_reason_text' => 'R',
                'is_active' => true,
            ]);

            $lastAnswer = QuizAnswer::create([
                'quiz_session_id' => $session->id,
                'question_id' => $q->id,
                'selected_answer' => 'A',
                'selected_reason' => 'R',
                'confidence_concept' => 'Yakin',
                'confidence_reason' => 'Yakin',
                'is_correct_answer' => true,
                'is_correct_reason' => true,
            ]);
        }

        $next = AdaptiveEngine::evaluateNextStep($session->fresh(), $lastAnswer);
        $this->assertNull($next);
        $this->assertNotNull($session->fresh()->finished_at);
    }

    public function test_soft_deleting_question_preserves_answer_question_id(): void
    {
        $student = $this->createStudent();
        $topic = Topic::create(['name' => 'Optik', 'is_active' => true]);
        $question = Question::create([
            'topic_id' => $topic->id,
            'name' => 'OPT1',
            'difficulty' => 'mudah',
            'question_text' => 'Soal optik',
            'correct_answer_text' => 'A',
            'correct_reason_text' => 'R',
            'is_active' => true,
        ]);
        $quiz = Quiz::create([
            'title' => 'Kuis SoftDelete',
            'duration' => 600,
            'is_active' => true,
            'access_code' => 'SOFT01',
        ]);
        $session = QuizSession::create([
            'user_id' => $student->id,
            'quiz_id' => $quiz->id,
            'started_at' => now(),
            'end_time' => now()->addMinutes(10),
            'topic_order' => [$topic->id],
        ]);
        $answer = QuizAnswer::create([
            'quiz_session_id' => $session->id,
            'question_id' => $question->id,
            'selected_answer' => 'A',
            'selected_reason' => 'R',
            'confidence_concept' => 'Yakin',
            'confidence_reason' => 'Yakin',
            'is_correct_answer' => true,
            'is_correct_reason' => true,
        ]);

        $question->delete(); // soft delete

        $this->assertSame($question->id, $answer->fresh()->question_id);
    }

    public function test_login_rejects_short_non_hashed_password_bypass(): void
    {
        $user = $this->createStudent('9999', 'short@example.com');
        // Force a short invalid password string directly in DB
        \Illuminate\Support\Facades\DB::table('users')
            ->where('id', $user->id)
            ->update(['password' => 'short']);

        $this->post('/login', [
            'nim' => '9999',
            'password' => 'wrongpassword',
        ])->assertSessionHasErrors('nim');

        $this->assertGuest();
    }
}
