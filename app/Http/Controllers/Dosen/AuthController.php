<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->canAccessDosenPanel()) {
            return redirect()->route(Auth::user()->isAdmin() ? 'dosen.traffic.index' : 'dosen.dashboard');
        }

        return view('dosen.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', trim($credentials['email']))->first();

        $passwordValid = false;
        if ($user && ! empty($user->password)) {
            try {
                $passwordValid = Hash::check($credentials['password'], (string) $user->password);
            } catch (\RuntimeException) {
                $passwordValid = false;
            }
        }

        if (! $user || ! $passwordValid) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        if (! $user->canAccessDosenPanel()) {
            throw ValidationException::withMessages([
                'email' => ['Akun ini tidak memiliki akses ke panel dosen/admin.'],
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $defaultRoute = $user->isAdmin() ? route('dosen.traffic.index') : route('dosen.dashboard');

        return redirect()->intended($defaultRoute)
            ->with('success', 'Selamat datang, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dosen.login')
            ->with('success', 'Anda telah keluar dari panel dosen.');
    }
}
