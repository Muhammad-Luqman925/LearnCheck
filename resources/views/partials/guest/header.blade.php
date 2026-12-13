<header x-data="{ open: false }" class="fixed top-0 inset-x-0 z-50 px-4 sm:px-6 pt-3">
    <div class="max-w-6xl mx-auto glass-hud rounded-2xl px-4 sm:px-6 py-3">
        <div class="flex items-center justify-between gap-4">
            {{-- Brand --}}
            <a href="{{ route('guest.home') }}" class="flex items-center gap-2.5 group">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-flame-500 to-flame-700 flex items-center justify-center shadow-md shadow-flame-500/25">
                    <img src="{{ asset('images/logo.svg') }}" alt="LearnCheck" class="w-5 h-5 brightness-0 invert">
                </div>
                <div class="leading-tight">
                    <span class="font-bold text-base tracking-tight lc-text-primary group-hover:text-flame-500 transition">LearnCheck</span>
                    <span class="hidden sm:inline-block ml-1.5 text-[10px] font-semibold uppercase tracking-wider px-1.5 py-0.5 rounded-md bg-flame-500/15 text-flame-500">4-Tier</span>
                </div>
            </a>

            {{-- Desktop Nav --}}
            <nav class="hidden md:flex items-center gap-1.5 text-sm font-medium">
                <a href="{{ route('guest.home') }}"
                   class="px-3.5 py-2 rounded-xl transition {{ Route::is('guest.home') ? 'bg-[var(--nav-active-bg)] text-[var(--nav-active-text)] font-semibold shadow-sm' : 'lc-text-secondary hover:lc-text-primary hover:bg-[var(--surface-elevated)]' }}">
                    Beranda
                </a>
                <a href="{{ route('guest.about') }}"
                   class="px-3.5 py-2 rounded-xl transition {{ Route::is('guest.about') ? 'bg-[var(--nav-active-bg)] text-[var(--nav-active-text)] font-semibold shadow-sm' : 'lc-text-secondary hover:lc-text-primary hover:bg-[var(--surface-elevated)]' }}">
                    Tentang & Panduan
                </a>
                <a href="{{ route('login') }}"
                   class="px-3.5 py-2 rounded-xl transition {{ Route::is('login') || Route::is('register') ? 'bg-[var(--nav-active-bg)] text-[var(--nav-active-text)] font-semibold shadow-sm' : 'lc-text-secondary hover:lc-text-primary hover:bg-[var(--surface-elevated)]' }}">
                    Portal Siswa
                </a>
            </nav>

            {{-- Right Actions --}}
            <div class="hidden md:flex items-center gap-2.5">
                @include('partials.shared.theme-toggle', ['compact' => true])

                <a href="{{ route('dosen.login') }}" class="lc-btn-secondary text-xs !py-2 !px-3.5">
                    <span>Panel Dosen</span>
                </a>
                <a href="{{ route('login') }}" class="lc-btn-primary text-xs !py-2 !px-4">
                    <span>Mulai Kuis</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/>
                    </svg>
                </a>
            </div>

            {{-- Mobile Controls --}}
            <div class="flex md:hidden items-center gap-2">
                @include('partials.shared.theme-toggle', ['compact' => true])
                <button
                    type="button"
                    @click="open = !open"
                    class="p-2 rounded-xl border lc-border bg-[var(--surface-elevated)] lc-text-primary"
                    aria-label="Toggle menu"
                >
                    <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div x-show="open" x-cloak x-transition class="md:hidden mt-3 pt-3 border-t lc-border flex flex-col gap-1.5 text-sm">
            <a href="{{ route('guest.home') }}" class="lc-nav-item {{ Route::is('guest.home') ? 'is-active' : '' }}">Beranda</a>
            <a href="{{ route('guest.about') }}" class="lc-nav-item {{ Route::is('guest.about') ? 'is-active' : '' }}">Tentang & Panduan</a>
            <a href="{{ route('login') }}" class="lc-nav-item {{ Route::is('login') ? 'is-active' : '' }}">Masuk Siswa / Mahasiswa</a>
            <div class="grid grid-cols-2 gap-2 pt-2">
                <a href="{{ route('dosen.login') }}" class="lc-btn-secondary text-xs justify-center">Panel Dosen</a>
                <a href="{{ route('register') }}" class="lc-btn-primary text-xs justify-center">Daftar Akun</a>
            </div>
        </div>
    </div>
</header>
