<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Major;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    /**
     * Tampilkan form registrasi untuk mahasiswa
     */
    public function showRegistrationForm()
    {
        $majors = Major::orderBy('name')->get();
        $classes = ClassModel::orderBy('name')->get();

        return view('pages.guest.register', compact('majors', 'classes'));
    }

    /**
     * Proses registrasi mahasiswa
     */
    public function register(Request $request)
    {
        Log::info('Register Attempt Data:', $request->except('password', 'password_confirmation'));

        // 1. Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nim' => ['required','string','max:50','unique:users,nim'],
            'email' => ['required','email','max:255','unique:users,email'],
            'password' => 'required|string|min:8|confirmed',
            'education_context' => ['required', Rule::in(['mahasiswa','sma'])],

            'university' => 'nullable|string|max:255',

            // hanya WAJIB untuk mahasiswa
            'major_id' => [
                'nullable',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->education_context !== 'mahasiswa') return;
                    if ($value === 'other') return;
                    if ($value !== null && !Major::where('id', $value)->exists()) {
                        $fail('Program studi tidak valid.');
                    }
                },
            ],

            'major_name' => 'nullable|string|max:255',
            'class_id' => 'nullable',
            'class_name' => 'nullable|string|max:255',
        ]);


        // 2. Handle Major baru (jika dipilih 'other')
            if ($request->input('major_id') === 'other') {
                $existingMajor = Major::where('name', 'LIKE', $request->input('major_name'))->first();

                if ($existingMajor) {
                    $validated['major_id'] = $existingMajor->id;
                } else {
                    $newMajor = Major::create([
                        'name' => trim($request->input('major_name')),
                    ]);
                    $validated['major_id'] = $newMajor->id;
                }
            }



        // 3. Handle Class baru (jika dipilih 'other' atau class_name diisi)
        if (
                $request->input('class_id') === 'other'
                || ($request->filled('class_name') && empty($request->input('class_id')))
            ) {
                $existingClass = ClassModel::where('name', 'LIKE', $request->input('class_name'))
                    ->when(isset($validated['major_id']), function ($q) use ($validated) {
                        return $q->where('major_id', $validated['major_id']);
                    })
                    ->first();

                if ($existingClass) {
                    $validated['class_id'] = $existingClass->id;
                } else {
                    $newClass = ClassModel::create([
                        'name' => trim($request->input('class_name')),
                        'major_id' => $validated['major_id'] ?? null,
                    ]);
                    $validated['class_id'] = $newClass->id;
                }
            }



        // 4. Buat user (tanpa submissions)
        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => trim($validated['name']),
                'nim' => trim($validated['nim']),
                'email' => trim($validated['email']),
                'password' => Hash::make($validated['password']), // pastikan model $casts atau Hash::make konsisten
                'university' => $validated['university'] ?? null,
                'major_id' => $validated['major_id'] ?? null,
                'class_id' => $validated['class_id'] ?? null,
                'role' => 'mahasiswa',
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Register Error: '.$e->getMessage(), ['exception' => $e]);
            if (config('app.debug')) {
                return back()->withInput()->withErrors(['error' => $e->getMessage()]);
            }
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan saat membuat akun. Silakan coba lagi.']);
        }

        // 5. Login otomatis (opsional)
        Auth::login($user);

        // 6. Simpan session custom & buat token Sanctum bila perlu
        session(['mahasiswa_id' => $user->id]);

        try {
            $token = $user->createToken('learncheck_token')->plainTextToken;
            Cookie::queue('api_token', $token, 60 * 24 * 30);
        } catch (\Throwable $e) {
            Log::warning('Sanctum token not created: '.$e->getMessage());
        }

        Log::info('Register Success:', ['user_id' => $user->id]);

        // 7. Redirect ke dashboard
        return redirect()->route('mahasiswa.dashboard')
            ->with('success', 'Registrasi berhasil. Selamat datang!');
    }
}
