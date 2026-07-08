<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\ResetPasswordMail; // buat mailable ini (contoh di bawah)

class ForgotPasswordController extends Controller
{
    /**
     * Tampilkan halaman "Lupa Password" (form input NIM)
     */
    public function showLinkRequestForm()
    {
        return view('pages.guest.forgot'); // gunakan page/partial yang sudah kita rencanakan
    }

    /**
     * Terima NIM, generate token, simpan, dan kirim email
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'nim' => 'required|string',
        ]);

        $nim = $request->input('nim');

        Log::info("Password reset requested for NIM: {$nim}");

        // Cari user berdasarkan NIM
        $user = User::where('nim', $nim)->first();

        // Selalu berikan response generik agar tidak bocorkan apakah NIM terdaftar
        $genericResponse = back()->with('status', 'Jika terdapat akun terkait, instruksi reset telah dikirim ke email terdaftar.');

        // Jika user tidak ditemukan atau tidak punya email -> respon generik
        if (! $user || ! $user->email) {
            // opsional: log for admin
            if ($user && ! $user->email) {
                Log::warning("Reset requested but user has no email. NIM: {$nim}, user_id: {$user->id}");
            }
            return $genericResponse;
        }

        // Generate token plaintext (akan dikirim lewat email)
        // NOTE: kamu juga bisa hash(token) sebelum disimpan untuk keamanan ekstra.
        $token = Str::random(64);

        // (Opsional) Batasi jumlah token aktif: hapus token lama untuk email ini
        DB::table('password_resets')->where('email', $user->email)->delete();

        // Simpan token di tabel password_resets (Laravel default structure)
        DB::table('password_resets')->insert([
            'email' => $user->email,
            'token' => $token,
            'created_at' => now(),
        ]);

        // Buat link reset (kamu dapat menyesuaikan path)
        $link = url('/reset-password?token=' . urlencode($token) . '&nim=' . urlencode($user->nim));

        // Kirim email menggunakan Mailable (siapkan App\Mail\ResetPasswordMail)
        try {
            Mail::to($user->email)->send(new ResetPasswordMail($user, $link));
            Log::info("Reset password email sent to: {$user->email} (NIM: {$nim})");
        } catch (\Throwable $e) {
            // jika mail gagal, log dan tetap kembalikan response generik
            Log::error("Failed to send reset email: " . $e->getMessage());
            // (Opsional) kamu bisa memberi tahu admin lewat log/alert
        }

        return $genericResponse;
    }
}
