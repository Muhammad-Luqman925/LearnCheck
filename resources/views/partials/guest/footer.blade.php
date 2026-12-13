<footer class="border-t lc-border bg-[var(--bg-sidebar)] mt-16">
    <div class="max-w-6xl mx-auto px-6 py-10">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
            <div class="space-y-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-flame-500 to-flame-700 flex items-center justify-center">
                        <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="w-4 h-4 brightness-0 invert">
                    </div>
                    <span class="font-bold text-lg lc-text-primary">LearnCheck</span>
                </div>
                <p class="text-sm lc-text-secondary max-w-sm">
                    Platform Ujian Diagnostik Fisika Adaptif 4-Tier untuk memetakan pemahaman konsep dan miskonsepsi secara presisi.
                </p>
            </div>

            <div class="flex flex-wrap gap-6 text-sm font-medium lc-text-secondary">
                <a href="{{ route('guest.home') }}" class="hover:text-flame-500 transition">Beranda</a>
                <a href="{{ route('guest.about') }}" class="hover:text-flame-500 transition">Tentang</a>
                <a href="{{ route('login') }}" class="hover:text-flame-500 transition">Masuk Kuis</a>
                <a href="{{ route('register') }}" class="hover:text-flame-500 transition">Registrasi</a>
                <a href="{{ route('dosen.login') }}" class="hover:text-flame-500 transition">Panel Dosen</a>
            </div>
        </div>

        <div class="border-t lc-border mt-8 pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs lc-text-muted">
            <p>© {{ date('Y') }} Muhammad Luqman · Sistem Informasi Universitas Mulawarman</p>
            <p>LearnCheck Adaptive 4-Tier Diagnostic Engine · All rights reserved.</p>
        </div>
    </div>
</footer>
