@php
    $grandTotalScore = collect($topicAccumulatedScores)->sum('Skor_Akumulasi');
@endphp

<div class="bento-card p-6 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h3 class="text-base font-bold lc-text-primary">Rangkuman Akumulasi Skor Per Topik</h3>
            <p class="text-xs lc-text-secondary">Total poin diagnostik yang terkumpul pada setiap topik materi</p>
        </div>
        <div class="px-3.5 py-1.5 rounded-xl bg-flame-500/15 text-flame-500 text-xs font-extrabold self-start sm:self-auto">
            Total Skor Global: {{ $grandTotalScore }} Poin
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border lc-border">
        <table class="w-full text-sm text-left">
            <thead class="bg-[var(--surface-elevated)] text-xs uppercase lc-text-muted">
                <tr>
                    <th class="px-5 py-3 font-semibold w-16">No</th>
                    <th class="px-5 py-3 font-semibold">Nama Topik Materi</th>
                    <th class="px-5 py-3 font-semibold text-right">Skor Akumulasi</th>
                </tr>
            </thead>
            <tbody class="divide-y lc-border">
                @forelse ($topicAccumulatedScores as $idx => $result)
                    <tr class="hover:bg-[var(--surface-elevated)]/60">
                        <td class="px-5 py-3.5 lc-text-muted font-semibold">{{ $idx + 1 }}</td>
                        <td class="px-5 py-3.5 font-semibold lc-text-primary">{{ $result['Nama_Topik'] }}</td>
                        <td class="px-5 py-3.5 text-right font-extrabold text-flame-500">{{ $result['Skor_Akumulasi'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-5 py-6 text-center lc-text-secondary">Belum ada skor topik.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
