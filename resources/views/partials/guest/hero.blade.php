<section class="relative overflow-hidden py-12 sm:py-20">
    {{-- Three.js Ambient 3D Particle Wave Background (Non-Blocking, Preserves All Text Highlights) --}}
    <div data-three-hero-bg class="absolute inset-0 z-0 pointer-events-none opacity-90"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-6">
        <div class="grid lg:grid-cols-12 gap-10 items-center">
            {{-- Left Copy (Highlighted Typography Preserved) --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border lc-border bg-[var(--surface-card)]/90 backdrop-blur-md text-xs font-semibold lc-text-secondary shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-flame-500 animate-pulse"></span>
                    <span>Adaptive 4-Tier Physics Diagnostic & Per-Quiz Standings</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-[3.35rem] font-extrabold tracking-tight lc-text-primary leading-[1.12]">
                    Ukur Pemahaman <span class="text-transparent bg-clip-text bg-gradient-to-r from-flame-500 to-amber-400">Konsep Fisika</span> Secara Adaptif & Presisi.
                </h1>

                <p class="text-base sm:text-lg lc-text-secondary max-w-xl leading-relaxed">
                    LearnCheck memadukan mesin kuis adaptif berbasis tingkat kesulitan dengan evaluasi diagnostik <strong>4-Tier</strong> serta klasemen <strong>Overall Standing</strong> terpisah di setiap kuis.
                </p>

                <div class="flex flex-wrap items-center gap-3.5 pt-2">
                    <a href="{{ route('login') }}" class="lc-btn-primary !px-6 !py-3 !text-sm">
                        <span>Mulai Kuis Sekarang</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/>
                        </svg>
                    </a>
                    <a href="{{ route('guest.about') }}" class="lc-btn-secondary !px-5 !py-3 !text-sm">
                        <span>Pelajari Metode 4-Tier</span>
                    </a>
                </div>

                {{-- Mini Highlights with 3D Tilt --}}
                <div class="grid grid-cols-3 gap-3 pt-4 max-w-lg">
                    <div data-tilt-card class="bento-card p-3.5">
                        <p class="text-xl font-extrabold text-flame-500">4-Tier</p>
                        <p class="text-xs lc-text-secondary mt-0.5">Konsep + Alasan + Keyakinan</p>
                    </div>
                    <div data-tilt-card class="bento-card p-3.5">
                        <p class="text-xl font-extrabold lc-text-primary">Adaptif</p>
                        <p class="text-xs lc-text-secondary mt-0.5">Level Mudah · Sedang · Sulit</p>
                    </div>
                    <div data-tilt-card class="bento-card p-3.5">
                        <p class="text-xl font-extrabold text-emerald-500">Per-Kuis</p>
                        <p class="text-xs lc-text-secondary mt-0.5">Overall Standing Adil</p>
                    </div>
                </div>
            </div>

            {{-- Right Full 3D Glass Stage + Floating Glass Pills (Opsi 1) --}}
            <div class="lg:col-span-5">
                <div data-tilt-card class="glass-panel p-3 sm:p-4 relative overflow-hidden">
                    <div class="relative h-[360px] sm:h-[420px] w-full rounded-2xl bg-[#14100E] border border-white/10 overflow-hidden cursor-grab active:cursor-grabbing"
                         style="background-image: radial-gradient(380px circle at 50% 45%, rgba(255, 107, 26, 0.24), transparent 70%), radial-gradient(260px circle at 85% 85%, rgba(245, 158, 11, 0.12), transparent 65%);">

                        {{-- Full-Stage Interactive 3D Optical Prism --}}
                        <div data-three-prism class="w-full h-full"></div>

                        {{-- Floating Glass Pill: Top Left --}}
                        <div class="pointer-events-none absolute top-3.5 left-3.5 px-3 py-1.5 rounded-xl bg-black/45 backdrop-blur-md border border-white/15 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-flame-500 animate-pulse"></span>
                            <span class="text-[11px] font-bold text-white tracking-wide">4-Tier Optical Core</span>
                        </div>

                        {{-- Floating Glass Pill: Top Right --}}
                        <div class="pointer-events-none absolute top-3.5 right-3.5 px-2.5 py-1 rounded-full bg-emerald-500/20 backdrop-blur-md border border-emerald-400/30 text-[11px] font-semibold text-emerald-300">
                            Adaptive Engine
                        </div>

                        {{-- Floating Glass Pills: Bottom Row --}}
                        <div class="pointer-events-none absolute inset-x-3.5 bottom-3.5 flex items-center justify-between gap-2">
                            <div class="px-3 py-2 rounded-xl bg-black/50 backdrop-blur-md border border-white/12">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-flame-400">Ruang Ujian</p>
                                <p class="text-xs font-bold text-white">Modern Glass</p>
                            </div>
                            <div class="px-3 py-2 rounded-xl bg-black/50 backdrop-blur-md border border-white/12 text-right">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-400">Leaderboard</p>
                                <p class="text-xs font-bold text-white">Overall Standing</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
