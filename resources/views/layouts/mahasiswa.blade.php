@php
    $isQuizFullscreen = request()->routeIs('mahasiswa.kuis.soal');
    $navUser = auth()->user() ?? \App\Models\User::find(session('mahasiswa_id'));
    $navInitials = \App\Services\QuizStandingService::buildInitials($navUser?->name);
@endphp
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $title ?? 'Portal Peserta — LearnCheck')</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" media="print" onload="this.media='all'" />

    @if ($isQuizFullscreen && isset($session))
        <meta name="quiz-session-id" content="{{ $session->id }}">
    @endif

    @include('partials.shared.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if ($isQuizFullscreen)
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            window.quizSessionId = "{{ $session->id ?? '' }}";
            window.quizQuestionId = "{{ $question->id ?? '' }}";
            window.quizFinishUrl = "{{ route('mahasiswa.kuis.selesai', $session->id ?? 0) }}";
        </script>
        @vite([
            'resources/js/mahasiswa-quiz-protection.js',
            'resources/js/quiz-forceclose.js'
        ])
    @endif
</head>

@if ($isQuizFullscreen)
    {{-- =========================================================
         🔒 FULLSCREEN MODERN GLASS SHELL (Aktif Otomatis Saat Ujian)
    ========================================================== --}}
    <body class="lc-quiz-mesh min-h-screen antialiased selection:bg-flame-500 selection:text-white">
        <main class="min-h-screen">
            @yield('content')
        </main>
    </body>
@else
    {{-- =========================================================
         🧭 FINOVO BENTO SIDEBAR SHELL (Portal Siswa / Mahasiswa)
    ========================================================== --}}
    <body x-data="{ mobileOpen: false }" class="lc-canvas min-h-screen antialiased selection:bg-flame-500 selection:text-white">
        <div class="min-h-screen flex">
            {{-- Mobile Backdrop --}}
            <div
                x-show="mobileOpen"
                x-cloak
                @click="mobileOpen = false"
                x-transition.opacity
                class="fixed inset-0 bg-black/60 backdrop-blur-xs z-40 lg:hidden"
            ></div>

            {{-- Left Bento Sidebar --}}
            <aside
                :class="mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                class="fixed inset-y-0 left-0 z-50 w-64 lc-sidebar border-r flex flex-col justify-between transition-transform duration-200 ease-out"
            >
                {{-- Top Brand & Menu --}}
                <div class="p-4 space-y-6 overflow-y-auto">
                    <div class="flex items-center justify-between px-2 pt-1">
                        <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-flame-500 to-flame-700 flex items-center justify-center shadow-md shadow-flame-500/25">
                                <img src="{{ asset('images/logo.svg') }}" alt="LearnCheck" class="w-5 h-5 brightness-0 invert">
                            </div>
                            <div>
                                <span class="font-extrabold text-base tracking-tight lc-text-primary block leading-none">LearnCheck</span>
                                <span class="text-[11px] font-medium lc-text-muted">Portal Peserta</span>
                            </div>
                        </a>
                        <button type="button" @click="mobileOpen = false" class="lg:hidden p-1.5 rounded-lg lc-text-secondary hover:lc-text-primary">
                            ✕
                        </button>
                    </div>

                    <div class="space-y-1">
                        <p class="px-3 text-[11px] font-semibold uppercase tracking-wider lc-text-muted mb-2">Menu Utama</p>

                        <a href="{{ route('mahasiswa.dashboard') }}"
                           class="lc-nav-item {{ request()->routeIs('mahasiswa.dashboard') ? 'is-active' : '' }}">
                            <svg class="w-4 h-4 lc-nav-icon shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/>
                                <rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>
                            </svg>
                            <span>Overview</span>
                        </a>

                        <a href="{{ route('mahasiswa.kuis') }}"
                           class="lc-nav-item {{ request()->routeIs('mahasiswa.kuis') || request()->routeIs('mahasiswa.kuis.selesai') ? 'is-active' : '' }}">
                            <svg class="w-4 h-4 lc-nav-icon shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                            <span>Katalog Kuis</span>
                        </a>

                        <a href="{{ route('mahasiswa.standings') }}"
                           class="lc-nav-item {{ request()->routeIs('mahasiswa.standings') ? 'is-active' : '' }}">
                            <svg class="w-4 h-4 lc-nav-icon shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-17h10v3a5 5 0 01-10 0V4zM4 5h3v3a3 3 0 01-3-3zm16 0h-3v3a3 3 0 003-3z"/>
                            </svg>
                            <span class="flex-1">Overall Standing</span>
                            <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-md bg-flame-500/15 text-flame-500">Per-Kuis</span>
                        </a>

                        <a href="{{ route('mahasiswa.hasil-kuis') }}"
                           class="lc-nav-item {{ request()->routeIs('mahasiswa.hasil-kuis*') ? 'is-active' : '' }}">
                            <svg class="w-4 h-4 lc-nav-icon shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                            </svg>
                            <span>Riwayat & Analisis</span>
                        </a>

                        <a href="{{ route('mahasiswa.panduan') }}"
                           class="lc-nav-item {{ request()->routeIs('mahasiswa.panduan') ? 'is-active' : '' }}">
                            <svg class="w-4 h-4 lc-nav-icon shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span>Panduan 4-Tier</span>
                        </a>
                    </div>
                </div>

                {{-- Bottom User Card & Dual-Mode Switcher --}}
                <div class="p-4 space-y-3 border-t lc-border">
                    @if ($navUser)
                        <div class="bento-elevated p-3 space-y-2.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-flame-500 to-amber-500 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $navInitials }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold lc-text-primary truncate">{{ $navUser->name }}</p>
                                    <p class="text-[11px] lc-text-muted truncate">{{ $navUser->nim }}</p>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('guest.logout', [], false) }}">
                                @csrf
                                <button type="submit" class="w-full py-1.5 px-3 rounded-lg text-xs font-semibold text-red-500 bg-red-500/10 hover:bg-red-500/20 border border-red-500/20 transition cursor-pointer">
                                    Keluar Sesi
                                </button>
                            </form>
                        </div>
                    @endif

                    @include('partials.shared.theme-toggle')
                </div>
            </aside>

            {{-- Right Workspace --}}
            <div class="flex-1 lg:pl-64 flex flex-col min-h-screen min-w-0">
                {{-- Mobile Top Bar --}}
                <header class="lg:hidden sticky top-0 z-30 glass-hud px-4 py-3 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <button type="button" @click="mobileOpen = true" class="p-2 rounded-xl border lc-border bg-[var(--surface-elevated)] lc-text-primary">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <span class="font-bold text-sm lc-text-primary">LearnCheck</span>
                    </div>
                    @include('partials.shared.theme-toggle', ['compact' => true])
                </header>

                {{-- Flash Notifications --}}
                <div class="max-w-7xl w-full mx-auto px-4 sm:px-8 pt-6 empty:hidden">
                    @if (session('success'))
                        <div class="mb-2 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-500 font-medium">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="mb-2 rounded-2xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-500 font-medium">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if (session('warning'))
                        <div class="mb-2 rounded-2xl border border-amber-500/30 bg-amber-500/10 px-4 py-3 text-sm text-amber-500 font-medium">
                            {{ session('warning') }}
                        </div>
                    @endif
                    @if (session('info'))
                        <div class="mb-2 rounded-2xl border border-flame-500/30 bg-flame-500/10 px-4 py-3 text-sm text-flame-500 font-medium">
                            {{ session('info') }}
                        </div>
                    @endif
                </div>

                {{-- Main Page Content --}}
                <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-8 py-6">
                    @yield('content')
                </main>
            </div>
        </div>
        @stack('scripts')
    </body>
@endif
</html>
