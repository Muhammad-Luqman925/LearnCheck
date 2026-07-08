{{-- Ringkasan Hasil Kuis --}}
<div class="max-w-6xl mx-auto mt-8 mb-6 px-4">
  <div class="bg-white rounded-xl shadow p-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-2">
      <div>
        <h2 class="text-2xl font-semibold text-gray-800">
          Hasil – {{ $session->quiz->title }}
        </h2>
          <div class="text-sm text-gray-600 mt-1">
              {{-- Baris 1: Identitas Dasar --}}
              <div class="mb-1">
                  Nama: <span class="font-medium text-gray-800">{{ $user->name }}</span> · 
                  NIM / NISN: <span class="font-medium text-gray-800">{{ $user->nim }}</span> · 
                  Institusi Pendidikan: <span class="font-medium text-gray-800">{{ $user->university ?? '-' }}</span>
              </div>

              {{-- Baris 2: Akademik & Tanggal (Pindah ke bawah) --}}
              <div>
                  Bidang Studi: <span class="font-medium text-gray-800">{{ $user->major->name ?? '-' }}</span> · 
                  Kelas: <span class="font-medium text-gray-800">{{ $user->class->name ?? '-' }}</span> · 
                  Tanggal: {{ $session->created_at->format('d M Y') }}
              </div>
            </div>
          </div>
    </div>

    <hr class="my-5">

    {{-- Grid Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
      <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
        <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Jumlah Pertanyaan</p>
        <p class="text-2xl font-semibold text-gray-800">{{ $jumlahSoal }}</p>
      </div>

      <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
        <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Benar / Salah</p>
        <p class="text-2xl font-semibold text-gray-800">
          <span class="text-green-600">{{ $jumlahBenar }}</span>
          <span class="text-gray-400"> / </span>
          <span class="text-red-600">{{ $totalSalah }}</span>
        </p>
      </div>

      <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
        <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Waktu Pengerjaan</p>
        <p class="text-2xl font-semibold text-gray-800">{{ $durasi }}</p>
      </div>
    </div>
  </div>
</div>
