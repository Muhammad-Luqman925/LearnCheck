<?php

namespace Tests\Feature;

use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizSession;
use App\Models\Topic;
use App\Models\User;
use App\Services\QuizStandingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class QuizStandingTest extends TestCase
{
    use RefreshDatabase;

    private function createStudent(string $name, string $nim, ?int $majorId = null, ?int $classId = null): User
    {
        return User::create([
            'name' => $name,
            'nim' => $nim,
            'university' => 'Universitas Mulawarman',
            'email' => strtolower($nim) . '@example.com',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'major_id' => $majorId,
            'class_id' => $classId,
        ]);
    }

    private function createDosen(): User
    {
        return User::create([
            'name' => 'Dr. Fisika',
            'email' => 'dosen.standing@example.com',
            'password' => Hash::make('password123'),
            'role' => 'dosen',
        ]);
    }

    public function test_standings_are_strictly_separated_per_quiz_and_exclude_unfinished_sessions(): void
    {
        $topic = Topic::create(['name' => 'Mekanika', 'is_active' => true]);
        $question = Question::create([
            'topic_id' => $topic->id,
            'name' => 'MEK-01',
            'difficulty' => 'sedang',
            'question_text' => 'Hukum I Newton membahas tentang?',
            'option_a' => 'Inersia',
            'option_b' => 'Gaya',
            'correct_answer_text' => 'Inersia',
            'reason_a' => 'Resultan gaya nol mempertahankan gerak',
            'reason_b' => 'Percepatan sebanding gaya',
            'correct_reason_text' => 'Resultan gaya nol mempertahankan gerak',
            'is_active' => true,
        ]);

        $quizA = Quiz::create([
            'title' => 'Kuis Mekanika Dasar',
            'duration' => 900,
            'is_active' => true,
            'access_code' => 'MEKA01',
        ]);
        $quizB = Quiz::create([
            'title' => 'Kuis Optika Geometri',
            'duration' => 900,
            'is_active' => true,
            'access_code' => 'OPTI02',
        ]);
        $quizA->topics()->attach($topic->id);
        $quizB->topics()->attach($topic->id);

        $alice = $this->createStudent('Alice Putri', 'NIM2025A1');
        $budi = $this->createStudent('Budi Santoso', 'NIM2025B2');
        $citra = $this->createStudent('Citra Dewi', 'NIM2025C3');

        // Alice completes Quiz A (Score 3 -> 100%)
        $startA = now()->subMinutes(10);
        $sessionAliceA = QuizSession::create([
            'user_id' => $alice->id,
            'quiz_id' => $quizA->id,
            'started_at' => $startA,
            'finished_at' => $startA->copy()->addSeconds(120),
            'topic_order' => [$topic->id],
        ]);
        QuizAnswer::create([
            'quiz_session_id' => $sessionAliceA->id,
            'question_id' => $question->id,
            'selected_answer' => 'Inersia',
            'selected_reason' => 'Resultan gaya nol mempertahankan gerak',
            'confidence_concept' => 'Sangat yakin',
            'confidence_reason' => 'Sangat yakin',
            'is_correct_answer' => true,
            'is_correct_reason' => true,
        ]);

        // Budi is STILL WORKING on Quiz A (unfinished -> must be excluded!)
        QuizSession::create([
            'user_id' => $budi->id,
            'quiz_id' => $quizA->id,
            'started_at' => now()->subMinutes(5),
            'finished_at' => null,
            'topic_order' => [$topic->id],
        ]);

        // Citra completes Quiz B (must NOT appear in Quiz A standings!)
        $startB = now()->subMinutes(8);
        $sessionCitraB = QuizSession::create([
            'user_id' => $citra->id,
            'quiz_id' => $quizB->id,
            'started_at' => $startB,
            'finished_at' => $startB->copy()->addSeconds(80),
            'topic_order' => [$topic->id],
        ]);
        QuizAnswer::create([
            'quiz_session_id' => $sessionCitraB->id,
            'question_id' => $question->id,
            'selected_answer' => 'Inersia',
            'selected_reason' => 'Resultan gaya nol mempertahankan gerak',
            'confidence_concept' => 'Yakin',
            'confidence_reason' => 'Yakin',
            'is_correct_answer' => true,
            'is_correct_reason' => true,
        ]);

        $standingsA = QuizStandingService::getStandingsForQuiz($quizA->id);
        $standingsB = QuizStandingService::getStandingsForQuiz($quizB->id);

        $this->assertCount(1, $standingsA);
        $this->assertSame($alice->id, $standingsA->first()['user_id']);
        $this->assertSame(1, $standingsA->first()['rank']);
        $this->assertSame(100.0, $standingsA->first()['mastery_percent']);

        $this->assertCount(1, $standingsB);
        $this->assertSame($citra->id, $standingsB->first()['user_id']);
        $this->assertSame(1, $standingsB->first()['rank']);
    }

    public function test_standings_rank_by_mastery_then_fastest_duration_tie_breaker(): void
    {
        $topic = Topic::create(['name' => 'Termodinamika', 'is_active' => true]);
        $question = Question::create([
            'topic_id' => $topic->id,
            'name' => 'TERMO-01',
            'difficulty' => 'sedang',
            'question_text' => 'Hukum ke-0 termodinamika membahas keseimbangan?',
            'option_a' => 'Termal',
            'option_b' => 'Mekanik',
            'correct_answer_text' => 'Termal',
            'reason_a' => 'Suhu sama tidak ada aliran kalor netto',
            'reason_b' => 'Tekanan sama',
            'correct_reason_text' => 'Suhu sama tidak ada aliran kalor netto',
            'is_active' => true,
        ]);

        $quiz = Quiz::create([
            'title' => 'Kuis Termodinamika',
            'duration' => 900,
            'is_active' => true,
            'access_code' => 'TERM01',
        ]);
        $quiz->topics()->attach($topic->id);

        $master = $this->createStudent('Master Siswa', 'NIM9001');
        $fastPartial = $this->createStudent('Cepat Parsial', 'NIM9002');
        $slowPartial = $this->createStudent('Lambat Parsial', 'NIM9003');

        $baseTime = now()->subMinutes(20);

        // Slow Partial: score 2 (66.7%) in 200 seconds
        $sSlow = QuizSession::create([
            'user_id' => $slowPartial->id,
            'quiz_id' => $quiz->id,
            'started_at' => $baseTime,
            'finished_at' => $baseTime->copy()->addSeconds(200),
            'topic_order' => [$topic->id],
        ]);
        QuizAnswer::create([
            'quiz_session_id' => $sSlow->id,
            'question_id' => $question->id,
            'selected_answer' => 'Termal',
            'selected_reason' => 'Suhu sama tidak ada aliran kalor netto',
            'confidence_concept' => 'Tidak yakin',
            'confidence_reason' => 'Yakin',
            'is_correct_answer' => true,
            'is_correct_reason' => true,
        ]);

        // Fast Partial: score 2 (66.7%) in 75 seconds -> beats Slow Partial on tie-breaker!
        $sFast = QuizSession::create([
            'user_id' => $fastPartial->id,
            'quiz_id' => $quiz->id,
            'started_at' => $baseTime,
            'finished_at' => $baseTime->copy()->addSeconds(75),
            'topic_order' => [$topic->id],
        ]);
        QuizAnswer::create([
            'quiz_session_id' => $sFast->id,
            'question_id' => $question->id,
            'selected_answer' => 'Termal',
            'selected_reason' => 'Suhu sama tidak ada aliran kalor netto',
            'confidence_concept' => 'Tidak yakin',
            'confidence_reason' => 'Yakin',
            'is_correct_answer' => true,
            'is_correct_reason' => true,
        ]);

        // Master: score 3 (100%) in 300 seconds -> Rank #1 due to higher Mastery %
        $sMaster = QuizSession::create([
            'user_id' => $master->id,
            'quiz_id' => $quiz->id,
            'started_at' => $baseTime,
            'finished_at' => $baseTime->copy()->addSeconds(300),
            'topic_order' => [$topic->id],
        ]);
        QuizAnswer::create([
            'quiz_session_id' => $sMaster->id,
            'question_id' => $question->id,
            'selected_answer' => 'Termal',
            'selected_reason' => 'Suhu sama tidak ada aliran kalor netto',
            'confidence_concept' => 'Sangat yakin',
            'confidence_reason' => 'Sangat yakin',
            'is_correct_answer' => true,
            'is_correct_reason' => true,
        ]);

        $standings = QuizStandingService::getStandingsForQuiz($quiz->id);

        $this->assertSame([$master->id, $fastPartial->id, $slowPartial->id], $standings->pluck('user_id')->all());
        $this->assertSame([1, 2, 3], $standings->pluck('rank')->all());
    }

    public function test_student_and_dosen_standing_pages_and_fullscreen_glass_quiz_render_cleanly(): void
    {
        $major = Major::create(['name' => 'Pendidikan Fisika']);
        $class = ClassModel::create(['name' => 'Fisika A', 'major_id' => $major->id]);

        $student1 = $this->createStudent('Rina Wijaya', 'RAHASIA_NIM_01', $major->id, $class->id);
        $student2 = $this->createStudent('Dimas Pratama', 'RAHASIA_NIM_02', $major->id, $class->id);
        $dosen = $this->createDosen();

        $topic = Topic::create(['name' => 'Gelombang Bunyi', 'is_active' => true]);
        $question = Question::create([
            'topic_id' => $topic->id,
            'name' => 'GEL-01',
            'difficulty' => 'sedang',
            'question_text' => 'Efek Doppler terjadi karena perubahan frekuensi akibat gerak relatif?',
            'option_a' => 'Sumber dan pendengar',
            'option_b' => 'Medium vakum',
            'correct_answer_text' => 'Sumber dan pendengar',
            'reason_a' => 'Panjang gelombang semu berubah terhadap pengamat',
            'reason_b' => 'Bunyi merambat di ruang hampa',
            'correct_reason_text' => 'Panjang gelombang semu berubah terhadap pengamat',
            'is_active' => true,
        ]);

        $quiz = Quiz::create([
            'title' => 'Kuis Gelombang Adaptif',
            'duration' => 900,
            'is_active' => true,
            'access_code' => 'GEL001',
        ]);
        $quiz->topics()->attach($topic->id);

        // Student 1 finished session
        $s1 = QuizSession::create([
            'user_id' => $student1->id,
            'quiz_id' => $quiz->id,
            'started_at' => now()->subMinutes(6),
            'finished_at' => now()->subMinutes(3),
            'topic_order' => [$topic->id],
        ]);
        QuizAnswer::create([
            'quiz_session_id' => $s1->id,
            'question_id' => $question->id,
            'selected_answer' => 'Sumber dan pendengar',
            'selected_reason' => 'Panjang gelombang semu berubah terhadap pengamat',
            'confidence_concept' => 'Sangat yakin',
            'confidence_reason' => 'Sangat yakin',
            'is_correct_answer' => true,
            'is_correct_reason' => true,
        ]);

        // Student 2 active session (to verify Fullscreen Modern Glass quiz UI)
        $s2 = QuizSession::create([
            'user_id' => $student2->id,
            'quiz_id' => $quiz->id,
            'started_at' => now()->subMinute(),
            'end_time' => now()->addMinutes(14),
            'finished_at' => null,
            'topic_order' => [$topic->id],
            'current_topic_index' => 0,
            'current_level' => 'sedang',
        ]);

        // 1. Student 2 views Overall Standing: sees Rina Wijaya, does NOT see Rina's private NIM!
        $this->actingAs($student2)
            ->get(route('mahasiswa.standings', ['quiz_id' => $quiz->id]))
            ->assertOk()
            ->assertSee('Overall Standing')
            ->assertSee('Kuis Gelombang Adaptif')
            ->assertSee('Rina Wijaya')
            ->assertDontSee('RAHASIA_NIM_01');

        // 2. Student 2 opens active quiz room -> Fullscreen Modern Glass renders cleanly
        $this->actingAs($student2)
            ->get(route('mahasiswa.kuis.soal', $s2))
            ->assertOk()
            ->assertSee('lc-quiz-mesh', false)
            ->assertSee('Tier 1 · Konsep Utama')
            ->assertSee('Tier 3 · Penalaran Ilmiah');

        // 3. Student 1 views Post-Quiz Trophy Summary & Standings
        $this->actingAs($student1)
            ->get(route('mahasiswa.kuis.selesai', $s1))
            ->assertOk()
            ->assertSee('Quiz Summary')
            ->assertSee('Standings')
            ->assertSee('Rina Wijaya');

        // 4. Dosen views Overall Standing: sees both name AND NIM
        $this->actingAs($dosen)
            ->get(route('dosen.standings.index', ['quiz_id' => $quiz->id]))
            ->assertOk()
            ->assertSee('Kuis Gelombang Adaptif')
            ->assertSee('Rina Wijaya')
            ->assertSee('RAHASIA_NIM_01');

        // 5. Student cannot access Dosen Standings
        $this->actingAs($student1)
            ->get(route('dosen.standings.index'))
            ->assertForbidden();
    }

    public function test_all_redesigned_guest_student_and_dosen_pages_render_without_errors(): void
    {
        $major = Major::create(['name' => 'Sistem Informasi']);
        $class = ClassModel::create(['name' => 'SI-A', 'major_id' => $major->id]);
        $student = $this->createStudent('Luqman Uji', '2209116001', $major->id, $class->id);
        $dosen = $this->createDosen();

        $topic = Topic::create(['name' => 'Dinamika Rotasi', 'is_active' => true]);
        $question = Question::create([
            'topic_id' => $topic->id,
            'name' => 'ROT-01',
            'difficulty' => 'sedang',
            'question_text' => 'Momen inersia bergantung pada?',
            'option_a' => 'Massa dan jarak ke sumbu putar',
            'option_b' => 'Warna benda',
            'correct_answer_text' => 'Massa dan jarak ke sumbu putar',
            'reason_a' => 'I = sigma m r^2',
            'reason_b' => 'Tidak ada kaitan',
            'correct_reason_text' => 'I = sigma m r^2',
            'is_active' => true,
        ]);
        $quiz = Quiz::create([
            'title' => 'Kuis Rotasi',
            'duration' => 600,
            'is_active' => true,
            'access_code' => 'ROT01',
        ]);
        $quiz->topics()->attach($topic->id);

        $session = QuizSession::create([
            'user_id' => $student->id,
            'quiz_id' => $quiz->id,
            'started_at' => now()->subMinutes(5),
            'finished_at' => now()->subMinutes(2),
            'topic_order' => [$topic->id],
        ]);
        QuizAnswer::create([
            'quiz_session_id' => $session->id,
            'question_id' => $question->id,
            'selected_answer' => 'Massa dan jarak ke sumbu putar',
            'selected_reason' => 'I = sigma m r^2',
            'confidence_concept' => 'Sangat yakin',
            'confidence_reason' => 'Yakin',
            'is_correct_answer' => true,
            'is_correct_reason' => true,
        ]);

        // Guest & Auth pages
        foreach (['/', '/tentang', '/login', '/register', '/forgot-password', '/reset-password?token=abc&nim=2209116001', '/dashboard/login'] as $guestUrl) {
            $this->get($guestUrl)->assertOk();
        }

        // Student pages
        foreach ([
            route('mahasiswa.dashboard'),
            route('mahasiswa.kuis'),
            route('mahasiswa.standings'),
            route('mahasiswa.hasil-kuis'),
            route('mahasiswa.hasil-kuis.detail', $session),
            route('mahasiswa.panduan'),
        ] as $studentUrl) {
            $this->actingAs($student)->get($studentUrl)->assertOk();
        }

        // Dosen pages + Excel export
        foreach ([
            route('dosen.dashboard'),
            route('dosen.standings.index', ['quiz_id' => $quiz->id]),
            route('dosen.standings.export', ['quiz_id' => $quiz->id]),
            route('dosen.topics.index'),
            route('dosen.topics.create'),
            route('dosen.questions.index'),
            route('dosen.questions.create'),
            route('dosen.questions.import'),
            route('dosen.quizzes.index'),
            route('dosen.quizzes.create'),
            route('dosen.quiz-sessions.index'),
            route('dosen.quiz-sessions.show', $session),
            route('dosen.mahasiswa.index'),
            route('dosen.mahasiswa.create'),
            route('dosen.majors.index'),
            route('dosen.majors.create'),
            route('dosen.classes.index'),
            route('dosen.classes.create'),
        ] as $dosenUrl) {
            $this->actingAs($dosen)->get($dosenUrl)->assertOk();
        }
    }

    public function test_dummy_showcase_seeder_populates_complete_system_data(): void
    {
        $this->seed(\Database\Seeders\DummyShowcaseSeeder::class);
        $this->seed(\Database\Seeders\DummyShowcaseSeeder::class);

        $this->assertDatabaseHas('users', ['nim' => '2025001', 'role' => 'mahasiswa']);
        $this->assertDatabaseHas('users', ['nim' => '2025050', 'role' => 'mahasiswa']);
        $this->assertDatabaseHas('users', ['email' => 'dosen.demo@learncheck.test', 'role' => 'dosen']);
        $this->assertSame(50, Question::count());

        $codes = ['OPTIKA-K1', 'OPTIKA-K2', 'OPTIKA-K3', 'OPTIKA-K4', 'OPTIKA-K5'];
        $champions = [];

        foreach ($codes as $code) {
            $quiz = Quiz::where('access_code', $code)->withCount('topics')->firstOrFail();
            $this->assertSame(5, $quiz->topics_count, "Quiz {$code} must include all 5 Optika topics.");

            $standings = QuizStandingService::getStandingsForQuiz($quiz->id);
            $this->assertGreaterThanOrEqual(35, $standings->count());

            $categories = $standings->pluck('category')->unique()->all();
            $this->assertContains('Paham Benar', $categories);
            $this->assertContains('Parsial / Transisi', $categories);
            $this->assertContains('Miskonsepsi Lemah', $categories);
            $this->assertContains('Miskonsepsi Kuat', $categories);

            $champions[] = $standings->first()['user_id'];
        }

        // Champions across the 5 quizzes are not all the same user
        $this->assertGreaterThan(1, count(array_unique($champions)));
    }

    public function test_dosen_can_trigger_dummy_seeder_from_panel_and_student_cannot(): void
    {
        $student = $this->createStudent('Siswa Biasa', 'NIM0001');
        $dosen = $this->createDosen();

        $this->actingAs($student)
            ->post(route('dosen.standings.seed-dummy'))
            ->assertForbidden();

        $this->actingAs($dosen)
            ->post(route('dosen.standings.seed-dummy'))
            ->assertRedirect(route('dosen.standings.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('quizzes', ['access_code' => 'OPTIKA-K1']);
        $this->assertDatabaseHas('users', ['nim' => '2025050']);
    }
}
