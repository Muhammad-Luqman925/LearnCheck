{{-- resources/views/filament/resources/quiz-session-resource/pages/partials/skor-akumulasi-topik.blade.php --}}

@php
    // ASUMSI: $record (QuizSession model) tersedia di view ini.
    // Kita lakukan semua perhitungan akumulasi di sini.
    
    $answers = $record->answers->load('question.topic');
    $topicScores = collect();
    $grandTotalScore = 0;

    // --- LOGIC AKUMULASI DARI SEMUA JAWABAN (Menggunakan $answers->each) ---
    $answers->each(function ($ans) use (&$topicScores, &$grandTotalScore) {
        $confC = strtolower($ans->confidence_concept ?? '');
        $confR = strtolower($ans->confidence_reason ?? '');
        $isA = $ans->is_correct_answer;
        $isR = $ans->is_correct_reason;
        $topicName = $ans->question->topic->name ?? 'Tidak Ada Topik';

        // 1. Hitung Score (0-3) berdasarkan logic 4-Tier yang ada
        $score = 0;
        if ($isA && $isR) {
            $score = 3; 
        } elseif ($isA xor $isR) {
            $score = 2;
        } elseif (!$isA && !$isR && (in_array($confC, ['ragu','tidak yakin','sama sekali tidak yakin']) || in_array($confR, ['ragu','tidak yakin','sama sekali tidak yakin']))) {
            $score = 1;
        } else {
            $score = 0;
        }
        
        // 2. Akumulasi Skor Global
        $grandTotalScore += $score;

        // 3. Akumulasi Skor Per Topik (Grouping)
        // Kita gunakan .put() untuk mengisi Collection, ini lebih aman daripada array langsung.
        $existing = $topicScores->get($topicName, ['Nama_Topik' => $topicName, 'Skor_Akumulasi' => 0]);
        $existing['Skor_Akumulasi'] += $score;
        $topicScores->put($topicName, $existing);
    });

    // Ubah kembali menjadi array biasa untuk loop di Blade
    $topicScores = $topicScores->values(); 
@endphp


<div class="mt-6">
    <h3 class="text-xl font-semibold text-primary-600 dark:text-primary-400 mb-4 flex items-center gap-2">
        <x-heroicon-o-scale class="w-6 h-6" /> 
        Rangkuman Akumulasi Skor Per Topik
    </h3>

    {{-- Card Filament Utama (Fi-Section) --}}
    <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 overflow-hidden">
        
        {{-- Kontainer Tabel Dibatasi Lebarnya --}}
        <div class="max-w-xl mx-auto overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-white/5 text-gray-900 dark:text-white border-b border-gray-200 dark:border-white/10">
                    <tr>
                        <th class="px-4 py-3 font-semibold w-12 text-center">No</th>
                        <th class="px-4 py-3 font-semibold">Nama Topik</th>
                        <th class="px-4 py-3 font-semibold w-40 text-right">Skor Akumulasi Total</th>
                    </tr>
                </thead>

                {{-- Body Tabel --}}
                <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                    @php $no = 1; @endphp
                    @forelse ($topicScores as $result)
                        <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition">
                            <td class="px-4 py-3 text-center align-middle">{{ $no++ }}</td>
                            <td class="px-4 py-3 align-middle font-medium">{{ $result['Nama_Topik'] }}</td>
                            <td class="px-4 py-3 text-right align-middle">
                                <span class="text-lg font-bold text-primary-600 dark:text-primary-400">
                                    {{ $result['Skor_Akumulasi'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-center text-gray-500 italic">Data skor per topik belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            {{-- Baris Total Skor (Footer) --}}
            <div class="bg-gray-50 dark:bg-white/10 border-t border-gray-200 dark:border-white/10 p-4 flex justify-between items-center text-sm font-bold">
                <div class="text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                    TOTAL SKOR GLOBAL:
                </div>
                <div class="text-2xl font-extrabold text-primary-600 dark:text-primary-400">
                    {{ $grandTotalScore }}
                </div>
            </div>
        </div>
        
    </div>
</div>