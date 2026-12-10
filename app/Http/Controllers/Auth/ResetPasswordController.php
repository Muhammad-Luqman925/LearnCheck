<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ResetPasswordController extends Controller
{
    /**
     * Tampilkan halaman reset password
     */
    public function showResetForm(Request $request)
    {
        // token + nim sudah dikirim lewat URL email
        $token = $request->query('token');
        $nim = $request->query('nim');

        if (!$token || !$nim) {
            return redirect()->route('password.request')
                ->with('error', 'Token reset tidak valid.');
        }

        return view('pages.guest.reset', compact('token', 'nim'));
    }

    /**
     * Proses reset password
     */
    public function reset(Request $request)
    {
        // VALIDASI INPUT
        $request->validate([
            'nim' => 'required|string',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Log::info("Reset password attempt for NIM: {$request->nim}");

        // CARI USER
        $user = \App\Models\User::where('nim', $request->nim)->first();

        if (!$user) {
            return back()->withErrors(['nim' => 'Akun tidak ditemukan.']);
        }

        // CARI TOKEN PADA TABEL password_resets
        $resetRecord = DB::table('password_resets')
            ->where('email', $user->email)
            ->first();

        if (! $resetRecord || ! Hash::check($request->token, $resetRecord->token)) {
            return back()->withErrors(['token' => 'Token reset tidak valid.']);
        }

        // CEK EXPIRE TOKEN (MAX 10 MENIT)
        $expiresAt = now()->subMinutes(10);
        if ($resetRecord->created_at < $expiresAt) {
            return back()->withErrors(['token' => 'Token sudah kadaluarsa.']);
        }

        // UPDATE PASSWORD USER
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // HAPUS TOKEN setelah digunakan
        DB::table('password_resets')
            ->where('email', $user->email)
            ->delete();

        Log::info("Password reset SUCCESS for user_id: {$user->id}");

        // JANGAN AUTO LOGIN
        return redirect()->route('login')
            ->with('success', 'Password berhasil direset. Silakan login menggunakan password baru.');
            }
}
