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

<!-- Section: Panduan Penggunaan Setelah Login -->
<section class="max-w-6xl mx-auto  space-y-16 bg-white shadow rounded-lg p-10">

  <!-- Step 1 -->
  <div class="flex flex-col md:flex-row items-center gap-10">
    <img src="{{ asset('images/step-login.png') }}" alt="Langkah 1 - Login" class="w-full md:w-1/2 rounded-lg shadow">
    <div class="md:w-1/2">
      <h3 class="text-xl font-semibold text-[#2A8E9E] mb-2">1. Masuk ke Akun Anda</h3>
      <p class="text-gray-600 text-sm leading-relaxed">
        Setelah membuka website, klik tombol <b>"Mulai Kuis"</b>. 
        Masukkan Nama, NIM, Jurusan dan Kelas Anda, lalu tekan <b>Mulai Kuis</b> untuk masuk ke sistem.
      </p>
    </div>
  </div>

  <!-- Step 2 -->
  <div class="flex flex-col md:flex-row-reverse items-center gap-10">
    <img src="{{ asset('images/step-dashboard.png') }}" alt="Langkah 2 - Dashboard" class="w-full md:w-1/2 rounded-lg shadow">
    <div class="md:w-1/2">
      <h3 class="text-xl font-semibold text-[#2A8E9E] mb-2">2. Lihat Dashboard</h3>
      <p class="text-gray-600 text-sm leading-relaxed">
        Setelah login, Anda akan diarahkan ke halaman <b>Dashboard</b> yang menampilkan pengumuman, status kuis, dan progres belajar Anda.
      </p>
    </div>
  </div>

  <!-- Step 3 -->
  <div class="flex flex-col md:flex-row items-center gap-10">
    <img src="{{ asset('images/step-kuis.png') }}" alt="Langkah 3 - Mulai Kuis" class="w-full md:w-1/2 rounded-lg shadow">
    <div class="md:w-1/2">
      <h3 class="text-xl font-semibold text-[#2A8E9E] mb-2">3. Pilih dan Mulai Kuis</h3>
      <p class="text-gray-600 text-sm leading-relaxed">
        Masuk ke menu <b>Daftar Kuis</b>, lalu pilih kuis yang aktif. 
        Baca instruksi dan tekan <b>Mulai</b> untuk memulai pengerjaan.
      </p>
    </div>
  </div>

  <!-- Step 4 -->
  <div class="flex flex-col md:flex-row-reverse items-center gap-10">
    <img src="{{ asset('images/step-soal.png') }}" alt="Langkah 4 - Menjawab Soal" class="w-full md:w-1/2 rounded-lg shadow">
    <div class="md:w-1/2">
      <h3 class="text-xl font-semibold text-[#2A8E9E] mb-2">4. Menjawab Soal</h3>
      <p class="text-gray-600 text-sm leading-relaxed">
        Jawab pertanyaan sesuai tingkat keyakinan Anda. 
        Sistem akan menyesuaikan tingkat kesulitan berdasarkan jawaban yang Anda berikan.
      </p>
    </div>
  </div>

  <!-- Step 5 -->
  <div class="flex flex-col md:flex-row items-center gap-10">
    <img src="{{ asset('images/step-hasil.png') }}" alt="Langkah 5 - Melihat Hasil" class="w-full md:w-1/2 rounded-lg shadow">
    <div class="md:w-1/2">
      <h3 class="text-xl font-semibold text-[#2A8E9E] mb-2">5. Melihat Hasil & Analisis</h3>
      <p class="text-gray-600 text-sm leading-relaxed">
        Setelah kuis selesai, buka menu <b>Hasil Kuis</b> untuk melihat skor Anda, grafik miskonsepsi, 
        dan rekomendasi materi yang perlu dipelajari kembali.
      </p>
    </div>
  </div>

</section>
