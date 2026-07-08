<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User; 
use Illuminate\Support\Facades\Cookie; 


class LoginController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLoginForm(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('mahasiswa.dashboard');
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return view('pages.guest.login');
    }

    /**
     * Proses login mahasiswa (NIM + password)
     */
    public function login(Request $request)
{
    // Validasi input
    $data = $request->validate([
        'nim' => 'required|string',
        'password' => 'required|string',
    ]);

    $nim = $data['nim'];
    $password = $data['password'];

    Log::info('Login attempt for NIM: '.$nim);

    // Cari user berdasarkan NIM
    $user = User::where('nim', $nim)->first();

    if (! $user) {
        Log::warning("Login FAILED - user not found for nim: {$nim}");
        throw ValidationException::withMessages([
            'nim' => ['NIM atau password salah.'],
        ]);
    }

    $dbHash = $user->password;

    // 1) Jika hash cocok -> login biasa
    if (Hash::check($password, $dbHash)) {
        // Re-hash jika perlu
        if (Hash::needsRehash($dbHash)) {
            $user->password = Hash::make($password);
            $user->save();
            Log::info("Password rehashed for user_id: {$user->id}");
        }

        // LOGIN
        Auth::login($user);

        // Regenerate session dan set session custom
        $request->session()->regenerate();
        session(['mahasiswa_id' => $user->id]);

        // Buat token Sanctum dan queue cookie (opsional tapi berguna)
        try {
            $token = $user->createToken('learncheck_token')->plainTextToken;
            Cookie::queue('api_token', $token, 60 * 24 * 30); // 30 hari
        } catch (\Throwable $e) {
            Log::warning('Sanctum token not created (login): '.$e->getMessage());
        }

        Log::info('Login SUCCESS (hashed) for user_id: '.Auth::id());
        Log::info('Auth check after login: '.(Auth::check() ? 'yes' : 'no').', session_id: '.$request->session()->getId());

        return redirect()->intended(route('mahasiswa.dashboard'))
            ->with('success', 'Selamat datang kembali!');
    }

    // 2) Jika Hash::check false, periksa kemungkinan password disimpan sebagai plaintext
    $isProbablyPlaintext = ($dbHash === $password) || (mb_strlen($dbHash) < 60);

    if ($isProbablyPlaintext) {
        // Rehash dan simpan
        $user->password = Hash::make($password);
        $user->save();

        // Login user setelah migrasi password
        Auth::login($user);
        $request->session()->regenerate();
        session(['mahasiswa_id' => $user->id]);

        try {
            $token = $user->createToken('learncheck_token')->plainTextToken;
            Cookie::queue('api_token', $token, 60 * 24 * 30);
        } catch (\Throwable $e) {
            Log::warning('Sanctum token not created (migrated): '.$e->getMessage());
        }

        Log::info('Login SUCCESS (plaintext migrated) for user_id: '.Auth::id());
        Log::info('Auth check after login: '.(Auth::check() ? 'yes' : 'no').', session_id: '.$request->session()->getId());

        return redirect()->intended(route('mahasiswa.dashboard'))
            ->with('success', 'Selamat datang kembali! (password di-migrate)');
    }

    // 3) Gagal semua -> tolak login
    Log::warning('Login FAILED for NIM: '.$nim);
    throw ValidationException::withMessages([
        'nim' => ['NIM atau password salah.'],
    ]);
}

    /**
     * Logout mahasiswa
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Hapus session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Log::info('User logged out.');

        return redirect()->route('guest.home')
            ->with('success', 'Anda telah logout.');
    }
}
