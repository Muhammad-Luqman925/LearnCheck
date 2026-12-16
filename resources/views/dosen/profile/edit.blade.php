@extends('layouts.dosen', [
    'title' => 'Profil & Password',
    'header' => 'Pengaturan Profil & Keamanan',
    'breadcrumbs' => [
        ['label' => 'Akun'],
        ['label' => 'Profil & Password'],
    ],
])

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Informasi Profil --}}
    <div class="bento-card p-6 sm:p-7 space-y-5">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-flame-500">Identitas Akun</p>
            <h2 class="text-lg font-extrabold lc-text-primary mt-0.5">Informasi Profil</h2>
            <p class="text-xs lc-text-secondary mt-0.5">Perbarui nama tampilan, email login, dan asal institusi Anda.</p>
        </div>

        <form method="POST" action="{{ route('dosen.profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider lc-text-muted mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="lc-input">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider lc-text-muted mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="lc-input">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider lc-text-muted mb-1.5">Institusi / Universitas</label>
                <input type="text" name="university" value="{{ old('university', $user->university) }}" class="lc-input" placeholder="Contoh: Universitas Mulawarman">
            </div>

            <div class="pt-2">
                <button type="submit" class="lc-btn-primary">Simpan Perubahan Profil</button>
            </div>
        </form>
    </div>

    {{-- Ubah Password --}}
    <div class="bento-card p-6 sm:p-7 space-y-5">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-flame-500">Keamanan</p>
            <h2 class="text-lg font-extrabold lc-text-primary mt-0.5">Ubah Password</h2>
            <p class="text-xs lc-text-secondary mt-0.5">Gunakan minimal 8 karakter untuk menjaga keamanan akun Anda.</p>
        </div>

        <form method="POST" action="{{ route('dosen.profile.password') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider lc-text-muted mb-1.5">Password Saat Ini</label>
                <input type="password" name="current_password" required class="lc-input">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider lc-text-muted mb-1.5">Password Baru</label>
                <input type="password" name="password" required minlength="8" class="lc-input">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider lc-text-muted mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required minlength="8" class="lc-input">
            </div>

            <div class="pt-2">
                <button type="submit" class="lc-btn-secondary">Perbarui Password</button>
            </div>
        </form>
    </div>
</div>
@endsection
