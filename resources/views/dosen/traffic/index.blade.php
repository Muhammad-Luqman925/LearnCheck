@extends('layouts.dosen', [
    'title' => 'Analisis Trafik Web',
    'header' => 'Analisis Trafik & Performa Sistem',
    'breadcrumbs' => [
        ['label' => 'Sistem & Monitoring'],
        ['label' => 'Analisis Trafik'],
    ],
])

@section('content')
    @if ($tableMissing ?? false)
        <div class="rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-500 px-4 py-3 text-sm font-medium">
            Tabel <code class="font-mono">traffic_logs</code> belum tersedia di database. Silakan jalankan <code class="font-mono">php artisan migrate</code> untuk mulai merekam trafik.
        </div>
    @endif

    {{-- Header Filter & Aksi --}}
    <div class="bento-card p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2.5">
            <div class="inline-flex rounded-xl border lc-border bg-[var(--surface-elevated)] p-1">
                @foreach (['24h' => '24 Jam', '7d' => '7 Hari', '30d' => '30 Hari'] as $key => $label)
                    <a href="{{ route('dosen.traffic.index', ['range' => $key, 'role' => $roleFilter]) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $range === $key ? 'bg-flame-500 text-white shadow-sm' : 'lc-text-secondary hover:lc-text-primary' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <select name="role" onchange="this.form.submit()" class="lc-input w-44 !py-2">
                <option value="all" @selected($roleFilter === 'all')>Semua Pengunjung</option>
                <option value="guest" @selected($roleFilter === 'guest')>Guest (Publik)</option>
                <option value="mahasiswa" @selected($roleFilter === 'mahasiswa')>Mahasiswa</option>
                <option value="dosen" @selected($roleFilter === 'dosen')>Dosen</option>
                <option value="admin" @selected($roleFilter === 'admin')>Admin</option>
            </select>
            <input type="hidden" name="range" value="{{ $range }}">
        </form>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('dosen.traffic.export', ['range' => $range]) }}" class="lc-btn-secondary !py-2 !text-xs">
                Export CSV
            </a>
            <form method="POST" action="{{ route('dosen.traffic.prune') }}"
                  onsubmit="return confirm('Hapus log trafik yang lebih dari 30 hari?')">
                @csrf @method('DELETE')
                <button type="submit" class="lc-btn-secondary !py-2 !text-xs text-red-500 hover:border-red-500/40">
                    Bersihkan Log &gt;30 Hari
                </button>
            </form>
        </div>
    </div>

    {{-- KPI Bento Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <div class="bento-contrast p-5">
            <p class="text-xs text-stone-400 uppercase font-bold tracking-wider">Total Request (Hits)</p>
            <p class="text-3xl font-extrabold text-white mt-1">{{ number_format($totalHits) }}</p>
            <p class="text-xs text-flame-400 mt-1">Periode {{ $range === '24h' ? '24 jam terakhir' : ($range === '30d' ? '30 hari' : '7 hari') }}</p>
        </div>

        <div class="bento-card p-5">
            <p class="text-xs lc-text-muted uppercase font-bold tracking-wider">Pengunjung Unik</p>
            <p class="text-3xl font-extrabold lc-text-primary mt-1">{{ number_format($uniqueVisitors) }}</p>
            <p class="text-xs lc-text-secondary mt-1">Akun &amp; IP unik</p>
        </div>

        <div class="bento-card p-5">
            <p class="text-xs lc-text-muted uppercase font-bold tracking-wider">Rata-rata Respon</p>
            <p class="text-3xl font-extrabold text-emerald-500 mt-1">{{ $avgResponseMs }} <span class="text-base font-bold lc-text-muted">ms</span></p>
            <p class="text-xs lc-text-secondary mt-1">Kecepatan server</p>
        </div>

        <div class="bento-card p-5">
            <p class="text-xs lc-text-muted uppercase font-bold tracking-wider">Error Rate (4xx/5xx)</p>
            <p class="text-3xl font-extrabold {{ $errorRate > 5 ? 'text-red-500' : 'lc-text-primary' }} mt-1">{{ $errorRate }}%</p>
            <p class="text-xs lc-text-secondary mt-1">{{ $errorHits }} request gagal</p>
        </div>

        <div class="bento-card p-5">
            <p class="text-xs lc-text-muted uppercase font-bold tracking-wider">Sesi Kuis Live</p>
            <p class="text-3xl font-extrabold text-flame-500 mt-1">{{ $liveQuizSessions }}</p>
            <p class="text-xs lc-text-secondary mt-1">Sedang berlangsung saat ini</p>
        </div>
    </div>

    {{-- Charts Grid --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
        <div class="xl:col-span-8 bento-card p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold lc-text-primary">Tren Kunjungan Web</h3>
                    <p class="text-xs lc-text-secondary">Volume request per {{ $range === '24h' ? 'jam' : 'hari' }}</p>
                </div>
            </div>
            <div id="trafficTimelineChart" class="min-h-[290px]"></div>
        </div>

        <div class="xl:col-span-4 bento-card p-6 flex flex-col justify-between space-y-5">
            <div>
                <h3 class="text-base font-bold lc-text-primary">Sebaran Role &amp; Perangkat</h3>
                <p class="text-xs lc-text-secondary mb-3">Proporsi trafik berdasarkan tipe pengguna</p>
                <div id="trafficRoleChart" class="min-h-[210px]"></div>
            </div>

            <div class="grid grid-cols-2 gap-2.5 pt-3 border-t lc-border text-xs">
                @foreach ($deviceBreakdown as $dev => $cnt)
                    <div class="bento-elevated px-3 py-2 rounded-xl flex items-center justify-between">
                        <span class="lc-text-secondary font-medium">{{ $dev }}</span>
                        <span class="font-extrabold lc-text-primary">{{ number_format($cnt) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Top Pages & Recent Logs --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
        <div class="xl:col-span-5 bento-card overflow-hidden">
            <div class="p-5 border-b lc-border">
                <h3 class="text-base font-bold lc-text-primary">Top 10 Halaman Terpopuler</h3>
                <p class="text-xs lc-text-secondary">Endpoint dengan jumlah akses tertinggi</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[var(--surface-elevated)] border-b lc-border text-xs uppercase lc-text-muted">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Path</th>
                            <th class="px-4 py-3 font-semibold text-right">Hits</th>
                            <th class="px-4 py-3 font-semibold text-right">Avg ms</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y lc-border">
                        @forelse ($topPages as $page)
                            <tr class="hover:bg-[var(--surface-elevated)]/60">
                                <td class="px-4 py-3 font-mono text-xs lc-text-primary truncate max-w-[200px]" title="{{ $page->path }}">{{ $page->path }}</td>
                                <td class="px-4 py-3 text-right font-bold lc-text-primary">{{ number_format($page->hits) }}</td>
                                <td class="px-4 py-3 text-right text-xs lc-text-secondary">{{ round($page->avg_ms) }} ms</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-8 text-center text-xs lc-text-secondary">Belum ada data trafik.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="xl:col-span-7 bento-card overflow-hidden">
            <div class="p-5 border-b lc-border">
                <h3 class="text-base font-bold lc-text-primary">Log Aktivitas Terbaru</h3>
                <p class="text-xs lc-text-secondary">15 request terakhir yang tercatat oleh sistem</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[var(--surface-elevated)] border-b lc-border text-xs uppercase lc-text-muted">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Waktu</th>
                            <th class="px-4 py-3 font-semibold">Pengguna</th>
                            <th class="px-4 py-3 font-semibold">Endpoint</th>
                            <th class="px-4 py-3 font-semibold text-center">Status</th>
                            <th class="px-4 py-3 font-semibold text-right">Respon</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y lc-border">
                        @forelse ($recentLogs as $log)
                            <tr class="hover:bg-[var(--surface-elevated)]/60">
                                <td class="px-4 py-3 text-xs lc-text-muted whitespace-nowrap">{{ $log->created_at?->format('d M H:i:s') }}</td>
                                <td class="px-4 py-3">
                                    <div class="text-xs font-bold lc-text-primary">{{ $log->user?->name ?? 'Guest' }}</div>
                                    <div class="text-[11px] lc-text-muted uppercase">{{ $log->role }} &middot; {{ $log->device_type }}</div>
                                </td>
                                <td class="px-4 py-3 font-mono text-xs lc-text-secondary truncate max-w-[190px]" title="{{ $log->path }}">
                                    <span class="font-bold text-flame-500">{{ $log->method }}</span> {{ $log->path }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $log->status_code >= 400 ? 'bg-red-500/15 text-red-500' : 'bg-emerald-500/15 text-emerald-500' }}">
                                        {{ $log->status_code }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right text-xs lc-text-secondary whitespace-nowrap">{{ $log->response_time_ms }} ms</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-xs lc-text-secondary">Belum ada aktivitas tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('head_scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const timelineLabels = @json($timelineLabels);
        const timelineSeries = @json($timelineSeries);
        const roleLabels = @json(array_keys($roleBreakdown));
        const roleSeries = @json(array_values($roleBreakdown));

        let lineChart = null;
        let donutChart = null;

        function renderTrafficCharts() {
            const isDark = document.documentElement.classList.contains('dark');
            const labelColor = isDark ? '#A3988E' : '#6E655D';
            const gridColor = isDark ? '#29231E' : '#EAE3DC';

            if (lineChart) lineChart.destroy();
            if (donutChart) donutChart.destroy();

            lineChart = new ApexCharts(document.querySelector('#trafficTimelineChart'), {
                chart: {
                    type: 'area',
                    height: 290,
                    toolbar: { show: false },
                    background: 'transparent',
                    fontFamily: 'Instrument Sans, sans-serif'
                },
                theme: { mode: isDark ? 'dark' : 'light' },
                series: [{ name: 'Hits', data: timelineSeries }],
                xaxis: { categories: timelineLabels, labels: { style: { colors: labelColor } } },
                yaxis: { labels: { style: { colors: labelColor } } },
                grid: { borderColor: gridColor, strokeDashArray: 4 },
                colors: ['#FF6B1A'],
                stroke: { curve: 'smooth', width: 2.5 },
                fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                dataLabels: { enabled: false }
            });
            lineChart.render();

            donutChart = new ApexCharts(document.querySelector('#trafficRoleChart'), {
                chart: {
                    type: 'donut',
                    height: 210,
                    background: 'transparent',
                    fontFamily: 'Instrument Sans, sans-serif'
                },
                theme: { mode: isDark ? 'dark' : 'light' },
                series: roleSeries,
                labels: roleLabels,
                colors: ['#A3988E', '#22C55E', '#38BDF8', '#FF6B1A'],
                legend: { position: 'bottom', labels: { colors: labelColor } },
                dataLabels: { enabled: false }
            });
            donutChart.render();
        }

        renderTrafficCharts();
        window.addEventListener('learncheck-theme-changed', renderTrafficCharts);
    });
</script>
@endpush
