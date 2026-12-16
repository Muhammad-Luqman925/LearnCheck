<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizSession;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminMenuImprovementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_dosen_users_and_dosen_cannot_access_admin_routes(): void
    {
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@test.local',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $dosen = User::create([
            'name' => 'Dosen Biasa',
            'email' => 'dosen@test.local',
            'password' => Hash::make('password123'),
            'role' => 'dosen',
        ]);

        // Dosen gets 403 on admin-only routes
        $this->actingAs($dosen)->get(route('dosen.users.index'))->assertStatus(403);
        $this->actingAs($dosen)->get(route('dosen.system.index'))->assertStatus(403);

        // Dosen dashboard should not show Administrasi sidebar section
        $this->actingAs($dosen)->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertDontSee('Kelola Dosen &amp; Admin', false);

        // Admin can access users & system and sees Administrasi section
        $this->actingAs($admin)->get(route('dosen.users.index'))
            ->assertOk()
            ->assertSee('Admin Utama')
            ->assertSee('Dosen Biasa');

        $this->actingAs($admin)->get(route('dosen.system.index'))
            ->assertOk()
            ->assertSee('Lingkungan Aplikasi');

        // Admin can create a new dosen
        $this->actingAs($admin)->post(route('dosen.users.store'), [
            'name' => 'Dr. Baru',
            'email' => 'baru@test.local',
            'role' => 'dosen',
            'university' => 'Unmul',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dosen.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'baru@test.local',
            'role' => 'dosen',
        ]);

        // Admin cannot delete themselves
        $this->actingAs($admin)->delete(route('dosen.users.destroy', $admin))
            ->assertRedirect(route('dosen.users.index'));
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_dosen_can_update_profile_and_password(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Lama',
            'email' => 'dosen.profil@test.local',
            'password' => Hash::make('oldpassword1'),
            'role' => 'dosen',
        ]);

        $this->actingAs($dosen)->get(route('dosen.profile.edit'))->assertOk();

        $this->actingAs($dosen)->put(route('dosen.profile.update'), [
            'name' => 'Dosen Baru',
            'email' => 'dosen.profil@test.local',
            'university' => 'Universitas Mulawarman',
        ])->assertRedirect(route('dosen.profile.edit'));

        $this->assertSame('Dosen Baru', $dosen->fresh()->name);

        // Wrong current password rejected
        $this->actingAs($dosen)->put(route('dosen.profile.password'), [
            'current_password' => 'wrongpass',
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
        ])->assertSessionHasErrors('current_password');

        // Correct current password updates hash
        $this->actingAs($dosen)->put(route('dosen.profile.password'), [
            'current_password' => 'oldpassword1',
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
        ])->assertRedirect(route('dosen.profile.edit'));

        $this->assertTrue(Hash::check('newpassword1', $dosen->fresh()->password));
    }

    public function test_item_analysis_and_live_session_force_finish_work(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin.ia@test.local',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $student = User::create([
            'name' => 'Mhs Test',
            'nim' => '2025999',
            'email' => 'mhs999@test.local',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
        ]);

        $topic = Topic::create(['name' => 'Cermin Datar', 'is_active' => true]);
        $question = Question::create([
            'topic_id' => $topic->id,
            'name' => 'CD-01',
            'difficulty' => 'sedang',
            'question_text' => 'Bayangan cermin datar bersifat?',
            'option_a' => 'Maya, tegak',
            'option_b' => 'Nyata, terbalik',
            'correct_answer_text' => 'Maya, tegak',
            'reason_a' => 'Perpanjangan sinar pantul',
            'reason_b' => 'Perpotongan langsung',
            'correct_reason_text' => 'Perpanjangan sinar pantul',
            'is_active' => true,
        ]);

        $quiz = Quiz::create([
            'title' => 'Kuis Diagnostik',
            'access_code' => 'TEST-IA',
            'duration' => 1800,
            'is_active' => true,
        ]);

        $activeSession = QuizSession::create([
            'user_id' => $student->id,
            'quiz_id' => $quiz->id,
            'started_at' => now()->subMinutes(5),
            'finished_at' => null,
            'topic_order' => [$topic->id],
        ]);

        QuizAnswer::create([
            'quiz_session_id' => $activeSession->id,
            'question_id' => $question->id,
            'selected_answer' => 'Nyata, terbalik',
            'selected_reason' => 'Perpotongan langsung',
            'confidence_concept' => 'Sangat yakin',
            'confidence_reason' => 'Sangat yakin',
            'is_correct_answer' => false,
            'is_correct_reason' => false,
        ]);

        $this->actingAs($admin)->get(route('dosen.item-analysis.index'))
            ->assertOk()
            ->assertSee('CD-01')
            ->assertSee('100%');

        $this->actingAs($admin)->get(route('dosen.quiz-sessions.index', ['status' => 'active']))
            ->assertOk()
            ->assertSee('Mhs Test')
            ->assertSee('Tutup Paksa');

        $this->actingAs($admin)->patch(route('dosen.quiz-sessions.force-finish', $activeSession))
            ->assertRedirect();

        $this->assertNotNull($activeSession->fresh()->finished_at);
    }

    public function test_mahasiswa_csv_import_and_sample_download(): void
    {
        $admin = User::create([
            'name' => 'Admin Import',
            'email' => 'admin.imp@test.local',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin)->get(route('dosen.mahasiswa.import'))->assertOk();
        $this->actingAs($admin)->get(route('dosen.mahasiswa.import.sample'))->assertOk();

        $csvContent = "nama,nim,email,institusi,jurusan,kelas,password\n"
            . "Rina Sari,2025888,rina@test.local,Unmul,Pendidikan Fisika,Fisika A,secret123\n";
        $file = UploadedFile::fake()->createWithContent('mahasiswa.csv', $csvContent);

        $this->actingAs($admin)->post(route('dosen.mahasiswa.import.store'), [
            'file' => $file,
        ])->assertRedirect(route('dosen.mahasiswa.index'));

        $this->assertDatabaseHas('users', [
            'nim' => '2025888',
            'email' => 'rina@test.local',
            'role' => 'mahasiswa',
        ]);
    }
}
