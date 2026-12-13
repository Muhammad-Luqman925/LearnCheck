<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Dosen — LearnCheck</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#E9F3F4] via-white to-slate-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-slate-200 p-8">
        <div class="text-center mb-6">
            <img src="{{ asset('images/logo.svg') }}" alt="LearnCheck" class="h-12 w-12 mx-auto mb-3">
            <h1 class="text-2xl font-bold text-slate-900">Panel Dosen LearnCheck</h1>
            <p class="text-sm text-slate-500 mt-1">Masuk dengan akun dosen atau admin Anda</p>
        </div>

        @if (session('error'))
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('dosen.login.submit', [], false) }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#2A8E9E] focus:ring-2 focus:ring-[#2A8E9E]/20 outline-none">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#2A8E9E] focus:ring-2 focus:ring-[#2A8E9E]/20 outline-none">
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#2A8E9E]">
                <span>Ingat saya</span>
            </label>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white font-semibold text-sm shadow-sm transition">
                Masuk ke Panel Dosen
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-slate-500">
            <a href="{{ route('guest.home') }}" class="text-[#2A8E9E] hover:underline">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
