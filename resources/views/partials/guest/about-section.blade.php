<section class="max-w-6xl mx-auto px-6 py-10 space-y-10">
    {{-- Hero About Bento --}}
    <div class="grid lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bento-card p-8 space-y-5">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-flame-500/15 text-flame-500">
                Tentang Platform
            </span>
            <h1 class="text-3xl font-extrabold lc-text-primary">Tentang LearnCheck</h1>
            <p class="text-sm sm:text-base lc-text-secondary leading-relaxed">
                <strong>LearnCheck</strong> adalah aplikasi kuis diagnostik fisika adaptif berbasis TI yang dirancang untuk membantu mahasiswa dan siswa memahami konsep fisika secara mendalam. Dengan metode <strong>4-Tier Diagnostic Test</strong>, sistem membedakan pemahaman stabil dari sekadar tebakan maupun miskonsepsi kuat.
            </p>

            <div class="grid sm:grid-cols-3 gap-3 pt-2">
                <div class="bento-elevated p-4">
                    <p class="text-xs font-bold uppercase text-flame-500">Tujuan 01</p>
                    <p class="text-xs lc-text-secondary mt-1.5">Mengidentifikasi area konsep fisika yang belum dipahami siswa.</p>
                </div>
                <div class="bento-elevated p-4">
                    <p class="text-xs font-bold uppercase text-emerald-500">Tujuan 02</p>
                    <p class="text-xs lc-text-secondary mt-1.5">Memberikan umpan balik diagnostik per topik yang spesifik.</p>
                </div>
                <div class="bento-elevated p-4">
                    <p class="text-xs font-bold uppercase text-amber-500">Tujuan 03</p>
                    <p class="text-xs lc-text-secondary mt-1.5">Membantu dosen memantau analitik kelas & Overall Standing per kuis.</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 bento-contrast p-8 flex flex-col justify-between space-y-6">
            <div class="space-y-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-flame-400">Identitas Pengembang</span>
                <h2 class="text-2xl font-bold text-white">Riset & Pengembangan</h2>
                <p class="text-sm text-stone-300 leading-relaxed">
                    Dikembangkan oleh <strong class="text-white">Muhammad Luqman</strong>, mahasiswa <strong class="text-white">Sistem Informasi</strong> di <strong class="text-white">Universitas Mulawarman</strong>, sebagai bagian dari penelitian proyek akhir pengembangan sistem evaluasi diagnostik adaptif.
                </p>
            </div>
            <div class="pt-4 border-t border-white/10 flex items-center justify-between">
                <div>
                    <p class="text-xs text-stone-400">Siap mencoba evaluasi?</p>
                    <p class="text-sm font-semibold text-white">Masuk ke Portal Peserta</p>
                </div>
                <a href="{{ route('login') }}" class="lc-btn-primary text-xs">Mulai Kuis</a>
            </div>
        </div>
    </div>

    {{-- Step-by-Step Guide --}}
    <div class="bento-card p-8 space-y-8">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-widest text-flame-500">Alur Pengerjaan</span>
            <h2 class="text-2xl font-extrabold lc-text-primary mt-1">Panduan Penggunaan Setelah Login</h2>
            <p class="text-sm lc-text-secondary mt-1">5 langkah mudah mengikuti kuis adaptif 4-tier dan membaca laporan diagnostik Anda.</p>
        </div>

        @php
            $steps = [
                ['no' => '01', 'title' => 'Masuk atau Registrasi Akun', 'desc' => 'Klik tombol Mulai Kuis, masuk menggunakan NIM/NISN dan password Anda, atau daftar satu kali sesuai jenjang (Mahasiswa / Siswa SMA).', 'img' => 'images/step-login.png'],
                ['no' => '02', 'title' => 'Pantau Overview di Dashboard Bento', 'desc' => 'Lihat ringkasan penguasaan konsep 4-tier, peringkat terbaik Overall Standing, dan riwayat sesi kuis Anda.', 'img' => 'images/step-dashboard.png'],
                ['no' => '03', 'title' => 'Pilih Kuis & Masukkan Kode Akses', 'desc' => 'Buka Katalog Kuis, pilih kuis aktif yang diberikan dosen/guru, lalu masukkan kode akses pada dialog kaca.', 'img' => 'images/step-kuis.png'],
                ['no' => '04', 'title' => 'Kerjakan di Ruang Ujian Modern Glass', 'desc' => 'Layar otomatis beralih ke mode fokus penuh. Jawab Tier 1 (Konsep), Tier 2 (Keyakinan), Tier 3 (Alasan), dan Tier 4 (Keyakinan Alasan).', 'img' => 'images/step-soal.png'],
                ['no' => '05', 'title' => 'Lihat Hasil, PDF & Overall Standing', 'desc' => 'Selesai kuis, lihat trofi skor penguasaan, posisi Anda di klasemen khusus kuis tersebut, serta unduh PDF analisis miskonsepsi.', 'img' => 'images/step-hasil.png'],
            ];
        @endphp

        <div class="space-y-6">
            @foreach ($steps as $step)
                <div class="bento-elevated p-6 grid md:grid-cols-12 gap-6 items-center">
                    <div class="md:col-span-5 space-y-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-extrabold bg-flame-500 text-white">
                            Langkah {{ $step['no'] }}
                        </span>
                        <h3 class="text-lg font-bold lc-text-primary">{{ $step['title'] }}</h3>
                        <p class="text-sm lc-text-secondary leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                    <div class="md:col-span-7">
                        <img src="{{ asset($step['img']) }}" alt="{{ $step['title'] }}" class="w-full rounded-xl border lc-border shadow-sm">
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
