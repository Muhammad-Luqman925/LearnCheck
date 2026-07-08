{{-- resources/views/partials/mahasiswa/result-decision.blade.php --}}

@php
    // 1. Mapping Warna Utama
    $colorMap = [
        'success' => 'green',
        'warning' => 'yellow',
        'orange'  => 'orange',
        'danger'  => 'red',
    ];
    $twColor = $colorMap[$finalResult['color']] ?? 'gray';
    $totalScoreObtained = $answers->sum('score_value');

    // 2. INDIKATOR PERSIS SESUAI GAMBAR REFERENSI
    $indicators = [
        [
            'range' => '2.5 - 3.0', 'min' => 2.5, 'max' => 3.0,
            'label' => 'Paham benar',
            'desc' => 'Jawaban dan alasan konsisten, keyakinan tinggi',
            'color' => 'green'
        ],
        [
            'range' => '1.5 - 2.4', 'min' => 1.5, 'max' => 2.49,
            'label' => 'Parsial / transisi',
            'desc' => 'Kadang benar, alasan kurang stabil',
            'color' => 'yellow'
        ],
        [
            'range' => '0.5 - 1.4', 'min' => 0.5, 'max' => 1.49,
            'label' => 'Miskonsepsi lemah',
            'desc' => 'Salah konsep tapi masih ragu',
            'color' => 'orange'
        ],
        [
            'range' => '0.0 - 0.4', 'min' => 0.0, 'max' => 0.49,
            'label' => 'Miskonsepsi kuat',
            'desc' => 'Salah konsep dengan keyakinan tinggi',
            'color' => 'red'
        ],
    ];
@endphp

<div class="max-w-6xl mx-auto px-4 mt-6 mb-6">
    
    {{-- BAGIAN ATAS: HASIL KEPUTUSAN (HEADER) --}}
    <div class="bg-white rounded-xl shadow-md overflow-hidden border-l-8 border-{{ $twColor }}-500 mb-6">
        <div class="p-6 flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0 w-full">
                <span class="px-3 py-1 text-xs font-bold uppercase rounded-full bg-{{ $twColor }}-100 text-{{ $twColor }}-700">
                    Keputusan Sistem
                </span>
                <h2 class="text-2xl font-extrabold text-gray-800 mt-2">{{ $finalResult['status'] }}</h2>
                <p class="text-gray-600 italic">"{{ $finalResult['desc'] }}"</p>
            </div>
            <div class="text-right min-w-max">
                <div class="text-xs text-gray-400 uppercase tracking-wider font-bold">Rata-rata Skor</div>
                <div class="text-4xl font-bold text-gray-800">{{ $averageScore }}<span class="text-lg text-gray-400">/3.0</span></div>
            </div>
        </div>
    </div>

    {{-- BAGIAN BAWAH: GRID KIRI KANAN --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 h-full">
        
        {{-- KIRI: PROSES HITUNG --}}
        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 h-full flex flex-col">
            <h4 class="font-bold text-gray-700 border-b pb-3 mb-6 flex items-center">
                <i class="fas fa-calculator mr-2 text-gray-400"></i> Proses Hitung
            </h4>
            
            <div class="flex-grow flex flex-col justify-center space-y-8">
                {{-- Rumus Label --}}
                <div class="flex items-center justify-center text-gray-500 text-sm">
                    <div class="flex flex-col items-center">
                        <span class="font-semibold text-black">Total Poin</span>
                        <div class="w-24 h-0.5 bg-black my-1"></div> {{-- Garis Hitam Tegas --}}
                        <span class="font-semibold text-black">Jumlah Soal</span>
                    </div>
                    <span class="mx-4 text-lg font-bold text-black">=</span>
                    <span class="font-semibold text-black">Skor Akhir</span>
                </div>

                {{-- Angka Real --}}
                <div class="flex items-center justify-center">
                    <div class="flex flex-col items-center text-xl font-bold text-gray-800">
                        <span>{{ $totalScoreObtained }}</span>
                        <div class="w-20 h-0.5 bg-gray-800 my-1"></div>
                        <span>{{ $jumlahSoal }}</span>
                    </div>
                    <span class="mx-4 text-2xl font-bold text-gray-600">=</span>
                    <span class="text-5xl font-extrabold text-{{ $twColor }}-600">{{ $averageScore }}</span>
                </div>
            </div>
        </div>

        {{-- KANAN: TABEL INDIKATOR (PERSIS GAMBAR) --}}
        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 h-full flex flex-col">
            <h4 class="font-bold text-gray-700 border-b pb-3 mb-4 flex items-center">
                <i class="fas fa-table mr-2 text-gray-400"></i> Tabel Indikator Penilaian
            </h4>
            
            <div class="overflow-x-auto">
                {{-- Tabel dengan Border Tegas --}}
                <table class="w-full text-sm text-left border-collapse border border-gray-400">
                    <thead>
                        {{-- Header Tabel Persis Gambar --}}
                        <tr class="text-black bg-gray-100">
                            <th class="border border-gray-400 px-4 py-2 font-bold text-center w-1/4">Rata-rata skor (0-3)</th>
                            <th class="border border-gray-400 px-4 py-2 font-bold text-left w-1/3">Kategori konsepsi</th>
                            <th class="border border-gray-400 px-4 py-2 font-bold text-left">Makna</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($indicators as $ind)
                            @php
                                $isActive = ($averageScore >= $ind['min'] && $averageScore <= $ind['max']);
                                if($averageScore == 3.0 && $ind['min'] == 2.5) $isActive = true;
                            @endphp
                            
                            {{-- Baris Tabel --}}
                            {{-- Kalau aktif, background dikasih warna tipis banget biar user tau posisinya, tapi tetap rapi --}}
                            <tr class="{{ $isActive ? 'bg-'.$ind['color'].'-50' : 'bg-white' }}">
                                
                                {{-- Kolom 1: Rata-rata Skor --}}
                                <td class="border border-gray-400 px-4 py-2 text-center font-medium text-black">
                                    {{ $ind['range'] }}
                                </td>
                                
                                {{-- Kolom 2: Kategori --}}
                                <td class="border border-gray-400 px-4 py-2 text-black">
                                    <span class="{{ $isActive ? 'font-bold' : '' }}">
                                        {{ $ind['label'] }}
                                        @if($isActive) <i class="fas fa-check text-{{ $ind['color'] }}-600 ml-1"></i> @endif
                                    </span>
                                </td>
                                
                                {{-- Kolom 3: Makna --}}
                                <td class="border border-gray-400 px-4 py-2 text-black">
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