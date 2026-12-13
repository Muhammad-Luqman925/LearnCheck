<div class="space-y-8">
    {{-- Header --}}
    <div>
        <span class="text-xs font-bold uppercase tracking-widest text-flame-500">Dokumentasi Peserta</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold lc-text-primary mt-0.5">Panduan Kuis Adaptif 4-Tier</h1>
        <p class="text-sm lc-text-secondary mt-1 max-w-2xl">
            Pahami cara kerja mesin soal adaptif, metode diagnostik 4-tier, serta aturan Overall Standing per kuis.
        </p>
    </div>

    {{-- 6 Prinsip Kuis Adaptif --}}
    <section class="bento-card p-6 sm:p-8 space-y-6">
        <div>
            <h2 class="text-lg font-bold lc-text-primary">Prinsip Evaluasi Adaptif LearnCheck</h2>
            <p class="text-xs lc-text-secondary">Sistem menyesuaikan tingkat kesulitan dan jumlah butir soal berdasarkan profil jawaban Anda.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bento-elevated p-4 flex items-start gap-3.5">
                <img src="{{ asset('images/balance-scale.svg') }}" alt="Titik Awal" class="w-9 h-9 shrink-0">
                <div>
                    <h3 class="font-bold text-sm lc-text-primary">Titik Awal yang Adil</h3>
                    <p class="text-xs lc-text-secondary mt-1">Setiap peserta memulai setiap topik dari soal tingkat kesulitan sedang.</p>
                </div>
            </div>

            <div class="bento-elevated p-4 flex items-start gap-3.5">
                <img src="{{ asset('images/adaptif.svg') }}" alt="Alur Adaptif" class="w-9 h-9 shrink-0">
                <div>
                    <h3 class="font-bold text-sm lc-text-primary">Alur Kesulitan Adaptif</h3>
                    <p class="text-xs lc-text-secondary mt-1">Jawaban tepat menaikkan level soal; jawaban keliru menyesuaikan ke level penguatan.</p>
                </div>
            </div>

            <div class="bento-elevated p-4 flex items-start gap-3.5">
                <img src="{{ asset('images/user.svg') }}" alt="Personal" class="w-9 h-9 shrink-0">
                <div>
                    <h3 class="font-bold text-sm lc-text-primary">Unik Tiap Peserta</h3>
                    <p class="text-xs lc-text-secondary mt-1">Urutan topik dan kombinasi soal disajikan berbeda untuk setiap peserta.</p>
                </div>
            </div>

            <div class="bento-elevated p-4 flex items-start gap-3.5">
                <img src="{{ asset('images/question.svg') }}" alt="4-Tier" class="w-9 h-9 shrink-0">
                <div>
                    <h3 class="font-bold text-sm lc-text-primary">Format 4-Tier</h3>
                    <p class="text-xs lc-text-secondary mt-1">Mengukur jawaban konsep, keyakinan konsep, alasan ilmiah, dan keyakinan alasan.</p>
                </div>
            </div>

            <div class="bento-elevated p-4 flex items-start gap-3.5">
                <img src="{{ asset('images/miskomsepsi.svg') }}" alt="Miskonsepsi" class="w-9 h-9 shrink-0">
                <div>
                    <h3 class="font-bold text-sm lc-text-primary">Deteksi Miskonsepsi</h3>
                    <p class="text-xs lc-text-secondary mt-1">Membedakan Paham Benar, Parsial, Miskonsepsi Lemah, hingga Miskonsepsi Kuat.</p>
                </div>
            </div>

            <div class="bento-elevated p-4 flex items-start gap-3.5">
                <img src="{{ asset('images/honest.svg') }}" alt="Jujur" class="w-9 h-9 shrink-0">
                <div>
                    <h3 class="font-bold text-sm lc-text-primary">Kejujuran Keyakinan</h3>
                    <p class="text-xs lc-text-secondary mt-1">Isi tingkat keyakinan dengan jujur agar rekomendasi belajar akurat.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Feedback / Evaluasi Banner --}}
    <section class="bento-contrast p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-wider text-flame-400">Masukan Pengguna</span>
            <h2 class="text-xl font-extrabold text-white">Evaluasi Pengalaman Belajar LearnCheck</h2>
            <p class="text-sm text-stone-300 leading-relaxed">
                Pendapat Anda sangat berharga untuk meningkatkan kualitas sistem evaluasi diagnostik fisika adaptif LearnCheck.
            </p>
        </div>

        <a href="mailto:learncheckk@gmail.com?subject=Evaluasi%20Pembelajaran%20-%20LearnCheck"
           target="_blank"
           class="lc-btn-primary shrink-0">
            <span>Kirim Masukan</span>
        </a>
    </section>
</div>
