<?php

namespace Tests\Feature;

use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SessionAndCsrfRecoveryTest extends TestCase
{
    public function test_session_cookie_name_is_isolated_for_subdomain_safety(): void
    {
        $this->assertSame('learncheck_v2_session', config('session.cookie'));
    }

    public function test_expired_csrf_419_on_form_redirects_back_cleanly_without_password_leak(): void
    {
        Route::middleware('web')->post('/_test-csrf-expired', function () {
            throw new TokenMismatchException('CSRF token mismatch.');
        });

        $response = $this->from('/login')->post('/_test-csrf-expired', [
            'nim' => '2205101042',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('error');
        $this->assertSame('2205101042', session('_old_input.nim'));
        $this->assertNull(session('_old_input.password'));
    }

    public function test_expired_csrf_419_on_logout_redirects_cleanly_to_home(): void
    {
        Route::middleware('web')->post('/keluar', function () {
            throw new TokenMismatchException('CSRF token mismatch.');
        });

        $this->post('/keluar')->assertRedirect(route('guest.home'));
    }
}
