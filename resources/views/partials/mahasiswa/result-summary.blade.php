<div class="space-y-4">
    {{-- Top Breadcrumb & Action Bar --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <a href="{{ route('mahasiswa.hasil-kuis') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-flame-500 hover:underline mb-1">
                ← Kembali ke Riwayat Kuis
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold lc-text-primary">
                Hasil — {{ $session->quiz->title ?? 'Kuis Diagnostik' }}
            </h1>
            <p class="text-xs sm:text-sm lc-text-secondary mt-1">
                <strong class="lc-text-primary">{{ $user->name }}</strong> ({{ $user->nim }})
                · {{ $user->university ?? '-' }}
                · {{ $user->major->name ?? '-' }} ({{ $user->class->name ?? '-' }})
                · {{ $session->created_at->format('d M Y, H:i') }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if ($session->quiz_id)
                <a href="{{ route('mahasiswa.standings', ['quiz_id' => $session->quiz_id]) }}" class="lc-btn-secondary !text-xs">
                    <span>🏆 Standing Kuis Ini</span>
                </a>
            @endif
            <a href="{{ route('mahasiswa.hasil-kuis.cetak', $session->id) }}"
               target="_blank" rel="noopener noreferrer"
               class="lc-btn-primary !text-xs">
                <span>Unduh Laporan PDF</span>
            </a>
        </div>
    </div>

    {{-- 4 KPI Summary Cards --}}
    @php
        $masteryPct = $jumlahSoal > 0 ? round(($averageScore / 3.0) * 100, 1) : 0;
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bento-contrast p-5">
            <p class="text-xs text-stone-400">Penguasaan 4-Tier</p>
            <p class="text-3xl font-extrabold text-white mt-1">{{ $masteryPct }}<span class="text-base text-stone-400">%</span></p>
            <p class="text-xs text-flame-300 mt-1">Rata-rata {{ $averageScore }} / 3.00</p>
        </div>

        <div class="bento-card p-5">
            <p class="text-xs lc-text-secondary">Jumlah Pertanyaan</p>
            <p class="text-3xl font-extrabold lc-text-primary mt-1">{{ $jumlahSoal }}</p>
            <p class="text-xs lc-text-muted mt-1">Butir soal adaptif</p>
        </div>

        <div class="bento-card p-5">
            <p class="text-xs lc-text-secondary">Konsep + Alasan Benar</p>
            <p class="text-3xl font-extrabold mt-1">
                <span class="text-emerald-500">{{ $jumlahBenar }}</span>
                <span class="text-lg lc-text-muted">/</span>
                <span class="text-red-500">{{ $totalSalah }}</span>
            </p>
            <p class="text-xs lc-text-muted mt-1">Benar / Perlu penguatan</p>
        </div>

        <div class="bento-card p-5">
            <p class="text-xs lc-text-secondary">Durasi Pengerjaan</p>
            <p class="text-xl sm:text-2xl font-extrabold lc-text-primary mt-1.5">{{ $durasi }}</p>
            <p class="text-xs lc-text-muted mt-1">Waktu penyelesaian</p>
        </div>
    </div>
</div>
