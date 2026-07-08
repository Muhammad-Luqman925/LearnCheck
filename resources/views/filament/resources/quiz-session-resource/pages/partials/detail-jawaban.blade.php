{{-- resources/views/filament/resources/quiz-session-resource/pages/partials/detail-jawaban.blade.php --}}

<div class="mt-6">
    <h3 class="text-xl font-semibold text-primary-600 dark:text-primary-400 mb-4 flex items-center gap-2">
        <x-heroicon-o-list-bullet class="w-6 h-6" />
        Detail Jawaban Setiap Soal
    </h3>

    <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                {{-- Header Tabel --}}
                <thead class="bg-gray-50 dark:bg-white/5 text-gray-900 dark:text-white border-b border-gray-200 dark:border-white/10">
                    <tr>
                        <th class="px-4 py-3 font-semibold w-12 text-center">No</th>
                        <th class="px-4 py-3 font-semibold w-1/6">Topik</th>
                        <th class="px-4 py-3 font-semibold w-1/4">Pertanyaan</th>
                        <th class="px-4 py-3 font-semibold">Jawaban</th>
                        <th class="px-4 py-3 font-semibold">Alasan</th>
                        {{-- 🔥 PERBAIKAN: Menambah lebar kolom Status --}}
                        <th class="px-4 py-3 font-semibold w-1/5 text-center">Status</th> 
                    </tr>
                </thead>

                {{-- Body Tabel --}}
                <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                    @foreach ($record->answers as $index => $ans)
                        @php
                            // LOGIKA DIAGNOSTIK 4-TIER (Sama persis dengan Mahasiswa)
                            $confC = strtolower($ans->confidence_concept);
                            $confR = strtolower($ans->confidence_reason);
                            $isA = $ans->is_correct_answer;
                            $isR = $ans->is_correct_reason;

                            // Default Value
                            $statusLabel = '';
                            $score = 0;
                            $color = 'gray';

                            if ($isA && $isR) {
                                $score = 3;
                                $color = 'success'; // Hijau
                                if (in_array($confC, ['yakin','sangat yakin']) && in_array($confR, ['yakin','sangat yakin'])) {
                                    $statusLabel = 'Paham Stabil';
                                } else {
                                    $statusLabel = 'Paham Belum Mantap';
                                }
                            } elseif ($isA xor $isR) {
                                $score = 2;
                                $statusLabel = 'Error / Lucky Guess';
                                $color = 'warning'; // Kuning
                            } elseif (!$isA && !$isR && (in_array($confC, ['ragu','tidak yakin','sama sekali tidak yakin']) || in_array($confR, ['ragu','tidak yakin','sama sekali tidak yakin']))) {
                                $score = 1;
                                $statusLabel = 'Miskonsepsi Lemah';
                                $color = 'orange'; // Oranye (di Filament biasanya map ke warning/danger tergantung tema)
                            } else {
                                $score = 0;
                                $statusLabel = 'Miskonsepsi Kuat / Tidak Tahu';
                                $color = 'danger'; // Merah
                            }
                        @endphp

                        <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition">
                            {{-- No --}}
                            <td class="px-4 py-3 text-center text-gray-500 dark:text-gray-400 align-top">
                                {{ $index + 1 }}
                            </td>

                            {{-- Topik --}}
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300 align-top font-medium">
                                {{ $ans->question->topic->name ?? '-' }}
                            </td>

                            {{-- Pertanyaan --}}
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300 align-top">
                                {{ $ans->question->question_text }}
                            </td>

                            {{-- Jawaban User --}}
                            <td class="px-4 py-3 align-top">
                                <div class="flex flex-col gap-1">
                                    <span class="{{ $isA ? 'text-green-600 dark:text-green-400 font-medium' : 'text-red-600 dark:text-red-400' }}">
                                        {{ $ans->selected_answer }}
                                    </span>
                                    {{-- Kunci Jawaban (Opsional: Muncul kalau salah) --}}
                                    @if(!$isA)
                                        <span class="text-xs text-gray-400">
                                            (Kunci: {{ $ans->question->correct_answer }})
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- Alasan User --}}
                            <td class="px-4 py-3 align-top">
                                <div class="flex flex-col gap-1">
                                    <span class="{{ $isR ? 'text-green-600 dark:text-green-400 font-medium' : 'text-red-600 dark:text-red-400' }}">
                                        {{ $ans->selected_reason }}
                                    </span>
                                </div>
                            </td>

                            {{-- Status & Skor --}}
                                <td class="px-4 py-3 align-top text-center">
                                    <x-filament::badge :color="$color" class="justify-center whitespace-normal"> {{-- 🔥 whitespace-normal agar teks bisa wrap --}}
                                        {{-- 🔥 Menggabungkan Skor di dalam Badge --}}
                                        <span class="font-bold mr-1">({{ $score }})</span> {{ $statusLabel }}
                                    </x-filament::badge>
                                    
                                    {{-- Keyakinan kecil di bawah badge --}}
                                    <div class="mt-1 text-[10px] text-gray-400">
                                        Keyakinan: {{ $ans->confidence_concept }} / {{ $ans->confidence_reason }}
                                    </div>
                                </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-2 text-right text-xs text-gray-400 italic">
        * Skor (0-3) ditentukan kombinasi jawaban, alasan, & keyakinan.
    </div>
</div>