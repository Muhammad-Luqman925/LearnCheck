<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Panel Dosen — LearnCheck</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />
    @include('partials.shared.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="lc-canvas min-h-screen flex flex-col justify-center items-center p-4">
    <div class="fixed top-4 right-4">
        @include('partials.shared.theme-toggle', ['compact' => true])
    </div>

    <div class="w-full max-w-md bento-card p-8 sm:p-10 space-y-6">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-flame-500 to-flame-700 flex items-center justify-center mx-auto shadow-lg shadow-flame-500/30">
                <img src="{{ asset('images/logo.svg') }}" alt="LearnCheck" class="h-6 w-6 brightness-0 invert">
            </div>
            <span class="inline-block text-[11px] font-bold uppercase tracking-widest text-flame-500">Portal Pengajar</span>
            <h1 class="text-2xl font-extrabold lc-text-primary">Panel Dosen & Admin</h1>
            <p class="text-xs sm:text-sm lc-text-secondary">Masuk untuk mengelola bank soal 4-tier, analitik, dan Overall Standing.</p>
        </div>

        @if (session('error'))
            <div class="rounded-xl bg-red-500/10 border border-red-500/30 px-4 py-3 text-sm text-red-500">
                {{ session('error') }}
            </div>
        @endif
        @if (session('success'))
            <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/30 px-4 py-3 text-sm text-emerald-500">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('dosen.login.submit', [], false) }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Email Dosen / Admin</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@kampus.ac.id"
                       class="lc-input">
                @error('email')
                    <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Password</label>
                <input id="password" name="password" type="password" required
                       placeholder="••••••••"
                       class="lc-input">
                @error('password')
                    <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <label class="inline-flex items-center gap-2 text-xs lc-text-secondary cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-stone-400 text-flame-500 focus:ring-flame-500">
                <span>Ingat sesi saya di perangkat ini</span>
            </label>

            <button type="submit" class="lc-btn-primary w-full !py-2.5">
                <span>Masuk ke Panel Dosen →</span>
            </button>
        </form>

        <div class="pt-4 border-t lc-border flex items-center justify-between text-xs lc-text-secondary">
            <a href="{{ route('guest.home') }}" class="hover:text-flame-500 transition">← Beranda</a>
            <a href="{{ route('login') }}" class="text-flame-500 font-semibold hover:underline">Login Mahasiswa</a>
        </div>
    </div>
</body>
</html>
