{{-- resources/views/filament/resources/quiz-session-resource/pages/partials/ringkasan-materi.blade.php --}}

<div class="mt-6">
    <h3 class="text-xl font-semibold text-primary-600 dark:text-primary-400 mb-6 flex items-center gap-2">
        <x-heroicon-o-chart-bar class="w-6 h-6" />
        Ringkasan Detail Pemahaman Per Materi
    </h3>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        @foreach ($record->quiz->topics as $topic)
            @php
                // 1. Ambil jawaban khusus topik ini
                // Kita eager load 'question' biar query gak berat
                $topicAnswers = $record->answers
                    ->where('question.topic_id', $topic->id)
                    ->values(); // Reset keys biar enak di-loop

                if ($topicAnswers->isEmpty()) continue;

                // 2. Variable penampung analisis
                $details = [];
                $statusCounts = [];

                // 3. LOGIKA DIAGNOSTIK (Copy dari Logic Mahasiswa)
                foreach ($topicAnswers as $index => $ans) {
                    $confC = strtolower($ans->confidence_concept);
                    $confR = strtolower($ans->confidence_reason);
                    $isA = $ans->is_correct_answer;
                    $isR = $ans->is_correct_reason;

                    // Tentukan Label & Warna
                    if ($isA && $isR) {
                        $label = (in_array($confC, ['yakin','sangat yakin']) && in_array($confR, ['yakin','sangat yakin']))
                            ? 'Paham Stabil' : 'Paham Belum Mantap';
                        $color = 'success'; // Hijau
                    } elseif ($isA xor $isR) {
                        $label = 'Error / Lucky Guess';
                        $color = 'warning'; // Kuning
                    } elseif (!$isA && !$isR && (in_array($confC, ['ragu','tidak yakin','sama sekali tidak yakin']) || in_array($confR, ['ragu','tidak yakin','sama sekali tidak yakin']))) {
                        $label = 'Miskonsepsi Lemah';
                        $color = 'orange'; // Oranye
                    } else {
                        $label = 'Miskonsepsi Kuat / Tidak Tahu';
                        $color = 'danger'; // Merah
                    }

                    // Tentukan Feedback Text
                    $feedback = match($label) {
                        'Paham Stabil' => 'Pemahaman sangat baik. Jawaban & alasan konsisten yakin.',
                        'Paham Belum Mantap' => 'Konsep benar tapi keyakinan masih rendah.',
                        'Error / Lucky Guess' => 'Jawaban & alasan tidak konsisten, kemungkinan tebak.',
                        'Miskonsepsi Lemah' => 'Masih ragu konsep, perlu latihan tambahan.',
                        'Miskonsepsi Kuat / Tidak Tahu' => 'Salah konsep dengan keyakinan tinggi, perlu remediasi.',
                        default => '-'
                    };

                    // Simpan ke array untuk ditampilkan di tabel
                    $details[] = [
                        'no' => $index + 1,
                        'status' => $label,
                        'color' => $color,
                        'feedback' => $feedback
                    ];

                    // Hitung dominasi
                    if (!isset($statusCounts[$label])) $statusCounts[$label] = 0;
                    $statusCounts[$label]++;
                }

                // 4. Cari Status Dominan
                arsort($statusCounts);
                $dominantLabel = array_key_first($statusCounts);
                $dominantCount = $statusCounts[$dominantLabel];
                $totalSoal = count($details);

                // Warna Header Card berdasarkan Dominan
                $headerColor = match(true) {
                    str_contains($dominantLabel, 'Paham') => 'success',
                    str_contains($dominantLabel, 'Error') => 'warning',
                    str_contains($dominantLabel, 'Lemah') => 'orange',
                    default => 'danger'
                };
            @endphp

            {{-- UI CARD (Mirip Mahasiswa tapi style Filament) --}}
            <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 overflow-hidden flex flex-col h-full">
                
                {{-- Header Card --}}
                <div class="px-6 py-4 border-b border-gray-200 dark:border-white/10 bg-gray-50 dark:bg-white/5 flex justify-between items-start gap-4">
                    <div>
                        <h4 class="font-bold text-lg text-gray-950 dark:text-white">{{ $topic->name }}</h4>
                    </div>
                    <x-filament::badge :color="$headerColor">
                        Dominan: {{ $dominantLabel }}
                    </x-filament::badge>
                </div>

                {{-- Body: Tabel --}}
                <div class="p-0 flex-grow">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50 dark:bg-white/5 text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-white/10">
                                <tr>
                                    <th class="px-4 py-3 font-medium w-12 text-center">No</th>
                                    <th class="px-4 py-3 font-medium w-1/3">Status</th>
                                    <th class="px-4 py-3 font-medium">Feedback</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                                @foreach ($details as $row)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition">
                                        <td class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">
                                            {{ $row['no'] }}
                                        </td>
                                        <td class="px-4 py-3">
                                            {{-- Badge Status --}}
                                            <x-filament::badge :color="$row['color']">
                                                {{ $row['status'] }}
                                            </x-filament::badge>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300 text-xs leading-relaxed">
                                            {{ $row['feedback'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Footer Kecil --}}
                <div class="px-4 py-2 bg-gray-50 dark:bg-white/5 border-t border-gray-200 dark:border-white/10 text-xs text-gray-500 dark:text-gray-400 text-center italic">
                    {{ $dominantLabel }} ({{ $dominantCount }} dari {{ $totalSoal }} soal)
                </div>
            </div>
        @endforeach
    </div>
    
    <div class="mt-4 text-center text-xs text-gray-400 italic">
        * Analisis diagnostik 4-tier otomatis berdasarkan jawaban mahasiswa.
    </div>
</div>