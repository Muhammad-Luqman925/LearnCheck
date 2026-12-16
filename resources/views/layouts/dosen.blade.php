@php
    $dosenUser = auth()->user();
    $dosenInitials = \App\Services\QuizStandingService::buildInitials($dosenUser?->name ?? 'DS');
    $liveSessionsCount = \App\Models\QuizSession::whereNull('finished_at')->count();
    $pageTitle = $header ?? ($title ?? 'Dashboard');
    $breadcrumbs = $breadcrumbs ?? [['label' => $pageTitle]];
@endphp
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Panel Dosen' }} — LearnCheck</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" media="print" onload="this.media='all'" />
    @include('partials.shared.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head_scripts')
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
                <a href="{{ $dosenUser?->isAdmin() ? route('dosen.traffic.index') : route('dosen.dashboard') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-flame-500 to-flame-700 flex items-center justify-center shadow-md shadow-flame-500/25">
                        <img src="{{ asset('images/logo.svg') }}" alt="LearnCheck" class="h-5 w-5 brightness-0 invert">
                    </div>
                    <div>
                        <div class="font-extrabold text-base lc-text-primary leading-none">LearnCheck</div>
                        <div class="text-[11px] font-semibold text-flame-500 mt-0.5">
                            {{ $dosenUser?->isAdmin() ? 'Panel Administrator' : 'Panel Dosen' }}
                        </div>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden lc-text-secondary hover:lc-text-primary p-1" aria-label="Tutup menu">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav class="space-y-5 text-sm">
                @if ($dosenUser?->isAdmin())
                    @include('partials.dosen.admin-nav')
                @else
                {{-- Overview --}}
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider lc-text-muted mb-1.5">Overview</p>
                    <a href="{{ route('dosen.dashboard') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.dashboard') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h4v8H3v-8zm7-6h4v14h-4V7zm7-4h4v18h-4V3z"/>
                            </svg>
                        </span>
                        <span>Dashboard Analitik</span>
                    </a>
                    <a href="{{ route('dosen.standings.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.standings.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-9a5 5 0 0010 0V5H7v7zm10-5h2a2 2 0 012 2v1a3 3 0 01-3 3h-1M7 7H5a2 2 0 00-2 2v1a3 3 0 003 3h1"/>
                            </svg>
                        </span>
                        <span class="flex-1">Overall Standing</span>
                        <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-md bg-flame-500/15 text-flame-500">Per-Kuis</span>
                    </a>
                </div>

                {{-- Bank Soal 4-Tier --}}
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider lc-text-muted mb-1.5">Bank Soal 4-Tier</p>
                    <a href="{{ route('dosen.topics.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.topics.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </span>
                        <span>Daftar Topik</span>
                    </a>
                    <a href="{{ route('dosen.questions.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.questions.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <span>Kumpulan Soal</span>
                    </a>
                </div>

                {{-- Kuis & Evaluasi --}}
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider lc-text-muted mb-1.5">Kuis &amp; Evaluasi</p>
                    <a href="{{ route('dosen.quizzes.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.quizzes.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </span>
                        <span>Daftar Kuis</span>
                    </a>
                    <a href="{{ route('dosen.quiz-sessions.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.quiz-sessions.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </span>
                        <span class="flex-1">Hasil Sesi Mahasiswa</span>
                        @if ($liveSessionsCount > 0)
                            <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-emerald-500/15 text-emerald-500">{{ $liveSessionsCount }} Live</span>
                        @endif
                    </a>
                    <a href="{{ route('dosen.item-analysis.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.item-analysis.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                            </svg>
                        </span>
                        <span>Analisis Butir Soal</span>
                    </a>
                </div>

                {{-- Master Data --}}
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider lc-text-muted mb-1.5">Master Data</p>
                    <a href="{{ route('dosen.mahasiswa.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.mahasiswa.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </span>
                        <span>Mahasiswa / Siswa</span>
                    </a>
                    <a href="{{ route('dosen.majors.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.majors.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </span>
                        <span>Jurusan</span>
                    </a>
                    <a href="{{ route('dosen.classes.index') }}"
                       class="lc-nav-item {{ request()->routeIs('dosen.classes.*') ? 'is-active' : '' }}">
                        <span class="lc-nav-icon">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </span>
                        <span>Kelas</span>
                    </a>
                </div>

                {{-- Administrasi (Admin Only) --}}
                @if ($dosenUser?->isAdmin())
                    <div class="space-y-1">
                        <p class="px-3 text-[11px] font-semibold uppercase tracking-wider lc-text-muted mb-1.5">Administrasi</p>
                        <a href="{{ route('dosen.users.index') }}"
                           class="lc-nav-item {{ request()->routeIs('dosen.users.*') ? 'is-active' : '' }}">
                            <span class="lc-nav-icon">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </span>
                            <span>Kelola Dosen &amp; Admin</span>
                        </a>
                        <a href="{{ route('dosen.system.index') }}"
                           class="lc-nav-item {{ request()->routeIs('dosen.system.*') ? 'is-active' : '' }}">
                            <span class="lc-nav-icon">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </span>
                            <span>Pengaturan Sistem</span>
                        </a>
                    </div>
                @endif
                @endif
            </nav>
        </div>

        {{-- Bottom Profile & Finovo Dual-Mode Switcher --}}
        <div class="p-4 border-t lc-border space-y-3">
            <div class="bento-elevated p-3 space-y-2.5">
                <a href="{{ route('dosen.profile.edit') }}" class="flex items-center gap-2.5 group">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-flame-500 to-amber-500 text-white font-bold text-xs flex items-center justify-center shrink-0">
                        {{ $dosenInitials }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold lc-text-primary truncate group-hover:text-flame-500 transition">{{ $dosenUser?->name }}</p>
                        <p class="text-[11px] lc-text-muted truncate">{{ ucfirst($dosenUser?->role ?? 'dosen') }} &middot; Profil</p>
                    </div>
                </a>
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
        <header class="min-h-16 py-2 glass-hud border-x-0 border-t-0 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl border lc-border bg-[var(--surface-elevated)] lc-text-primary" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="min-w-0">
                    <nav class="flex items-center gap-1.5 text-[11px] lc-text-muted truncate">
                        <a href="{{ $dosenUser?->isAdmin() ? route('dosen.traffic.index') : route('dosen.dashboard') }}" class="hover:text-flame-500 transition">Panel</a>
                        @foreach ($breadcrumbs as $crumb)
                            <span>/</span>
                            @if (! empty($crumb['url']))
                                <a href="{{ $crumb['url'] }}" class="hover:text-flame-500 transition truncate">{{ $crumb['label'] }}</a>
                            @else
                                <span class="lc-text-secondary font-medium truncate">{{ $crumb['label'] }}</span>
                            @endif
                        @endforeach
                    </nav>
                    <h1 class="text-base sm:text-lg font-extrabold lc-text-primary truncate leading-tight">{{ $pageTitle }}</h1>
                </div>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <span class="text-xs font-medium lc-text-muted hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border lc-border bg-[var(--surface-card)]">
                    <svg class="w-3.5 h-3.5 text-flame-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>{{ now()->translatedFormat('d M Y') }}</span>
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
