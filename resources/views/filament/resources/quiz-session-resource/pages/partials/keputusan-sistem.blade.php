{{-- resources/views/filament/resources/quiz-session-resource/pages/partials/keputusan-sistem.blade.php --}}

@php
    // 1. Hitung Ulang Skor
    $answers = $record->answers;
    $totalScoreObtained = 0;
    $jumlahSoal = $answers->count();

    foreach ($answers as $ans) {
        $confC = strtolower($ans->confidence_concept);
        $confR = strtolower($ans->confidence_reason);
        $isA = $ans->is_correct_answer;
        $isR = $ans->is_correct_reason;

        if ($isA && $isR) {
            $totalScoreObtained += 3;
        } elseif ($isA xor $isR) {
            $totalScoreObtained += 2;
        } elseif (!$isA && !$isR && (in_array($confC, ['ragu','tidak yakin','sama sekali tidak yakin']) || in_array($confR, ['ragu','tidak yakin','sama sekali tidak yakin']))) {
            $totalScoreObtained += 1;
        } else {
            $totalScoreObtained += 0;
        }
    }

    $averageScore = $jumlahSoal > 0 ? round($totalScoreObtained / $jumlahSoal, 2) : 0;

    // 2. Tentukan Status
    if ($averageScore >= 2.5) {
        $status = 'Paham Benar (Master)';
        $desc = 'Luar biasa! Jawaban dan alasan konsisten dengan keyakinan tinggi.';
        $color = 'green'; // Filament success color
    } elseif ($averageScore >= 1.5) {
        $status = 'Parsial / Transisi';
        $desc = 'Kamu sudah cukup paham, tapi kadang jawabanmu benar dengan alasan yang kurang tepat.';
        $color = 'yellow'; // Filament warning color
    } elseif ($averageScore >= 0.5) {
        $status = 'Miskonsepsi Lemah';
        $desc = 'Terdeteksi banyak keraguan. Salah konsep tapi menyadarinya.';
        $color = 'orange'; // Filament danger/warning
    } else {
        $status = 'Miskonsepsi Kuat';
        $desc = 'Bahaya! Memegang konsep yang salah dengan keyakinan tinggi.';
        $color = 'danger'; // Filament danger
    }

    // 3. Indikator
    $indicators = [
        ['range' => '2.5 - 3.0', 'min' => 2.5, 'max' => 3.0, 'label' => 'Paham benar', 'desc' => 'Jawaban dan alasan konsisten, keyakinan tinggi'],
        ['range' => '1.5 - 2.4', 'min' => 1.5, 'max' => 2.49, 'label' => 'Parsial / transisi', 'desc' => 'Kadang benar, alasan kurang stabil'],
        ['range' => '0.5 - 1.4', 'min' => 0.5, 'max' => 1.49, 'label' => 'Miskonsepsi lemah', 'desc' => 'Salah konsep tapi masih ragu'],
        ['range' => '0.0 - 0.4', 'min' => 0.0, 'max' => 0.49, 'label' => 'Miskonsepsi kuat', 'desc' => 'Salah konsep dengan keyakinan tinggi'],
    ];

    // Mapping warna Filament (safe color classes)
    $bgClass = match($color) {
        'green' => 'bg-green-50 dark:bg-green-900/20',
        'yellow' => 'bg-yellow-50 dark:bg-yellow-900/20',
        'orange' => 'bg-orange-50 dark:bg-orange-900/20',
        'danger', 'red' => 'bg-red-50 dark:bg-red-900/20',
        default => 'bg-gray-50',
    };
    
    $textClass = match($color) {
        'green' => 'text-green-600 dark:text-green-400',
        'yellow' => 'text-yellow-600 dark:text-yellow-400',
        'orange' => 'text-orange-600 dark:text-orange-400',
        'danger', 'red' => 'text-red-600 dark:text-red-400',
        default => 'text-gray-600',
    };
    
    $borderClass = match($color) {
        'green' => 'border-green-500',
        'yellow' => 'border-yellow-500',
        'orange' => 'border-orange-500',
        'danger', 'red' => 'border-red-500',
        default => 'border-gray-500',
    };
@endphp

