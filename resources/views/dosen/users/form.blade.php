@extends('layouts.dosen', [
    'title' => $staff->exists ? 'Ubah Akun Staff' : 'Tambah Akun Staff',
    'header' => $staff->exists ? 'Ubah Akun Dosen / Admin' : 'Tambah Akun Dosen / Admin',
    'breadcrumbs' => [
        ['label' => 'Administrasi'],
        ['label' => 'Kelola Dosen & Admin', 'url' => route('dosen.users.index')],
        ['label' => $staff->exists ? 'Ubah' : 'Tambah'],
    ],
])

@section('content')
<div class="max-w-2xl bento-card p-6 sm:p-8">
    <form method="POST" action="{{ $staff->exists ? route('dosen.users.update', $staff) : route('dosen.users.store') }}" class="space-y-5">
        @csrf
        @if ($staff->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider lc-text-muted mb-1.5">Nama Lengkap & Gelar</label>
            <input type="text" name="name" value="{{ old('name', $staff->name) }}" required class="lc-input" placeholder="Contoh: Dr. Budi Santoso, M.Si.">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider lc-text-muted mb-1.5">Email Login</label>
                <input type="email" name="email" value="{{ old('email', $staff->email) }}" required class="lc-input" placeholder="dosen@kampus.ac.id">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider lc-text-muted mb-1.5">Role Akses</label>
                <select name="role" required class="lc-input">
                    <option value="dosen" @selected(old('role', $staff->role) === 'dosen')>Dosen (Pengajar)</option>
                    <option value="admin" @selected(old('role', $staff->role) === 'admin')>Administrator</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider lc-text-muted mb-1.5">Institusi / Universitas</label>
            <input type="text" name="university" value="{{ old('university', $staff->university) }}" class="lc-input" placeholder="Opsional">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t lc-border">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider lc-text-muted mb-1.5">
                    Password {{ $staff->exists ? '(Kosongkan jika tidak diubah)' : '' }}
                </label>
                <input type="password" name="password" {{ $staff->exists ? '' : 'required' }} class="lc-input" minlength="8">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider lc-text-muted mb-1.5">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" {{ $staff->exists ? '' : 'required' }} class="lc-input" minlength="8">
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="lc-btn-primary">Simpan Akun</button>
            <a href="{{ route('dosen.users.index') }}" class="lc-btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
