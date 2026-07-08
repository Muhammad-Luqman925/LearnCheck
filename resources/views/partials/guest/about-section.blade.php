<section class="bg-[#E9F3F4] py-24">
    <div class="max-w-4xl mx-auto bg-white p-10 md:p-14 rounded-lg shadow-sm">
        {{-- Judul --}}
        <h1 class="text-3xl font-bold text-[#00333E] mb-8 text-center">Tentang LearnCheck</h1>

        {{-- Deskripsi singkat --}}
        <div class="space-y-6 text-gray-700 leading-relaxed">
            <div>
                <h2 class="text-lg font-semibold mb-2">Deskripsi Singkat Aplikasi</h2>
                <ul class="list-disc ml-6">
                    <li>
                        <span class="block mt-1">
                            <strong>LearnCheck</strong> adalah aplikasi kuis adaptif berbasis TI 
                            yang dirancang untuk membantu siswa memahami konsep fisika 
                            dengan cara yang lebih interaktif. Dengan sistem adaptif, 
                            pertanyaan disesuaikan dengan kemampuan pengguna, menjadikan 
                            pengalaman belajar lebih personal dan efektif.
                        </span>
                    </li>
                </ul>
            </div>

            {{-- Tujuan / Manfaat --}}
            <div>
                <h2 class="text-lg font-semibold mb-2">Tujuan / Manfaat</h2>
                <ul class="list-disc ml-6 space-y-1">
                    <li>Membantu siswa mengidentifikasi area konsep yang belum dipahami.</li>
                    <li>Memberikan umpan balik yang lebih akurat dan spesifik.</li>
                    <li>Membantu dosen dalam memantau hasil belajar mahasiswa.</li>
                </ul>
            </div>

            {{-- Kredensial / Identitas Pengembang --}}
            <div>
                <h2 class="text-lg font-semibold mb-2">Kredensial / Identitas Pengembang</h2>
                <ul class="list-disc ml-6">
                    <li>
                        <span class="block mt-1">
                            Dikembangkan oleh <strong>Muhammad Luqman</strong>, 
                            mahasiswa <strong>Sistem Informasi</strong> di 
                            <strong>Universitas Mulawarman</strong>, sebagai bagian 
                            dari penelitian proyek akhir tahun <strong>2025</strong>.
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="max-w-6xl mx-auto space-y-16 bg-white shadow rounded-lg p-10">
    <h2 class="text-2xl font-bold text-[#2A8E9E] mb-6 text-center">Panduan Penggunaan Setelah Login</h2>
    
    {{-- Hapus md:flex-row dan items-center --}}
    <div class="flex flex-col gap-10">
        <div class="md:w-full"> {{-- Ubah md:w-1/2 jadi md:w-full (Opsional: agar teks lebih lebar) --}}
            <h3 class="text-xl font-semibold text-[#2A8E9E] mb-2">1. Masuk ke Akun Anda</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
                Setelah membuka website, klik tombol <b>"Mulai Kuis"</b>. 
                Masukkan Nama, NIM, Jurusan dan Kelas Anda, lalu tekan <b>Mulai Kuis</b> untuk masuk ke sistem.
            </p>
        </div>
        <img src="{{ asset('images/step-login.png') }}" alt="Langkah 1 - Login" class="w-full rounded-lg shadow">
    </div>

    {{-- Hapus md:flex-row-reverse dan items-center --}}
    <div class="flex flex-col gap-10">
        <div class="md:w-full"> {{-- Ubah md:w-1/2 jadi md:w-full (Opsional) --}}
            <h3 class="text-xl font-semibold text-[#2A8E9E] mb-2">2. Lihat Dashboard</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
                Setelah login, Anda akan diarahkan ke halaman <b>Dashboard</b> yang menampilkan pengumuman, status kuis, dan progres belajar Anda.
            </p>
        </div>
        <img src="{{ asset('images/step-dashboard.png') }}" alt="Langkah 2 - Dashboard" class="w-full rounded-lg shadow">
    </div>

    {{-- Hapus md:flex-row dan items-center --}}
    <div class="flex flex-col gap-10">
        <div class="md:w-full"> {{-- Ubah md:w-1/2 jadi md:w-full (Opsional) --}}
            <h3 class="text-xl font-semibold text-[#2A8E9E] mb-2">3. Pilih dan Mulai Kuis</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
                Masuk ke menu <b>Daftar Kuis</b>, lalu pilih kuis yang aktif. 
                Baca instruksi dan tekan <b>Mulai</b> untuk memulai pengerjaan.
            </p>
        </div>
        <img src="{{ asset('images/step-kuis.png') }}" alt="Langkah 3 - Mulai Kuis" class="w-full rounded-lg shadow">
    </div>

    {{-- Hapus md:flex-row-reverse dan items-center --}}
    <div class="flex flex-col gap-10">
        <div class="md:w-full"> {{-- Ubah md:w-1/2 jadi md:w-full (Opsional) --}}
            <h3 class="text-xl font-semibold text-[#2A8E9E] mb-2">4. Menjawab Soal</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
                Jawab pertanyaan sesuai tingkat keyakinan Anda. 
                Sistem akan menyesuaikan tingkat kesulitan berdasarkan jawaban yang Anda berikan.
            </p>
        </div>
        <img src="{{ asset('images/step-soal.png') }}" alt="Langkah 4 - Menjawab Soal" class="w-full rounded-lg shadow">
    </div>

    {{-- Hapus md:flex-row dan items-center --}}
    <div class="flex flex-col gap-10">
        <div class="md:w-full"> {{-- Ubah md:w-1/2 jadi md:w-full (Opsional) --}}
            <h3 class="text-xl font-semibold text-[#2A8E9E] mb-2">5. Melihat Hasil & Analisis</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
                Setelah kuis selesai, buka menu <b>Hasil Kuis</b> untuk melihat skor Anda, grafik miskonsepsi, 
                dan rekomendasi materi yang perlu dipelajari kembali.
            </p>
        </div>
        <img src="{{ asset('images/step-hasil.png') }}" alt="Langkah 5 - Melihat Hasil" class="w-full rounded-lg shadow">
    </div>
</section>
<br>
