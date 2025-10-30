<div class="space-y-6">

{{-- Kartu Info Kuis --}}
<div class="bg-white shadow rounded-xl p-5 text-sm text-gray-700">
    {{-- Waktu --}}
    <p class="font-semibold mb-2">
        ⏰ Waktu Tersisa: 
        <span class="text-[#2A8E9E] font-bold" id="timer">
            {{ $remainingTime ?? '02:30:00' }}
        </span>
    </p>

    {{-- Nomor Soal --}}
    <p class="mb-2">
        📄 Pertanyaan ke:
        <span class="font-medium">
            {{ $currentIndex ?? ($session->answers->count() + 1) }}
        </span>
    </p>

    {{-- Topik --}}
    <p>
        📘 Topik:
        <span class="font-medium">
            {{ $topic->title ?? $session->currentTopic()->name ?? 'Topik Tidak Diketahui' }}
        </span>
    </p>
</div>

    <div class="bg-white rounded-2xl shadow p-6 text-center">
    {{-- Foto --}}
    <div class="flex justify-center mb-4">
        <x-avatar :user="$user" size="80" />
    </div>

    {{-- Nama & NIM --}}
    <h3 class="text-lg font-semibold text-gray-800">{{ $user->name ?? 'Mahasiswa' }}</h3>
    <p class="text-gray-600 text-sm">{{ $user->nim ?? '-' }}</p>

    <span class="inline-block mt-2 px-3 py-1 border border-[#2A8E9E] text-[#2A8E9E] text-sm rounded-full">
        Mahasiswa
    </span>

    <hr class="my-4">

    {{-- Detail Universitas --}}
    <div class="text-left space-y-3">
        <div>
            <div class="flex items-center gap-2 text-[#2A8E9E] font-medium">
                <img src="{{ asset('images/university.svg') }}" alt="icon" class="w-4 h-4">
                <span>Universitas</span>
            </div>
            <p class="ml-6 text-gray-800">Universitas Mulawarman</p>
        </div>

        <div>
            <div class="flex items-center gap-2 text-[#2A8E9E] font-medium">
                <img src="{{ asset('images/major.svg') }}" alt="icon" class="w-4 h-4">
                <span>Jurusan</span>
            </div>
            <p class="ml-6 text-gray-800">{{ $user->major->name ?? '-' }}</p>
        </div>
        <div>
            <div class="flex items-center gap-2 text-[#2A8E9E] font-medium">
                <img src="{{ asset('images/class.svg') }}" alt="icon" class="w-4 h-4">
                <span>Kelas</span>
            </div>
            <p class="ml-6 text-gray-800">{{ $user->classModel->name ?? '-' }}</p>
        </div>

        <div>
            <div class="flex items-center gap-2 text-[#2A8E9E] font-medium">
                <img src="{{ asset('images/lecturer.svg') }}" alt="icon" class="w-4 h-4">
                <span>Dosen</span>
            </div>
            <p class="ml-6 text-gray-800">Dr. Riskan Qadar M.Si</p>
        </div>
    </div>
</div>


</div>


<script>
document.addEventListener('DOMContentLoaded', () => {
    // Gunakan waktu tersisa dari backend (bukan total durasi)
    let remainingSeconds = parseInt({{ (int) ($remainingTime ?? 0) }});
    const timerDisplay = document.getElementById('timer');

    function updateTimer() {
        if (remainingSeconds <= 0) {
            clearInterval(interval);
            alert('⏰ Waktu habis! Jawabanmu akan disimpan otomatis.');
            document.getElementById('quizForm')?.submit();
            return;
        }

        const hours = Math.floor(remainingSeconds / 3600);
        const minutes = Math.floor((remainingSeconds % 3600) / 60);
        const seconds = remainingSeconds % 60;

        timerDisplay.textContent =
            `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

        remainingSeconds--;
    }

    updateTimer();
    const interval = setInterval(updateTimer, 1000);
});
</script>

