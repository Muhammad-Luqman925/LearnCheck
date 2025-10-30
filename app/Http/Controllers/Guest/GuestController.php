<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Major;
use App\Models\ClassModel;

class GuestController extends Controller
{
    public function home()
    {
        return view('pages.guest.home');
    }

    public function about()
    {
        return view('pages.guest.about');
    }

    /**
     * 🔹 Tampilkan form login mahasiswa
     */
    public function showLoginForm()
    {
        $majors = Major::orderBy('name')->get();
        $classes = ClassModel::orderBy('name')->get();

        return view('pages.guest.login', compact('majors', 'classes'));
    }

    /**
     * 💾 Proses form login (cek atau buat user mahasiswa)
     */
    public function storeLogin(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'major_id' => 'required|exists:majors,id',
            'class_id' => 'required|exists:classes,id',
        ]);

        // 🔍 Cari user berdasarkan NIM
        $user = User::where('nim', $validated['nim'])->first();

        if ($user) {
            // 🧠 Cek apakah nama yang dimasukkan sesuai (tanpa peduli huruf besar/kecil/spasi berlebih)
            $cleanDbName = preg_replace('/\s+/', ' ', strtolower(trim($user->name)));
            $cleanInputName = preg_replace('/\s+/', ' ', strtolower(trim($validated['name'])));

            if ($cleanDbName !== $cleanInputName) {
                return back()->with('error', 'Nama tidak sesuai dengan NIM yang sudah terdaftar. Silakan periksa kembali.');
            }

            // 🔁 Update jurusan & kelas biar selalu sinkron
            $user->update([
                'major_id' => $validated['major_id'],
                'class_id' => $validated['class_id'],
            ]);
        } else {
            // 🆕 Buat user baru jika belum ada
            $user = User::create([
                'name' => trim($validated['name']),
                'nim' => trim($validated['nim']),
                'major_id' => $validated['major_id'],
                'class_id' => $validated['class_id'],
                'role' => 'mahasiswa',
            ]);
        }

        // 💾 Simpan ID user ke session
        session(['mahasiswa_id' => $user->id]);

        // 🚀 Arahkan ke dashboard mahasiswa
        return redirect()->route('mahasiswa.dashboard');
    }

    /**
     * 🚪 Logout mahasiswa
     */
    public function logout(Request $request)
    {
        $request->session()->forget('mahasiswa_id');
        return redirect()->route('guest.home')->with('success', 'Anda telah logout.');
    }
}
