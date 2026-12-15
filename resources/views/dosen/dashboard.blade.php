@extends('layouts.dosen', ['title' => 'Dashboard', 'header' => 'Dashboard Analitik'])

@section('content')
    {{-- Top Greeting & Actions --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-flame-500">Overview Pengajaran</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold lc-text-primary mt-0.5">
                Selamat datang, {{ auth()->user()->name }}
            </h2>
            <p class="text-sm lc-text-secondary mt-1">
                Pantau bank soal 4-tier, pemetaan miskonsepsi konsep fisika, dan Overall Standing mahasiswa per kuis.
            </p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('dosen.standings.index') }}" class="lc-btn-secondary">
                <span>🏆 Overall Standing</span>
            </a>
            <a href="{{ route('dosen.quizzes.create') }}" class="lc-btn-primary">
                <span>+ Buat Kuis Baru</span>
            </a>
        </div>
    </div>

    {{-- Finovo Bento KPI Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-12 gap-4">
        {{-- 1. Signature Dark Contrast Hero Metric Card + 3D Hologram Core --}}
        <div data-tilt-card class="xl:col-span-5 bento-contrast p-6 flex flex-col justify-between space-y-5 overflow-hidden">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-stone-300">Rata-rata Penguasaan 4-Tier Kelas</span>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-400/25">
                    {{ $stats['completed_sessions'] ?? 0 }} sesi selesai
                </span>
            </div>

            <div class="grid grid-cols-12 items-center gap-2">
                <div class="col-span-8">
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white">{{ number_format($stats['avg_mastery'] ?? 0, 1) }}</span>
                        <span class="text-xl font-bold text-stone-400">%</span>
                    </div>
                    <p class="text-xs text-stone-400 mt-1.5 leading-relaxed">
                        Indeks penguasaan konsep &amp; alasan ilmiah berdasarkan filter aktif saat ini.
                    </p>
                </div>
                <div class="col-span-4 h-24 sm:h-28 relative pointer-events-none">
                    <div data-three-mini-core class="w-full h-full"></div>
                </div>
            </div>

            <div class="flex flex-wrap gap-2 pt-1">
                <a href="{{ route('dosen.quiz-sessions.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-flame-500 text-white hover:bg-flame-600 transition">
                    ↗ Rekap Sesi
                </a>
                <a href="{{ route('dosen.questions.import') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-white/10 text-stone-200 hover:bg-white/15 border border-white/10 transition">
                    + Import Soal
                </a>
            </div>
        </div>

        {{-- 2. Flame Orange Spotlight Card --}}
        <div data-tilt-card class="xl:col-span-3 bento-spotlight p-6 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-stone-900/75">Peserta Aktif</span>
                <span class="px-2 py-0.5 rounded-lg text-[11px] font-extrabold bg-black/15 text-stone-950">
                    {{ $stats['total_quizzes'] }} Kuis
                </span>
            </div>
            <div>
                <p class="text-4xl font-extrabold text-stone-950">{{ $stats['active_students'] }}</p>
                <p class="text-xs font-semibold text-stone-900/80 mt-1">Mahasiswa/siswa pernah mengikuti evaluasi</p>
            </div>
        </div>

        {{-- 3. Bank Soal Metrics --}}
        <div class="xl:col-span-4 grid grid-cols-2 gap-4">
            <a data-tilt-card href="{{ route('dosen.topics.index') }}" class="bento-card p-5 flex flex-col justify-between hover:border-flame-500/40">
                <span class="w-9 h-9 rounded-xl bg-emerald-500/15 text-emerald-500 flex items-center justify-center text-sm font-bold">📚</span>
                <div class="mt-4">
                    <p class="text-xs lc-text-secondary">Topik Aktif</p>
                    <p class="text-3xl font-extrabold lc-text-primary mt-0.5">{{ $stats['active_topics'] }}</p>
                    <p class="text-[11px] text-emerald-500 mt-1">Siap diujikan</p>
                </div>
            </a>

            <a data-tilt-card href="{{ route('dosen.questions.index') }}" class="bento-card p-5 flex flex-col justify-between hover:border-flame-500/40">
                <span class="w-9 h-9 rounded-xl bg-flame-500/15 text-flame-500 flex items-center justify-center text-sm font-bold">❓</span>
                <div class="mt-4">
                    <p class="text-xs lc-text-secondary">Total Butir Soal</p>
                    <p class="text-3xl font-extrabold lc-text-primary mt-0.5">{{ $stats['total_questions'] }}</p>
                    <p class="text-[11px] lc-text-muted mt-1">Format 4-tier</p>
                </div>
            </a>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('dosen.dashboard') }}" class="bento-card p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Institusi / Universitas</label>
                <select name="university" class="lc-input !py-2">
                    <option value="">Semua Institusi</option>
                    @foreach ($universities as $univ)
                        <option value="{{ $univ }}" @selected($filters['university'] === $univ)>{{ $univ }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Jurusan</label>
                <select name="major_id" class="lc-input !py-2">
                    <option value="">Semua Jurusan</option>
                    @foreach ($majors as $major)
                        <option value="{{ $major->id }}" @selected((string)$filters['major_id'] === (string)$major->id)>{{ $major->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Kelas</label>
                <select name="class_id" class="lc-input !py-2">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected((string)$filters['class_id'] === (string)$class->id)>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Kuis</label>
                <select name="quiz_id" class="lc-input !py-2">
                    <option value="">Semua Kuis</option>
                    @foreach ($quizzes as $quiz)
                        <option value="{{ $quiz->id }}" @selected((string)$filters['quiz_id'] === (string)$quiz->id)>{{ $quiz->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="lc-btn-primary flex-1 !py-2">Terapkan</button>
                <a href="{{ route('dosen.dashboard') }}" class="lc-btn-secondary !py-2 !px-3.5">Reset</a>
            </div>
        </div>
    </form>

    {{-- Charts + Top 5 Per-Quiz Standings Bento --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <div class="xl:col-span-6 bento-card p-6">
            <h3 class="text-base font-bold lc-text-primary">Sebaran Kategori Pemahaman 4-Tier</h3>
            <p class="text-xs lc-text-secondary mb-4">Distribusi peserta berdasarkan rata-rata skor diagnostik (0.0–3.0)</p>
            <div id="categoryChart" class="min-h-[300px]"></div>
        </div>

        <div class="xl:col-span-6 bento-card p-6">
            <h3 class="text-base font-bold lc-text-primary">Tingkat Kesulitan Mahasiswa per Topik</h3>
            <p class="text-xs lc-text-secondary mb-4">Persentase jawaban konsep keliru di masing-masing materi</p>
            <div id="difficultyChart" class="min-h-[300px]"></div>
        </div>
    </div>

    {{-- Top 5 Standings Preview for Spotlight Quiz --}}
    @if (!empty($spotlightQuiz))
        <div class="bento-card overflow-hidden">
            <div class="p-5 sm:p-6 border-b lc-border flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-flame-500">Preview Klasemen Per Kuis</span>
                    <h3 class="text-base font-bold lc-text-primary">Top 5 Standing — {{ $spotlightQuiz->title }}</h3>
                </div>
                <a href="{{ route('dosen.standings.index', ['quiz_id' => $spotlightQuiz->id]) }}" class="text-xs font-bold text-flame-500 hover:underline">
                    Buka Klasemen Lengkap & Export →
                </a>
            </div>

            @if (($topStandings ?? collect())->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[var(--surface-elevated)] text-xs uppercase lc-text-muted border-b lc-border">
                            <tr>
                                <th class="px-5 py-3 font-semibold w-20">Rank</th>
                                <th class="px-5 py-3 font-semibold">Mahasiswa</th>
                                <th class="px-5 py-3 font-semibold">NIM & Kelas</th>
                                <th class="px-5 py-3 font-semibold">Kategori</th>
                                <th class="px-5 py-3 font-semibold">Mastery</th>
                                <th class="px-5 py-3 font-semibold text-right">Durasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y lc-border">
                            @foreach ($topStandings as $row)
                                <tr class="hover:bg-[var(--surface-elevated)]/60">
                                    <td class="px-5 py-3.5 font-extrabold text-flame-500">
                                        #{{ $row['rank'] }} @if($row['rank'] === 1) 👑 @endif
                                    </td>
                                    <td class="px-5 py-3.5 font-bold lc-text-primary">{{ $row['name'] }}</td>
                                    <td class="px-5 py-3.5 text-xs lc-text-secondary">
                                        <span class="font-mono lc-text-primary">{{ $row['nim'] }}</span> · {{ $row['class_name'] }}
                                    </td>
                                    <td class="px-5 py-3.5 text-xs font-semibold lc-text-secondary">{{ $row['category'] }}</td>
                                    <td class="px-5 py-3.5 font-extrabold lc-text-primary">{{ $row['mastery_percent'] }}%</td>
                                    <td class="px-5 py-3.5 text-right text-xs lc-text-secondary">{{ $row['duration_formatted'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="p-6 text-sm lc-text-secondary text-center">Belum ada peserta yang menyelesaikan kuis ini.</p>
            @endif
        </div>
    @endif
@endsection

@push('head_scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@endpush

@push('scripts')
    @vite(['resources/js/three-scenes.js'])
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const categoryData = @json(array_values($categoryCounts));
        const topicLabels = @json($topicDifficulty->pluck('topic')->values());
        const topicValues = @json($topicDifficulty->pluck('difficulty')->values());

        let catChart = null;
        let diffChart = null;

        function renderDashboardCharts() {
            const isDark = document.documentElement.classList.contains('dark');
            const labelColor = isDark ? '#A3988E' : '#6E655D';
            const gridColor = isDark ? '#29231E' : '#EAE3DC';

            if (catChart) catChart.destroy();
            if (diffChart) diffChart.destroy();

            catChart = new ApexCharts(document.querySelector('#categoryChart'), {
                chart: {
                    type: 'bar',
                    height: 300,
                    toolbar: { show: false },
                    background: 'transparent',
                    fontFamily: 'Instrument Sans, sans-serif'
                },
                theme: { mode: isDark ? 'dark' : 'light' },
                series: [{ name: 'Jumlah Peserta', data: categoryData }],
                xaxis: {
                    categories: [
                        ['Paham Benar', '(2.5 - 3.0)'],
                        ['Parsial / Transisi', '(1.5 - 2.4)'],
                        ['Miskonsepsi Lemah', '(0.5 - 1.4)'],
                        ['Miskonsepsi Kuat', '(0.0 - 0.4)']
                    ],
                    labels: { style: { colors: labelColor } }
                },
                yaxis: { labels: { style: { colors: labelColor } } },
                grid: { borderColor: gridColor, strokeDashArray: 4 },
                colors: ['#22C55E', '#F59E0B', '#F97316', '#EF4444'],
                plotOptions: { bar: { distributed: true, borderRadius: 8, columnWidth: '46%' } },
                legend: { show: false },
                dataLabels: { enabled: true }
            });
            catChart.render();

            diffChart = new ApexCharts(document.querySelector('#difficultyChart'), {
                chart: {
                    type: 'bar',
                    height: 300,
                    toolbar: { show: false },
                    background: 'transparent',
                    fontFamily: 'Instrument Sans, sans-serif'
                },
                theme: { mode: isDark ? 'dark' : 'light' },
                series: [{ name: 'Jawaban Salah (%)', data: topicValues }],
                xaxis: {
                    categories: topicLabels,
                    labels: { style: { colors: labelColor } }
                },
                yaxis: {
                    max: 100,
                    labels: { style: { colors: labelColor } }
                },
                grid: { borderColor: gridColor, strokeDashArray: 4 },
                colors: ['#FF6B1A'],
                plotOptions: { bar: { borderRadius: 8, columnWidth: '46%' } },
                dataLabels: { enabled: true, formatter: val => val + '%' }
            });
            diffChart.render();
        }

        renderDashboardCharts();
        window.addEventListener('learncheck-theme-changed', renderDashboardCharts);
    });
</script>
@endpush
