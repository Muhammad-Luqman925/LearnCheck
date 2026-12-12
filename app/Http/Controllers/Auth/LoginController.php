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
            $user = Auth::user();
            if ($user && ($user->isAdmin() || $user->isDosen())) {
                return redirect()->route('dosen.dashboard');
            }
            return redirect()->route('mahasiswa.dashboard');
        }

        return view('pages.guest.login');
    }

    /**
     * Proses login mahasiswa (NIM + password)
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required|string',
            'password' => 'required|string',
        ]);

        $nim = trim($data['nim']);
        $password = $data['password'];

        $user = User::where('nim', $nim)->first();

        $passwordValid = false;
        if ($user && ! empty($user->password)) {
            try {
                $passwordValid = Hash::check($password, (string) $user->password);
            } catch (\RuntimeException) {
                $passwordValid = false;
            }
        }

        if (! $user || ! $passwordValid) {
            Log::warning("Login FAILED for NIM: {$nim}");
            throw ValidationException::withMessages([
                'nim' => ['NIM atau password salah.'],
            ]);
        }

        if (! $user->isMahasiswa()) {
            throw ValidationException::withMessages([
                'nim' => ['Akun ini bukan akun mahasiswa. Silakan login melalui halaman dosen.'],
            ]);
        }

        if (Hash::needsRehash($user->password)) {
            $user->password = Hash::make($password);
            $user->save();
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        session(['mahasiswa_id' => $user->id]);

        Log::info('Login SUCCESS for user_id: ' . $user->id);

        return redirect()->intended(route('mahasiswa.dashboard'))
            ->with('success', 'Selamat datang kembali!');
    }

    /**
     * Logout mahasiswa
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user && method_exists($user, 'tokens')) {
            $user->tokens()->delete();
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Cookie::queue(Cookie::forget('api_token'));

        Log::info('User logged out.');

        return redirect()->route('guest.home')
            ->with('success', 'Anda telah logout.');
    }
}
