<div class="bento-card p-6 space-y-5">
    <div>
        <h3 class="text-base font-bold lc-text-primary">Ringkasan Diagnostik Per Materi</h3>
        <p class="text-xs lc-text-secondary">Analisis butir soal dan umpan balik konseptual untuk masing-masing topik fisika</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        @forelse ($topicResults as $topic)
            @php
                $summaryLower = strtolower($topic['summary'] ?? '');
                $topicBadge = match (true) {
                    str_contains($summaryLower, 'stabil') || str_contains($summaryLower, 'benar') => 'bg-emerald-500/15 text-emerald-500 border-emerald-500/25',
                    str_contains($summaryLower, 'parsial') => 'bg-amber-500/15 text-amber-500 border-amber-500/25',
                    str_contains($summaryLower, 'lemah') => 'bg-orange-500/15 text-orange-500 border-orange-500/25',
                    str_contains($summaryLower, 'kuat') => 'bg-red-500/15 text-red-500 border-red-500/25',
                    default => 'bg-stone-500/15 lc-text-secondary border-stone-500/20',
                };
            @endphp

            <div class="bento-elevated p-5 space-y-4">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <h4 class="font-bold lc-text-primary">{{ $topic['name'] }}</h4>
                        <p class="text-xs lc-text-muted">Rata-rata topik: {{ $topic['average_score'] ?? 0 }} / 3.0</p>
                    </div>
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $topicBadge }}">
                        {{ $topic['summary_status'] ?? $topic['summary'] ?? '-' }}
                    </span>
                </div>

                <div class="overflow-x-auto rounded-xl border lc-border bg-[var(--surface-card)]">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-[var(--surface-elevated)] lc-text-muted uppercase">
                            <tr>
                                <th class="p-2.5 w-10 text-center">No</th>
                                <th class="p-2.5 w-36">Status</th>
                                <th class="p-2.5">Feedback</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y lc-border">
                            @foreach ($topic['details'] ?? [] as $soal)
                                @php
                                    $st = strtolower($soal['status'] ?? '');
                                    $itemBadge = match (true) {
                                        str_contains($st, 'stabil') => 'bg-emerald-500/15 text-emerald-500',
                                        str_contains($st, 'parsial') => 'bg-amber-500/15 text-amber-500',
                                        str_contains($st, 'lemah') => 'bg-orange-500/15 text-orange-500',
                                        str_contains($st, 'kuat') => 'bg-red-500/15 text-red-500',
                                        default => 'bg-stone-500/15 lc-text-secondary',
                                    };
                                @endphp
                                <tr>
                                    <td class="p-2.5 text-center font-bold lc-text-muted">{{ $soal['no'] }}</td>
                                    <td class="p-2.5">
                                        <span class="inline-block px-2 py-0.5 rounded-md font-semibold {{ $itemBadge }}">
                                            {{ $soal['status'] }}
                                        </span>
                                    </td>
                                    <td class="p-2.5 lc-text-secondary leading-relaxed">{{ $soal['feedback'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <p class="text-center lc-text-secondary text-sm col-span-2 py-6">
                Belum ada rincian hasil per topik.
            </p>
        @endforelse
    </div>
</div>
