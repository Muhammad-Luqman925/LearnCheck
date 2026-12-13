@php
    $dosenUser = auth()->user();
    $dosenInitials = \App\Services\QuizStandingService::buildInitials($dosenUser?->name ?? 'DS');
@endphp
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Panel Dosen' }} — LearnCheck</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />
    @include('partials.shared.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
</head>
<body class="lc-canvas antialiased selection:bg-flame-500 selection:text-white" x-data="{ sidebarOpen: false }">

<div class="min-h-screen flex">
    {{-- Mobile Backdrop --}}
    <div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-black/60 backdrop-blur-xs lg:hidden"></div>

    {{-- Left Finovo Bento Sidebar --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:sticky top-0 left-0 z-50 h-screen w-64 lc-sidebar border-r flex flex-col justify-between transition-transform duration-200">
        {{-- Brand & Navigation --}}
        <div class="flex-1 overflow-y-auto p-4 space-y-6">
            <div class="flex items-center justify-between px-1.5 pt-1">
                <a href="{{ route('dosen.dashboard') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-flame-500 to-flame-700 flex items-center justify-center shadow-md shadow-flame-500/25">
                        <img src="{{ asset('images/logo.svg') }}" alt="LearnCheck" class="h-5 w-5 brightness-0 invert">
                    </div>
                    <div>
                        <div class="font-extrabold text-base lc-text-primary leading-none">LearnCheck</div>
                        <div class="text-[11px] font-semibold text-flame-500 mt-0.5">Panel Dosen & Admin</div>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden lc-text-secondary hover:lc-text-primary p-1">✕</button>
            </div>

            <nav class="space-y-5 text-sm">
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider lc-text-muted mb-1.5">Overview</p>
                    <a href="{{ route('dosen.dashboard') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.dashboard') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">📊</span><span>Dashboard Analitik</span>
                    </a>
                    <a href="{{ route('dosen.standings.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.standings.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">🏆</span>
                        <span class="flex-1">Overall Standing</span>
                        <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-md bg-flame-500/15 text-flame-500">Per-Kuis</span>
                    </a>
                </div>

                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider lc-text-muted mb-1.5">Bank Soal 4-Tier</p>
                    <a href="{{ route('dosen.topics.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.topics.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">📚</span><span>Daftar Topik</span>
                    </a>
                    <a href="{{ route('dosen.questions.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.questions.index', 'dosen.questions.create', 'dosen.questions.edit') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">❓</span><span>Kumpulan Soal</span>
                    </a>
                    <a href="{{ route('dosen.questions.import') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.questions.import*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">📥</span><span>Import Soal Excel</span>
                    </a>
                    <a href="{{ route('dosen.quizzes.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.quizzes.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">📝</span><span>Daftar Kuis</span>
                    </a>
                </div>

                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider lc-text-muted mb-1.5">Hasil & Evaluasi</p>
                    <a href="{{ route('dosen.quiz-sessions.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.quiz-sessions.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">📋</span><span>Hasil Sesi Mahasiswa</span>
                    </a>
                </div>

                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider lc-text-muted mb-1.5">Master Data</p>
                    <a href="{{ route('dosen.mahasiswa.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.mahasiswa.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">🎓</span><span>Mahasiswa / Siswa</span>
                    </a>
                    <a href="{{ route('dosen.majors.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.majors.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">🏫</span><span>Jurusan</span>
                    </a>
                    <a href="{{ route('dosen.classes.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.classes.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">🏷️</span><span>Kelas</span>
                    </a>
                </div>
            </nav>
        </div>

        {{-- Bottom Profile & Finovo Dual-Mode Switcher --}}
        <div class="p-4 border-t lc-border space-y-3">
            <div class="bento-elevated p-3 space-y-2.5">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-flame-500 to-amber-500 text-white font-bold text-xs flex items-center justify-center shrink-0">
                        {{ $dosenInitials }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold lc-text-primary truncate">{{ $dosenUser?->name }}</p>
                        <p class="text-[11px] lc-text-muted truncate">{{ ucfirst($dosenUser?->role ?? 'dosen') }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('dosen.logout', [], false) }}">
                    @csrf
                    <button type="submit"
                            class="w-full py-1.5 px-3 rounded-lg text-xs font-semibold text-red-500 bg-red-500/10 hover:bg-red-500/20 border border-red-500/20 transition cursor-pointer">
                        Keluar Panel
                    </button>
                </form>
            </div>

            @include('partials.shared.theme-toggle')
        </div>
    </aside>

    {{-- Main Content Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 glass-hud border-x-0 border-t-0 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl border lc-border bg-[var(--surface-elevated)] lc-text-primary">☰</button>
                <h1 class="text-lg font-extrabold lc-text-primary">{{ $header ?? ($title ?? 'Dashboard') }}</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs font-medium lc-text-muted hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border lc-border bg-[var(--surface-card)]">
                    📅 {{ now()->translatedFormat('d M Y') }}
                </span>
                @include('partials.shared.theme-toggle', ['compact' => true])
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
            @if (session('success'))
                <div class="rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-500 px-4 py-3 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="rounded-2xl bg-red-500/10 border border-red-500/30 text-red-500 px-4 py-3 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="rounded-2xl bg-red-500/10 border border-red-500/30 text-red-500 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
