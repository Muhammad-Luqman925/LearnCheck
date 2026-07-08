<div class="bg-white dark:bg-gray-900 p-6 rounded-xl shadow-sm">
    <h2 class="text-2xl font-semibold text-[#2A8E9E] mb-6">
        Hasil – {{ $record->quiz->title ?? 'Kuis' }}
    </h2>

        <p class="text-sm text-gray-500 mb-4">
            Nama: <strong>{{ $record->user->name }}</strong> · 
            NIM: {{ $record->user->nim ?? '-' }} · 
            Program Studi: {{ $record->user->major->name ?? $record->user->jurusan ?? '-' }} · 
            Kelas: {{ $record->user->class->name ?? '-' }} <br>
            Tanggal: {{ $record->created_at->format('d M Y') }}
        </p>

    @php
        $benar = $record->answers()->where('is_correct_answer', true)
                    ->where('is_correct_reason', true)->count();
        $total = $record->answers()->count();
        $salah = $total - $benar;
        $durasi = $record->started_at && $record->finished_at
            ? $record->finished_at->diff($record->started_at)->format('%h jam %i menit %s detik')
            : '-';
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 text-center">
            <p class="text-xs text-gray-500 uppercase font-medium">Jumlah Pertanyaan</p>
            <p class="text-3xl font-bold mt-1 text-[#2A8E9E]">{{ $total }}</p>
        </div>

        <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 text-center">
            <p class="text-xs text-gray-500 uppercase font-medium">Benar / Salah</p>
            <p class="text-lg mt-1">
                <span class="text-green-600 font-bold">{{ $benar }}</span> /
                <span class="text-red-600 font-bold">{{ $salah }}</span>
            </p>
        </div>

        <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 text-center">
            <p class="text-xs text-gray-500 uppercase font-medium">Waktu Pengerjaan</p>
            <p class="text-lg font-semibold mt-1">{{ $durasi }}</p>
        </div>
    </div>
</div>
