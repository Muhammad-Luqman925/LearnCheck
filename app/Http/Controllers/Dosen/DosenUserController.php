<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DosenUserController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $role = $request->query('role', '');

        $users = User::query()
            ->whereIn('role', ['admin', 'dosen'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('university', 'like', "%{$search}%");
                });
            })
            ->when(in_array($role, ['admin', 'dosen'], true), fn ($q) => $q->where('role', $role))
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('dosen.users.index', compact('users', 'search', 'role'));
    }

    public function create()
    {
        return view('dosen.users.form', [
            'staff' => new User(['role' => 'dosen']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'university' => ['nullable', 'string', 'max:255'],
            'role' => ['required', Rule::in(['admin', 'dosen'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'university' => $validated['university'] ?? null,
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('dosen.users.index')
            ->with('success', 'Akun ' . ucfirst($validated['role']) . ' berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        abort_unless($user->canAccessDosenPanel(), 404);

        return view('dosen.users.form', [
            'staff' => $user,
        ]);
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->canAccessDosenPanel(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'university' => ['nullable', 'string', 'max:255'],
            'role' => ['required', Rule::in(['admin', 'dosen'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ((int) auth()->id() === (int) $user->id && $validated['role'] !== 'admin') {
            return back()->withInput()->with('error', 'Anda tidak dapat menurunkan role akun Anda sendiri.');
        }

        $payload = [
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'university' => $validated['university'] ?? null,
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return redirect()->route('dosen.users.index')
            ->with('success', 'Akun ' . ucfirst($validated['role']) . ' berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_unless($user->canAccessDosenPanel(), 404);

        if ((int) auth()->id() === (int) $user->id) {
            return redirect()->route('dosen.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('dosen.users.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
