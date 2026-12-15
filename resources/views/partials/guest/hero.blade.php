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

            {{-- Right Finovo Bento + Interactive 3D Optical Prism Showcase --}}
            <div class="lg:col-span-5">
                <div class="glass-panel p-5 sm:p-6 space-y-4 relative">
                    {{-- Signature Dark Contrast Metric Card + 3D Orbital Prism Core --}}
                    <div data-tilt-card class="bento-contrast p-5 space-y-3 overflow-hidden">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-stone-300">Skor Diagnostik 4-Tier</span>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-400/25">
                                Paham Benar (Master)
                            </span>
                        </div>

                        <div class="grid grid-cols-12 items-center gap-2">
                            <div class="col-span-7 space-y-1">
                                <p class="text-4xl font-extrabold tracking-tight text-white">92.4<span class="text-xl text-stone-400">%</span></p>
                                <p class="text-xs text-stone-400">Rata-rata 2.77 / 3.00 · 1st Standing 👑</p>
                                <p class="text-[10px] text-flame-400/90 font-semibold uppercase tracking-wider pt-1">
                                    ✦ Drag / Hover 3D Prism
                                </p>
                            </div>
                            <div class="col-span-5 h-32 sm:h-36 relative cursor-grab active:cursor-grabbing">
                                <div data-three-prism class="w-full h-full"></div>
                            </div>
                        </div>
                    </div>

                    {{-- 2 Mini Bento Cards with 3D Tilt --}}
                    <div class="grid grid-cols-2 gap-3.5">
                        <div data-tilt-card class="bento-spotlight p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-900/75">Ruang Ujian</p>
                            <p class="text-lg font-extrabold text-stone-950 mt-1">Modern Glass</p>
                            <p class="text-xs text-stone-900/80 mt-0.5">Fokus penuh + Exam Guard</p>
                        </div>
                        <div data-tilt-card class="bento-card p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-wider lc-text-muted">Overall Standing</p>
                            <p class="text-lg font-extrabold lc-text-primary mt-1">Podium Top 3</p>
                            <p class="text-xs lc-text-secondary mt-0.5">Terpisah untuk tiap kuis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
