<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Dibatasi — LearnCheck</title>
    @include('partials.shared.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="lc-canvas min-h-screen flex items-center justify-center px-4 py-12">
    <div class="max-w-lg w-full bento-card p-8 sm:p-10 text-center space-y-6">
        <div class="w-16 h-16 rounded-2xl bg-red-500/15 border border-red-500/25 flex items-center justify-center mx-auto text-red-500">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
        </div>

        <div class="space-y-2">
            <span class="text-xs font-bold uppercase tracking-widest text-red-500">Error 403 · Forbidden</span>
            <h1 class="text-3xl font-extrabold lc-text-primary">Akses Dibatasi</h1>
            <p class="text-sm lc-text-secondary">
                Anda tidak memiliki izin untuk mengakses halaman ini dengan akun yang sedang aktif.
            </p>
        </div>

        <div class="bento-elevated p-5 text-left space-y-2">
            <p class="text-xs font-bold uppercase tracking-wider text-amber-500">Kemungkinan Penyebab</p>
            <ul class="text-xs lc-text-secondary list-disc list-inside space-y-1.5">
                <li>Anda sedang login menggunakan akun <strong>Mahasiswa / Siswa</strong>.</li>
                <li>Panel Dosen hanya dapat diakses oleh akun berstatus <strong>Dosen</strong> atau <strong>Admin</strong>.</li>
            </ul>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <form action="{{ route('guest.logout', [], false) }}" method="POST">
                @csrf
                <button type="submit" class="lc-btn-primary w-full sm:w-auto">
                    <span>Logout & Login Ulang</span>
                </button>
            </form>
            <a href="{{ url('/') }}" class="lc-btn-secondary">
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
</body>
</html>
