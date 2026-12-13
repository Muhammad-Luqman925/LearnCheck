@php
    $decisionMeta = match($finalResult['color'] ?? 'gray') {
        'success' => ['badge' => 'bg-emerald-500/15 text-emerald-500 border-emerald-500/30', 'accent' => 'text-emerald-500', 'bar' => 'border-l-emerald-500'],
        'warning' => ['badge' => 'bg-amber-500/15 text-amber-500 border-amber-500/30', 'accent' => 'text-amber-500', 'bar' => 'border-l-amber-500'],
        'orange'  => ['badge' => 'bg-orange-500/15 text-orange-500 border-orange-500/30', 'accent' => 'text-orange-500', 'bar' => 'border-l-orange-500'],
        'danger'  => ['badge' => 'bg-red-500/15 text-red-500 border-red-500/30', 'accent' => 'text-red-500', 'bar' => 'border-l-red-500'],
        default   => ['badge' => 'bg-stone-500/15 lc-text-secondary border-stone-500/30', 'accent' => 'lc-text-primary', 'bar' => 'border-l-flame-500'],
    };

    $totalScoreObtained = $answers->sum('score_value');

    $indicators = [
        ['range' => '2.5 – 3.0', 'min' => 2.5, 'max' => 3.0, 'label' => 'Paham Benar', 'desc' => 'Jawaban dan alasan konsisten dengan keyakinan tinggi', 'rowClass' => 'bg-emerald-500/10 text-emerald-500'],
        ['range' => '1.5 – 2.4', 'min' => 1.5, 'max' => 2.49, 'label' => 'Parsial / Transisi', 'desc' => 'Konsep mulai benar namun keyakinan atau alasan belum stabil', 'rowClass' => 'bg-amber-500/10 text-amber-500'],
        ['range' => '0.5 – 1.4', 'min' => 0.5, 'max' => 1.49, 'label' => 'Miskonsepsi Lemah', 'desc' => 'Salah konsep tetapi masih ragu terhadap pilihannya', 'rowClass' => 'bg-orange-500/10 text-orange-500'],
        ['range' => '0.0 – 0.4', 'min' => 0.0, 'max' => 0.49, 'label' => 'Miskonsepsi Kuat', 'desc' => 'Salah konsep disertai keyakinan tinggi (perlu remediasi)', 'rowClass' => 'bg-red-500/10 text-red-500'],
    ];
@endphp

<div class="space-y-4">
    {{-- Keputusan Sistem --}}
    <div class="bento-card p-6 border-l-4 {{ $decisionMeta['bar'] }} flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1.5">
            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-bold uppercase rounded-full border {{ $decisionMeta['badge'] }}">
                Keputusan Diagnostik 4-Tier
            </span>
            <h2 class="text-2xl font-extrabold lc-text-primary">{{ $finalResult['status'] }}</h2>
            <p class="text-sm lc-text-secondary">"{{ $finalResult['desc'] }}"</p>
        </div>

        <div class="md:text-right shrink-0">
            <p class="text-xs uppercase tracking-wider font-bold lc-text-muted">Rata-rata Skor</p>
            <p class="text-4xl font-extrabold {{ $decisionMeta['accent'] }}">
                {{ $averageScore }}<span class="text-base lc-text-muted font-semibold"> / 3.0</span>
            </p>
        </div>
    </div>

    {{-- Proses Hitung & Tabel Indikator --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="lg:col-span-5 bento-card p-6 flex flex-col justify-between space-y-6">
            <div>
                <h3 class="text-base font-bold lc-text-primary">Proses Perhitungan Skor</h3>
                <p class="text-xs lc-text-secondary">Rata-rata poin diagnostik 4-tier (skala 0–3 per butir soal)</p>
            </div>

            <div class="bento-elevated p-5 space-y-5">
                <div class="flex items-center justify-center text-xs lc-text-secondary">
                    <div class="flex flex-col items-center">
                        <span class="font-bold lc-text-primary">Total Poin 4-Tier</span>
                        <div class="w-28 h-px bg-[var(--text-muted)] my-1.5"></div>
                        <span class="font-bold lc-text-primary">Jumlah Soal</span>
                    </div>
                    <span class="mx-4 text-base font-bold lc-text-primary">=</span>
                    <span class="font-bold lc-text-primary">Rata-rata Skor</span>
                </div>

                <div class="flex items-center justify-center pt-2 border-t lc-border">
                    <div class="flex flex-col items-center text-lg font-extrabold lc-text-primary">
                        <span>{{ $totalScoreObtained }}</span>
                        <div class="w-16 h-0.5 bg-[var(--text-primary)] my-1"></div>
                        <span>{{ $jumlahSoal }}</span>
                    </div>
                    <span class="mx-4 text-xl font-bold lc-text-secondary">=</span>
                    <span class="text-4xl font-extrabold {{ $decisionMeta['accent'] }}">{{ $averageScore }}</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 bento-card p-6 space-y-4">
            <div>
                <h3 class="text-base font-bold lc-text-primary">Tabel Indikator Konsepsi 4-Tier</h3>
                <p class="text-xs lc-text-secondary">Baris bertanda centang merupakan posisi profil pemahaman Anda saat ini</p>
            </div>

            <div class="overflow-x-auto rounded-xl border lc-border">
                <table class="w-full text-xs sm:text-sm text-left">
                    <thead class="bg-[var(--surface-elevated)] lc-text-muted text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-semibold text-center">Rentang (0–3)</th>
                            <th class="px-4 py-3 font-semibold">Kategori Konsepsi</th>
                            <th class="px-4 py-3 font-semibold">Makna Diagnostik</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y lc-border">
                        @foreach($indicators as $ind)
                            @php
                                $isActive = ($averageScore >= $ind['min'] && $averageScore <= $ind['max'])
                                    || ($averageScore == 3.0 && $ind['min'] == 2.5);
                            @endphp
                            <tr class="{{ $isActive ? $ind['rowClass'] : '' }}">
                                <td class="px-4 py-3 text-center font-bold whitespace-nowrap">{{ $ind['range'] }}</td>
                                <td class="px-4 py-3 font-semibold whitespace-nowrap">
                                    {{ $ind['label'] }}
                                    @if($isActive) <span class="ml-1">✓</span> @endif
                                </td>
                                <td class="px-4 py-3 {{ $isActive ? 'font-medium' : 'lc-text-secondary' }}">{{ $ind['desc'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
