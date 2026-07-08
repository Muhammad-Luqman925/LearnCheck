<section class="max-w-6xl mx-auto mt-10 bg-white shadow rounded-lg p-6"
         x-data="{ openModal: false, selectedQuiz: null, selectedDuration: null, isLoading: false,accessCode: '',
        errorMessage: '' }">

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="text-gray-700 border-b">
                <tr class="bg-gray-50">
                    <th class="px-6 py-3">Judul Kuis</th>
                    <th class="px-6 py-3">Durasi</th> {{-- ✅ Kolom waktu --}}
                    <th class="px-6 py-3">Tanggal Pengerjaan</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Tindakan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($daftarKuis as $kuis)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-3 font-medium text-gray-800">{{ $kuis['judul'] }}</td>

                        {{-- ✅ Kolom waktu tampil dalam menit --}}
                        <td class="px-6 py-3 text-gray-600">
                            {{ isset($kuis['durasi']) ? ($kuis['durasi'] / 60) . ' menit' : '-' }}
                        </td>

                        <td class="px-6 py-3 text-gray-600">
                            {{ $kuis['tanggal'] ?? '-' }}
                        </td>

                        <td class="px-6 py-3">
                            @if ($kuis['status'] === 'Sudah Dikerjakan')
                                <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                                    {{ $kuis['status'] }}
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 text-xs font-semibold px-3 py-1 rounded-full">
                                    {{ $kuis['status'] }}
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-3 text-right">
                            @if($kuis['status'] === 'Sudah Dikerjakan')
                                <span class="text-gray-500 font-medium">Selesai</span>

                            @elseif($kuis['session'] && $kuis['session']->stopped_by === 'browser_close')
                                <a href="{{ route('mahasiswa.kuis.resume', $session->id) }}"
                                class="bg-yellow-500 text-white px-3 py-1 rounded-md text-sm">
                                Lanjutkan Kuis
                                </a>
                                @elseif($kuis['session'] && !$kuis['session']->finished_at)
                                <a href="{{ route('mahasiswa.kuis.soal', $kuis['session']->id) }}"
                                class="text-[#2A8E9E] hover:underline font-medium">
                                    Lanjutkan Kuis
                                </a>
                            @else
                                <button
                                    @click="openModal = true; selectedQuiz = {{ $kuis['id'] }}; selectedDuration = {{ $kuis['durasi'] ?? 600 }}"
                                    class="text-[#2A8E9E] hover:underline font-medium">
                                    Mulai Kuis
                                </button>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            Belum ada kuis tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{-- Modal Informasi Kuis --}}
    <div 
        x-show="openModal" 
        x-cloak 
        class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50"
        x-transition.opacity.duration.300ms
    >
        <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-8 relative">

            {{-- Tombol Tutup --}}
            <button @click="openModal = false" 
                    class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">
                ✕
            </button>

            {{-- Header --}}
            <h2 class="text-xl font-semibold text-center text-gray-800 mb-4 border-b-2 border-[#2A8E9E] inline-block mx-auto pb-1">
                Kuis Adaptif
            </h2>

            {{-- Isi Modal --}}
            <div class="text-gray-700 text-sm space-y-3 leading-relaxed">
                <p>Selamat datang di <strong>Kuis Adaptif</strong>.</p>
                <ul class="list-disc ml-5 space-y-1">
                    <li>Anda akan mendapatkan 10–15 pertanyaan.</li>
                    <li>Pertanyaan disesuaikan dengan jawaban Anda.</li>
                    <li>Setiap siswa mungkin menghadapi pertanyaan yang berbeda.</li>
                    <li>Tujuan: mendeteksi kesalahpahaman, bukan hanya skor.</li>
                </ul>

                {{-- ✅ Tambahan informasi waktu --}}
                <div class="pt-3 border-t mt-4">
                    <p><strong>Durasi pengerjaan:</strong> <span x-text="(selectedDuration / 60) + ' menit'"></span></p>
                    <p class="text-sm text-gray-500 mt-1">Pastikan Anda siap sebelum memulai, waktu akan berjalan otomatis.</p>
                </div>
                {{-- ✅ Input Kode Kuis --}}
                <div class="pt-4 border-t mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Kode Kuis
                    </label>

                    <input
                        type="text"
                        x-model="accessCode"
                        placeholder="Masukkan kode kuis"
                        class="w-full border rounded-md px-3 py-2 focus:ring-2 focus:ring-[#2A8E9E] focus:outline-none"
                    >

                    <template x-if="errorMessage">
                        <p class="text-red-600 text-sm mt-1" x-text="errorMessage"></p>
                    </template>
                </div>

                <div class="pt-3 border-t mt-4">
                    <p class="font-semibold">Tips:</p>
                    <ul class="list-disc ml-5 space-y-1">
                        <li>Jawablah dengan hati-hati dan jujur.</li>
                        <li>Setelah Anda mulai, Anda tidak dapat kembali.</li>
                    </ul>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-between mt-8">
                <button @click="openModal = false"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-5 py-2 rounded-md font-medium">
                    Kembali
                </button>

                {{-- Tombol Mulai Kuis dengan Loading --}}
                <button 
                    @click="
                        isLoading = true;
                        errorMessage = '';

                        fetch(`/mahasiswa/kuis/${selectedQuiz}/verifikasi-kode`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                access_code: accessCode
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (!data.success) {
                                errorMessage = data.message;
                                isLoading = false;
                            } else {
                                window.location.href = data.redirect;
                            }
                        })
                        .catch(() => {
                            errorMessage = 'Terjadi kesalahan sistem';
                            isLoading = false;
                        });
                    "
                    :disabled="isLoading"
                    class="flex items-center justify-center gap-2 px-5 py-2 rounded-md font-medium text-white"
                    :class="isLoading ? 'bg-gray-400' : 'bg-[#2A8E9E] hover:bg-[#237a88]'"
                >

                    <template x-if="!isLoading">
                        <span>Mulai Kuis</span>
                    </template>

                    <template x-if="isLoading">
                        <div class="flex items-center gap-2">
                            <svg class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span>Memuat...</span>
                        </div>
                    </template>
                </button>
            </div>
        </div>
    </div>
</section>
