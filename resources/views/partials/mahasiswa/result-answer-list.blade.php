{{-- resources/views/partials/mahasiswa/result-answer-list.blade.php --}}
<div class="mt-10 flex justify-center">
    <div class="bg-white shadow rounded-xl p-6 w-full max-w-6xl">
        <h2 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2 flex items-center gap-2">
            <span class="inline-block w-3 h-3 bg-sky-500 rounded-full"></span>
            Detail Jawaban Setiap Soal
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full table-auto text-sm border border-gray-200 rounded-lg">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="w-12 p-2 border text-center">No</th>
                        <th class="w-32 p-2 border">Topik</th>
                        <th class="p-2 border">Pertanyaan</th>
                        <th class="w-40 p-2 border">Jawaban</th>
                        <th class="w-48 p-2 border">Alasan</th>
                        <th class="w-36 p-2 border text-center">Status</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700">
                    @foreach ($answers as $index => $answer)
                        <tr class="hover:bg-gray-50 align-top">
                            <td class="p-2 border text-center">{{ $index + 1 }}</td>

                            <td class="p-2 border text-gray-800">
                                {{ $answer->question->topic->name ?? '-' }}
                            </td>

                            <td class="p-2 border text-gray-800 leading-relaxed">
                                {{ $answer->question->question_text }}
                            </td>

                            <td class="p-2 border leading-relaxed">
                                {{ $answer->selected_answer }}
                            </td>

                            <td class="p-2 border leading-relaxed">
                                {{ $answer->selected_reason }}
                            </td>

                            {{-- Status konsepsi per soal --}}
                            <td class="p-2 border text-center">
                                @php
                                    $label = $answer->score_label ?? '-';
                                    $score = $answer->score_value ?? 0;
                                    $color = match($answer->score_color ?? 'gray') {
                                        'green' => 'bg-green-100 text-green-800',
                                        'emerald' => 'bg-emerald-100 text-emerald-800',
                                        'yellow' => 'bg-yellow-100 text-yellow-800',
                                        'orange' => 'bg-orange-100 text-orange-800',
                                        'red' => 'bg-red-100 text-red-800',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp
                                <span class="px-3 py-1 text-xs font-medium rounded-md {{ $color }}">
                                    {{ $label }} ({{ $score }})
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="text-xs text-gray-500 mt-3 italic">
            * Skor ditentukan berdasarkan kombinasi jawaban, alasan, dan tingkat keyakinan (Tier 1–4).
        </p>

        <div class="mt-6 flex flex-col md:flex-row items-center justify-between gap-3">
            {{-- Tombol Kembali --}}
            <a href="{{ route('mahasiswa.hasil-kuis') }}"
                class="inline-flex items-center gap-2 px-4 py-2 border border-[#2A8E9E] text-[#2A8E9E] font-medium rounded-md hover:bg-[#2A8E9E] hover:text-white transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Riwayat
            </a>

            {{-- Tombol Unduh PDF --}}
                <a href="{{ route('mahasiswa.hasil-kuis.cetak', $session->id) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 px-4 py-[9px] bg-[#2A8E9E] text-white font-medium rounded-md hover:bg-[#237a88] transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4" />
                </svg>
                Unduh Laporan (PDF)
                </a>

        </div>
    </div>
</div>
