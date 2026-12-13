<section id="fitur" class="max-w-6xl mx-auto px-6 py-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-flame-500">Keunggulan Sistem</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold lc-text-primary mt-1">
                Dirancang untuk Diagnosis Konsep Fisika yang Akurat
            </h2>
        </div>
        <p class="text-sm lc-text-secondary max-w-md">
            Setiap fitur dibangun untuk mendeteksi perbedaan antara pemahaman utuh, keraguan konsep, dan miskonsepsi kuat.
        </p>
    </div>

    <div class="grid md:grid-cols-3 gap-5">
        {{-- Card 1 --}}
        <div class="bento-card p-6 space-y-4 hover:border-flame-500/40">
            <div class="w-12 h-12 rounded-2xl bg-flame-500/15 border border-flame-500/25 flex items-center justify-center">
                <img src="{{ asset('images/icon-adaptif.svg') }}" alt="Adaptif" class="w-6 h-6">
            </div>
            <div>
                <h3 class="text-lg font-bold lc-text-primary">Mesin Soal Adaptif</h3>
                <p class="text-sm lc-text-secondary mt-2 leading-relaxed">
                    Tingkat kesulitan soal menyesuaikan respons Anda secara *real-time* (Mudah, Sedang, Sulit) untuk pengalaman evaluasi yang personal.
                </p>
            </div>
        </div>

        {{-- Card 2 --}}
        <div class="bento-card p-6 space-y-4 hover:border-flame-500/40">
            <div class="w-12 h-12 rounded-2xl bg-emerald-500/15 border border-emerald-500/25 flex items-center justify-center">
                <img src="{{ asset('images/icon-analisis.svg') }}" alt="Analisis 4-Tier" class="w-6 h-6">
            </div>
            <div>
                <h3 class="text-lg font-bold lc-text-primary">Diagnosis Miskonsepsi 4-Tier</h3>
                <p class="text-sm lc-text-secondary mt-2 leading-relaxed">
                    Memetakan jawaban konsep, keyakinan konsep, alasan ilmiah, dan keyakinan alasan ke dalam 4 kategori pemahaman beserta laporan PDF.
                </p>
            </div>
        </div>

        {{-- Card 3 --}}
        <div class="bento-card p-6 space-y-4 hover:border-flame-500/40">
            <div class="w-12 h-12 rounded-2xl bg-amber-500/15 border border-amber-500/25 flex items-center justify-center">
                <img src="{{ asset('images/icon-easy.svg') }}" alt="Overall Standing" class="w-6 h-6">
            </div>
            <div>
                <h3 class="text-lg font-bold lc-text-primary">Overall Standing per Kuis</h3>
                <p class="text-sm lc-text-secondary mt-2 leading-relaxed">
                    Pantau posisi penguasaan Anda pada setiap kuis secara terpisah dan adil, lengkap dengan ruang ujian *Fullscreen Modern Glass*.
                </p>
            </div>
        </div>
    </div>
</section>
