<div class="bento-card p-6 space-y-5">
    <div>
        <h2 class="text-base font-bold lc-text-primary">Detail Jawaban Setiap Butir Soal (Tier 1–4)</h2>
        <p class="text-xs lc-text-secondary">Rekam lengkap pilihan konsep, alasan penalaran, dan skor diagnostik per soal</p>
    </div>

    <div class="overflow-x-auto rounded-xl border lc-border">
        <table class="min-w-full text-xs sm:text-sm text-left">
            <thead class="bg-[var(--surface-elevated)] text-xs uppercase lc-text-muted">
                <tr>
                    <th class="w-12 p-3.5 text-center font-semibold">No</th>
                    <th class="w-36 p-3.5 font-semibold">Topik</th>
                    <th class="p-3.5 font-semibold">Pertanyaan</th>
                    <th class="w-48 p-3.5 font-semibold">Jawaban & Keyakinan</th>
                    <th class="w-52 p-3.5 font-semibold">Alasan & Keyakinan</th>
                    <th class="w-40 p-3.5 text-center font-semibold">Skor 4-Tier</th>
                </tr>
            </thead>

            <tbody class="divide-y lc-border">
                @foreach ($answers as $index => $answer)
                    @php
                        $label = $answer->score_label ?? '-';
                        $score = $answer->score_value ?? 0;
                        $badge = match($answer->score_color ?? 'gray') {
                            'green', 'emerald' => 'bg-emerald-500/15 text-emerald-500 border-emerald-500/25',
                            'yellow' => 'bg-amber-500/15 text-amber-500 border-amber-500/25',
                            'orange' => 'bg-orange-500/15 text-orange-500 border-orange-500/25',
                            'red' => 'bg-red-500/15 text-red-500 border-red-500/25',
                            default => 'bg-stone-500/15 lc-text-secondary border-stone-500/20',
                        };
                    @endphp
                    <tr class="hover:bg-[var(--surface-elevated)]/60 align-top">
                        <td class="p-3.5 text-center font-bold lc-text-muted">{{ $index + 1 }}</td>
                        <td class="p-3.5 font-semibold lc-text-primary">{{ $answer->question->topic->name ?? '-' }}</td>
                        <td class="p-3.5 lc-text-primary leading-relaxed">{{ $answer->question->question_text ?? '-' }}</td>
                        <td class="p-3.5 leading-relaxed">
                            <p class="lc-text-primary font-medium">{{ $answer->selected_answer }}</p>
                            <p class="text-[11px] lc-text-muted mt-1">Tier 2: {{ $answer->confidence_concept }}</p>
                        </td>
                        <td class="p-3.5 leading-relaxed">
                            <p class="lc-text-primary font-medium">{{ $answer->selected_reason }}</p>
                            <p class="text-[11px] lc-text-muted mt-1">Tier 4: {{ $answer->confidence_reason }}</p>
                        </td>
                        <td class="p-3.5 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-full border {{ $badge }}">
                                {{ $label }} ({{ $score }})
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
        <a href="{{ route('mahasiswa.hasil-kuis') }}" class="lc-btn-secondary">
            <span>← Kembali ke Riwayat</span>
        </a>
        <a href="{{ route('mahasiswa.hasil-kuis.cetak', $session->id) }}"
           target="_blank" rel="noopener noreferrer"
           class="lc-btn-primary">
            <span>Unduh Laporan Diagnostik (PDF)</span>
        </a>
    </div>
</div>
