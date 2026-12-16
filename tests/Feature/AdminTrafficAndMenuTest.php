<?php

namespace Tests\Feature;

use App\Models\TrafficLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTrafficAndMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_dosen_login_redirect_and_have_separated_menus(): void
    {
        $admin = User::create([
            'name' => 'Admin Sistem',
            'email' => 'admin.sys@test.local',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $dosen = User::create([
            'name' => 'Dosen Pengajar',
            'email' => 'dosen.teach@test.local',
            'password' => Hash::make('password123'),
            'role' => 'dosen',
        ]);

        // Admin login redirects to traffic analytics
        $this->post(route('dosen.login.submit'), [
            'email' => 'admin.sys@test.local',
            'password' => 'password123',
        ])->assertRedirect(route('dosen.traffic.index'));

        // Admin sees traffic & admin menus, NOT dosen grading menus
        $this->actingAs($admin)->get(route('dosen.traffic.index'))
            ->assertOk()
            ->assertSee('Analisis Trafik')
            ->assertSee('Kelola Dosen &amp; Admin', false)
            ->assertSee('Pengaturan Sistem')
            ->assertDontSee('Overall Standing')
            ->assertDontSee('Kumpulan Soal')
            ->assertDontSee('Analisis Butir Soal');

        auth()->logout();

        // Dosen login redirects to academic dashboard
        $this->post(route('dosen.login.submit'), [
            'email' => 'dosen.teach@test.local',
            'password' => 'password123',
        ])->assertRedirect(route('dosen.dashboard'));

        // Dosen sees grading menus, NOT traffic or admin menus
        $this->actingAs($dosen)->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertSee('Overall Standing')
            ->assertSee('Analisis Butir Soal')
            ->assertDontSee('Analisis Trafik')
            ->assertDontSee('Kelola Dosen &amp; Admin', false);
    }

    public function test_traffic_middleware_logs_requests_and_admin_can_export_and_prune(): void
    {
        $admin = User::create([
            'name' => 'Admin Traffic',
            'email' => 'admin.trf@test.local',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $dosen = User::create([
            'name' => 'Dosen Blocked',
            'email' => 'dosen.blk@test.local',
            'password' => Hash::make('password123'),
            'role' => 'dosen',
        ]);

        // Visit public home page as guest -> should be logged
        $this->get('/')->assertOk();
        $this->assertDatabaseHas('traffic_logs', [
            'path' => '/',
            'role' => 'guest',
        ]);

        // Static asset path should NOT be logged
        $this->get('/images/logo.svg');
        $this->assertDatabaseMissing('traffic_logs', [
            'path' => '/images/logo.svg',
        ]);

        // Old log for prune test
        TrafficLog::create([
            'role' => 'guest',
            'method' => 'GET',
            'path' => '/old-page',
            'status_code' => 200,
            'response_time_ms' => 12,
            'device_type' => 'desktop',
            'created_at' => now()->subDays(45),
        ]);

        // Dosen gets 403 on traffic routes
        $this->actingAs($dosen)->get(route('dosen.traffic.index'))->assertStatus(403);
        $this->actingAs($dosen)->get(route('dosen.traffic.export'))->assertStatus(403);
        $this->actingAs($dosen)->delete(route('dosen.traffic.prune'))->assertStatus(403);

        // Admin can view, export CSV, and prune old logs
        $this->actingAs($admin)->get(route('dosen.traffic.index', ['range' => '24h']))
            ->assertOk()
            ->assertSee('Tren Kunjungan Web');

        $this->actingAs($admin)->get(route('dosen.traffic.export'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $this->actingAs($admin)->delete(route('dosen.traffic.prune'))
            ->assertRedirect(route('dosen.traffic.index'));

        $this->assertDatabaseMissing('traffic_logs', ['path' => '/old-page']);
    }
}
