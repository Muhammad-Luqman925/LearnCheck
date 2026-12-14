@extends('layouts.dosen', ['title' => 'Detail Hasil Kuis', 'header' => 'Detail Diagnostik 4-Tier Mahasiswa'])

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('dosen.quiz-sessions.index') }}" class="text-xs font-bold text-flame-500 hover:underline">← Kembali ke Daftar Hasil</a>
    <div class="flex items-center gap-2.5">
        @if ($session->quiz_id)
            <a href="{{ route('dosen.standings.index', ['quiz_id' => $session->quiz_id]) }}" class="lc-btn-secondary !py-1.5 !px-3 !text-xs">
                🏆 Standing Kuis Ini
            </a>
        @endif
        <span class="text-xs lc-text-muted">Sesi #{{ $session->id }} · {{ $session->created_at?->format('d M Y H:i') }}</span>
    </div>
</div>

{{-- Info Mahasiswa & Keputusan Sistem --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <div class="lg:col-span-4 bento-card p-6 space-y-2.5 text-sm">
        <h3 class="font-bold lc-text-primary text-base border-b lc-border pb-2.5">Identitas Peserta</h3>
        <div class="flex justify-between gap-2"><span class="lc-text-muted">Nama</span><span class="font-bold lc-text-primary text-right">{{ $user?->name ?? '-' }}</span></div>
        <div class="flex justify-between gap-2"><span class="lc-text-muted">NIM / NISN</span><span class="font-mono lc-text-primary">{{ $user?->nim ?? '-' }}</span></div>
        <div class="flex justify-between gap-2"><span class="lc-text-muted">Institusi</span><span class="lc-text-secondary text-right">{{ $user?->university ?? '-' }}</span></div>
        <div class="flex justify-between gap-2"><span class="lc-text-muted">Jurusan / Kelas</span><span class="lc-text-secondary text-right">{{ $user?->major?->name ?? '-' }} / {{ $user?->class?->name ?? '-' }}</span></div>
        <div class="flex justify-between gap-2"><span class="lc-text-muted">Kuis</span><span class="font-semibold text-flame-500 text-right">{{ $session->quiz?->title ?? '-' }}</span></div>
        <div class="flex justify-between gap-2"><span class="lc-text-muted">Durasi</span><span class="lc-text-secondary">{{ $durasi }}</span></div>
        <div class="flex justify-between gap-2"><span class="lc-text-muted">Total Soal / Benar</span><span class="lc-text-primary font-semibold">{{ $jumlahSoal }} soal ({{ $jumlahBenar }} benar)</span></div>
    </div>

    @php
        $tw = $finalResult['tailwind'] ?? 'slate';
        $borderColor = match($tw) {
            'green' => 'border-l-emerald-500',
            'yellow' => 'border-l-amber-500',
            'orange' => 'border-l-orange-500',
            'red' => 'border-l-red-500',
            default => 'border-l-flame-500',
        };
        $scoreText = match($tw) {
            'green' => 'text-emerald-500',
            'yellow' => 'text-amber-500',
            'orange' => 'text-orange-500',
            'red' => 'text-red-500',
            default => 'lc-text-primary',
        };
        $masteryPct = $jumlahSoal > 0 ? round(($averageScore / 3.0) * 100, 1) : 0;
    @endphp
    <div class="lg:col-span-8 bento-card border-l-4 {{ $borderColor }} p-6 flex flex-col justify-between space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-flame-500">Keputusan Diagnostik 4-Tier</span>
                <h2 class="text-2xl font-extrabold lc-text-primary mt-1">{{ $finalResult['status'] }}</h2>
                <p class="text-sm lc-text-secondary mt-1">{{ $finalResult['desc'] }}</p>
            </div>
            <div class="sm:text-right shrink-0">
                <div class="text-xs uppercase font-bold lc-text-muted">Rata-rata Skor</div>
                <div class="text-4xl font-extrabold {{ $scoreText }}">{{ $averageScore }}<span class="text-lg lc-text-muted">/3.0</span></div>
                <div class="text-xs lc-text-secondary mt-0.5">Mastery {{ $masteryPct }}% ({{ $totalScore }} / {{ $jumlahSoal * 3 }} poin)</div>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t lc-border text-center">
            @foreach ($patternCounts as $label => $cnt)
                <div class="bento-elevated p-3">
                    <div class="text-xl font-extrabold lc-text-primary">{{ $cnt }}</div>
                    <div class="text-[11px] lc-text-secondary mt-0.5">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Skor Akumulasi & Ringkasan Per Topik --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bento-card p-6">
        <h3 class="font-bold lc-text-primary mb-3">Skor Akumulasi Per Topik</h3>
        <div id="topicScoreChart" class="min-h-[260px]"></div>
    </div>

    <div class="bento-card p-6 space-y-3">
        <h3 class="font-bold lc-text-primary">Ringkasan Per Materi</h3>
        @forelse ($topicResults as $tr)
            <div class="bento-elevated p-4">
                <div class="flex items-center justify-between gap-2">
                    <h4 class="font-bold lc-text-primary text-sm">{{ $tr['name'] }}</h4>
                    <span class="text-xs font-extrabold text-flame-500">Skor: {{ $tr['total_score'] }} (avg {{ $tr['average_score'] }})</span>
                </div>
                <p class="text-xs lc-text-secondary mt-1">{{ $tr['summary'] }}</p>
            </div>
        @empty
            <p class="text-sm lc-text-secondary">Belum ada ringkasan materi.</p>
        @endforelse
    </div>
</div>

{{-- Detail Jawaban --}}
<div class="bento-card overflow-hidden">
    <div class="px-6 py-4 border-b lc-border">
        <h3 class="font-bold lc-text-primary">Detail Jawaban Butir Soal (Tier 1–4)</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[var(--surface-elevated)] border-b lc-border text-xs uppercase lc-text-muted">
                <tr>
                    <th class="px-4 py-3 font-semibold">#</th>
                    <th class="px-4 py-3 font-semibold">Topik & Soal</th>
                    <th class="px-4 py-3 font-semibold">Tier 1 & 2 (Konsep)</th>
                    <th class="px-4 py-3 font-semibold">Tier 3 & 4 (Alasan)</th>
                    <th class="px-4 py-3 font-semibold text-center">Skor</th>
                    <th class="px-4 py-3 font-semibold">Kategori</th>
                </tr>
            </thead>
            <tbody class="divide-y lc-border">
                @foreach ($answers as $i => $ans)
                    @php
                        $cClass = match($ans->score_color) {
                            'green' => 'bg-emerald-500/15 text-emerald-500 border-emerald-500/25',
                            'yellow' => 'bg-amber-500/15 text-amber-500 border-amber-500/25',
                            'orange' => 'bg-orange-500/15 text-orange-500 border-orange-500/25',
                            default => 'bg-red-500/15 text-red-500 border-red-500/25',
                        };
                    @endphp
                    <tr class="hover:bg-[var(--surface-elevated)]/60">
                        <td class="px-4 py-3.5 font-bold lc-text-muted">{{ $i + 1 }}</td>
                        <td class="px-4 py-3.5 max-w-xs">
                            <div class="text-xs font-bold text-flame-500">{{ $ans->question?->topic?->name ?? '-' }} ({{ $ans->question?->difficulty ?? '-' }})</div>
                            <div class="text-xs lc-text-primary mt-0.5">{{ \Illuminate\Support\Str::limit($ans->question?->question_text ?? '-', 110) }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs">
                            <span class="font-bold {{ $ans->is_correct_answer ? 'text-emerald-500' : 'text-red-500' }}">
                                {{ $ans->is_correct_answer ? '✓ Benar' : '✕ Salah' }}
                            </span>
                            <div class="lc-text-muted mt-0.5">{{ $ans->confidence_concept }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs">
                            <span class="font-bold {{ $ans->is_correct_reason ? 'text-emerald-500' : 'text-red-500' }}">
                                {{ $ans->is_correct_reason ? '✓ Benar' : '✕ Salah' }}
                            </span>
                            <div class="lc-text-muted mt-0.5">{{ $ans->confidence_reason }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-center font-extrabold lc-text-primary">{{ $ans->score_value }}</td>
                        <td class="px-4 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $cClass }}">{{ $ans->score_label }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('head_scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rows = @json($topicAccumulatedScores);
        let chart = null;

        function renderTopicChart() {
            const isDark = document.documentElement.classList.contains('dark');
            const labelColor = isDark ? '#A3988E' : '#6E655D';
            const gridColor = isDark ? '#29231E' : '#EAE3DC';

            if (chart) chart.destroy();

            chart = new ApexCharts(document.querySelector('#topicScoreChart'), {
                chart: {
                    type: 'bar',
                    height: 260,
                    toolbar: { show: false },
                    background: 'transparent',
                    fontFamily: 'Instrument Sans, sans-serif'
                },
                theme: { mode: isDark ? 'dark' : 'light' },
                series: [{ name: 'Skor Akumulasi', data: rows.map(r => r.Skor_Akumulasi) }],
                xaxis: { categories: rows.map(r => r.Nama_Topik), labels: { style: { colors: labelColor } } },
                yaxis: { labels: { style: { colors: labelColor } } },
                grid: { borderColor: gridColor, strokeDashArray: 4 },
                colors: ['#FF6B1A'],
                plotOptions: { bar: { borderRadius: 8, columnWidth: '45%' } },
                dataLabels: { enabled: true }
            });
            chart.render();
        }

        renderTopicChart();
        window.addEventListener('learncheck-theme-changed', renderTopicChart);
    });
</script>
@endpush