<div class="mt-6 space-y-6">
    
    {{-- HEADER KEPUTUSAN --}}
    <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 overflow-hidden border-l-8 {{ $borderClass }}">
        <div class="p-6 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="w-full">
                <div class="inline-block px-3 py-1 text-xs font-bold uppercase rounded-full {{ $bgClass }} {{ $textClass }} mb-2">
                    Keputusan Sistem
                </div>
                <h2 class="text-3xl font-extrabold text-gray-950 dark:text-white mb-1">{{ $status }}</h2>
                <p class="text-gray-500 dark:text-gray-400 italic">"{{ $desc }}"</p>
            </div>
            <div class="text-right min-w-max">
                <div class="text-xs text-gray-400 uppercase tracking-wider font-bold">Rata-rata Skor</div>
                <div class="text-5xl font-bold text-gray-950 dark:text-white">
                    {{ $averageScore }}<span class="text-xl text-gray-400">/3.0</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- KIRI: PROSES HITUNG (Fixed Layout) --}}
        <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 p-6 flex flex-col h-full">
            <h4 class="font-bold text-gray-950 dark:text-white text-lg border-b border-gray-200 dark:border-white/10 pb-3 mb-8">
                Proses Hitung
            </h4>
            
            <div class="flex-grow flex flex-col justify-center items-center gap-10">
                
                {{-- Baris 1: Rumus Teks --}}
                <div class="flex items-center justify-center gap-4 text-gray-500 dark:text-gray-400">
                    <div class="flex flex-col items-center">
                        <span class="font-bold text-lg">Total Poin</span>
                        {{-- Garis Pembagi --}}
                        <div class="h-0.5 w-24 bg-gray-400 dark:bg-gray-600 my-1 rounded"></div>
                        <span class="font-bold text-lg">Jumlah Soal</span>
                    </div>
                    <span class="text-2xl font-bold">=</span>
                    <span class="font-bold text-lg">Skor Akhir</span>
                </div>

                {{-- Baris 2: Angka Real --}}
                <div class="flex items-center justify-center gap-6">
                    <div class="flex flex-col items-center">
                        <span class="text-4xl font-bold text-gray-950 dark:text-white">{{ $totalScoreObtained }}</span>
                        {{-- Garis Pembagi Tebal --}}
                        <div class="h-1 w-24 bg-gray-950 dark:bg-white my-2 rounded"></div>
                        <span class="text-4xl font-bold text-gray-950 dark:text-white">{{ $jumlahSoal }}</span>
                    </div>
                    <span class="text-4xl font-bold text-gray-400">=</span>
                    <span class="text-6xl font-extrabold {{ $textClass }}">
                        {{ $averageScore }}
                    </span>
                </div>
            </div>
        </div>

        {{-- KANAN: TABEL INDIKATOR --}}
        <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 p-6 flex flex-col h-full">
            <h4 class="font-bold text-gray-950 dark:text-white text-lg border-b border-gray-200 dark:border-white/10 pb-3 mb-4">
                Tabel Indikator Penilaian
            </h4>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse border border-gray-300 dark:border-gray-700">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-800 text-gray-950 dark:text-white">
                            <th class="border border-gray-300 dark:border-gray-700 px-4 py-2 font-bold text-center w-1/4">Rata-rata skor (0-3)</th>
                            <th class="border border-gray-300 dark:border-gray-700 px-4 py-2 font-bold text-left w-1/3">Kategori konsepsi</th>
                            <th class="border border-gray-300 dark:border-gray-700 px-4 py-2 font-bold text-left">Makna</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-900 text-gray-950 dark:text-white">
                        @foreach($indicators as $ind)
                            @php
                                $isActive = ($averageScore >= $ind['min'] && $averageScore <= $ind['max']);
                                if($averageScore == 3.0 && $ind['min'] == 2.5) $isActive = true;
                                
                                // Warna baris aktif
                                $rowClass = $isActive 
                                    ? ($color == 'green' ? 'bg-green-50 dark:bg-green-900/20' : 
                                      ($color == 'yellow' ? 'bg-yellow-50 dark:bg-yellow-900/20' : 
                                      ($color == 'orange' ? 'bg-orange-50 dark:bg-orange-900/20' : 
                                      'bg-red-50 dark:bg-red-900/20'))) 
                                    : '';
                            @endphp
                            
                            <tr class="{{ $rowClass }}">
                                <td class="border border-gray-300 dark:border-gray-700 px-4 py-2 text-center font-medium">
                                    {{ $ind['range'] }}
                                </td>
                                <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">
                                    <span class="{{ $isActive ? 'font-bold' : '' }}">
                                        {{ $ind['label'] }}
                                        @if($isActive) <span class="{{ $textClass }} ml-1 font-bold">✔</span> @endif
                                    </span>
                                </td>
                                <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">
                                    {{ $ind['desc'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>