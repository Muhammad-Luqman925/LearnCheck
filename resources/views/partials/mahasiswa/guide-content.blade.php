<!-- Section: Sistem Kuis Adaptif -->
<section class="max-w-6xl mx-auto my-16 bg-white shadow rounded-lg p-10 text-center">
    <h2 class="text-2xl font-bold text-gray-800 mb-2">Sistem Kuis Adaptif</h2>
    <p class="text-gray-600 max-w-2xl mx-auto mb-6">
        Kuis ini bersifat adaptif. Ini akan menyesuaikan tingkat kesulitan dan jumlah pertanyaan tergantung pada jawaban Anda.
    </p>

    <div class="w-32 h-[2px] bg-[#2A8E9E] mx-auto mb-10"></div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 text-left text-gray-700">
        <!-- 1 -->
        <div class="flex items-start space-x-4">
            <img src="{{ asset('images/balance-scale.svg') }}" alt="Mulai Sedang" class="w-10 h-10 text-[#2A8E9E]">
            <div>
                <h3 class="font-semibold text-[#2A8E9E]">Titik Awal yang Adil</h3>
                <p class="text-sm text-gray-600">Setiap siswa memulai dengan pertanyaan tingkat sedang.</p>
            </div>
        </div>

        <!-- 2 -->
        <div class="flex items-start space-x-4">
            <img src="{{ asset('images/adaptif.svg') }}" alt="Alur Adaptif" class="w-10 h-10 text-[#2A8E9E]">
            <div>
                <h3 class="font-semibold text-[#2A8E9E]">Alur Adaptif</h3>
                <p class="text-sm text-gray-600">Benar → pertanyaan lebih sulit. Salah → pertanyaan lebih mudah.</p>
            </div>
        </div>

        <!-- 3 -->
        <div class="flex items-start space-x-4">
            <img src="{{ asset('images/user.svg') }}" alt="Berbeda untuk Setiap Siswa" class="w-10 h-10 text-[#2A8E9E]">
            <div>
                <h3 class="font-semibold text-[#2A8E9E]">Berbeda untuk Setiap Mahasiswa</h3>
                <p class="text-sm text-gray-600">Tidak ada dua siswa yang mendapatkan set pertanyaan yang sama.</p>
            </div>
        </div>

        <!-- 4 -->
        <div class="flex items-start space-x-4">
            <img src="{{ asset('images/question.svg') }}" alt="10–15 Pertanyaan" class="w-10 h-10 text-[#2A8E9E]">
            <div>
                <h3 class="font-semibold text-[#2A8E9E]">10–15 Pertanyaan</h3>
                <p class="text-sm text-gray-600">Jumlah total pertanyaan tergantung pada jawaban Anda.</p>
            </div>
        </div>

        <!-- 5 -->
        <div class="flex items-start space-x-4">
            <img src="{{ asset('images/miskomsepsi.svg') }}" alt="Deteksi Kesalahpahaman" class="w-10 h-10 text-[#2A8E9E]">
            <div>
                <h3 class="font-semibold text-[#2A8E9E]">Deteksi Kesalahpahaman</h3>
                <p class="text-sm text-gray-600">Tujuannya bukan hanya untuk nilai, tetapi untuk menemukan kesalahpahaman konsep.</p>
            </div>
        </div>

        <!-- 6 -->
        <div class="flex items-start space-x-4">
            <img src="{{ asset('images/honest.svg') }}" alt="Jadilah Jujur" class="w-10 h-10 text-[#2A8E9E]">
            <div>
                <h3 class="font-semibold text-[#2A8E9E]">Jadilah Jujur</h3>
                <p class="text-sm text-gray-600">Jawablah dengan hati-hati dan jujur untuk mendapatkan hasil terbaik.</p>
            </div>
        </div>
    </div>
</section>

<!-- 📝 SECTION BARU: KUESIONER (Disisipkan di sini) -->
<section class="max-w-6xl mx-auto my-16 bg-white shadow rounded-lg p-10 relative overflow-hidden">
    {{-- Hiasan Background --}}
    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-[#E9F3F4] rounded-full opacity-50 blur-3xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
        {{-- Kiri --}}
        <div class="flex items-start gap-6">
            <div class="hidden md:flex flex-shrink-0 w-16 h-16 bg-[#E0F7FA] text-[#2A8E9E] rounded-2xl items-center justify-center">
                {{-- Icon Clipboard --}}
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
            </div>
            <div class="text-center md:text-left">
                <h3 class="text-2xl font-bold text-[#00333E] mb-2">
                    Evaluasi LearnCheck
                </h3>
                <p class="text-gray-600 max-w-2xl leading-relaxed">
                    Pendapat Anda sangat berharga! Mohon luangkan waktu untuk mengisi Evaluasi LearnCheck ini guna membantu kami meningkatkan kualitas sistem pembelajaran.
                </p>
            </div>
        </div>

        {{-- Kanan --}}
        <div class="flex-shrink-0">
            <a
                href="mailto:learncheckk@gmail.com
                ?subject=Evaluasi%20Pembelajaran%20-%20LearnCheck
                &body=Halo%20Tim%20LearnCheck,%0D%0A%0D%0A
                Saya%20ingin%20menyampaikan%20evaluasi%20terhadap%20sistem%20pembelajaran%20LearnCheck.%0D%0A%0D%0A
                Nama:%0D%0A
                NIM%20/%20NISN:%0D%0A
                Institusi%20Pendidikan:%0D%0A
                Bidang%20Studi%20/%20Jurusan:%0D%0A%0D%0A
                1.%20Kemudahan%20penggunaan%20sistem:%0D%0A
                (Sangat%20Baik%20/%20Baik%20/%20Cukup%20/%20Kurang)%0D%0A%0D%0A
                2.%20Kejelasan%20materi%20dan%20soal:%0D%0A
                (Sangat%20Baik%20/%20Baik%20/%20Cukup%20/%20Kurang)%0D%0A%0D%0A
                3.%20Manfaat%20sistem%20dalam%20membantu%20pemahaman:%0D%0A
                (Sangat%20Baik%20/%20Baik%20/%20Cukup%20/%20Kurang)%0D%0A%0D%0A
                4.%20Saran%20atau%20masukan:%0D%0A
                -%0D%0A%0D%0A
                Terima%20kasih."
                target="_blank"
                class="inline-flex items-center justify-center px-8 py-3 bg-[#2A8E9E] hover:bg-[#247C8A]
                    text-white font-semibold rounded-lg transition-all duration-300
                    shadow-md hover:shadow-lg transform hover:-translate-y-1 gap-2"
            >
                <span>Isi Evaluasi</span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>

        </div>
    </div>
</section>

<!-- Section: Panduan Penggunaan Setelah Login -->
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
