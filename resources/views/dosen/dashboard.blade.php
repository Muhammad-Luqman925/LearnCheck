@extends('layouts.dosen', ['title' => 'Dashboard', 'header' => 'Dashboard Analitik'])

@section('content')
    {{-- Welcome Banner --}}
    <div class="bg-gradient-to-r from-[#2A8E9E] to-[#1D6F7D] rounded-2xl p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold">Selamat datang, {{ auth()->user()->name }} 👋</h2>
            <p class="text-sm text-white/85 mt-1">Pantau bank soal, progres kuis adaptif, dan pemetaan miskonsepsi 4-tier mahasiswa secara real-time.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('dosen.quizzes.create') }}"
               class="px-4 py-2 rounded-lg bg-white text-[#2A8E9E] font-semibold text-sm hover:bg-slate-100 transition">
                + Buat Kuis
            </a>
            <a href="{{ route('dosen.quiz-sessions.index') }}"
               class="px-4 py-2 rounded-lg bg-white/15 text-white font-semibold text-sm hover:bg-white/25 transition">
                Lihat Hasil
            </a>
        </div>
    </div>

    {{-- Overview Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Topik Aktif</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['active_topics'] }}</p>
            <p class="text-xs text-emerald-600 mt-1">Siap digunakan dalam kuis</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Soal</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['total_questions'] }}</p>
            <p class="text-xs text-sky-600 mt-1">Tersedia di bank soal</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kuis Dibuat</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['total_quizzes'] }}</p>
            <p class="text-xs text-amber-600 mt-1">Total kuis diagnostik</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Mahasiswa Aktif</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['active_students'] }}</p>
            <p class="text-xs text-[#2A8E9E] mt-1">Pernah mengerjakan kuis</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('dosen.dashboard') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Universitas</label>
                <select name="university" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua Universitas</option>
                    @foreach ($universities as $univ)
                        <option value="{{ $univ }}" @selected($filters['university'] === $univ)>{{ $univ }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Jurusan</label>
                <select name="major_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua Jurusan</option>
                    @foreach ($majors as $major)
                        <option value="{{ $major->id }}" @selected((string)$filters['major_id'] === (string)$major->id)>{{ $major->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kelas</label>
                <select name="class_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected((string)$filters['class_id'] === (string)$class->id)>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kuis</label>
                <select name="quiz_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua Kuis</option>
                    @foreach ($quizzes as $quiz)
                        <option value="{{ $quiz->id }}" @selected((string)$filters['quiz_id'] === (string)$quiz->id)>{{ $quiz->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white text-sm font-semibold transition">
                    Terapkan
                </button>
                <a href="{{ route('dosen.dashboard') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100 text-sm">
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <h3 class="text-base font-bold text-slate-900 mb-1">Sebaran Kategori Pemahaman Mahasiswa</h3>
            <p class="text-xs text-slate-500 mb-4">Berdasarkan rata-rata skor diagnostik 4-tier (Opsi B)</p>
            <div id="categoryChart" class="min-h-[300px]"></div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <h3 class="text-base font-bold text-slate-900 mb-1">Tingkat Kesulitan Mahasiswa per Topik</h3>
            <p class="text-xs text-slate-500 mb-4">Persentase jawaban salah per topik (agregasi SQL)</p>
            <div id="difficultyChart" class="min-h-[300px]"></div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const categoryData = @json(array_values($categoryCounts));
        new ApexCharts(document.querySelector('#categoryChart'), {
            chart: { type: 'bar', height: 300, toolbar: { show: false } },
            series: [{ name: 'Jumlah Mahasiswa', data: categoryData }],
            xaxis: {
                categories: [
                    ['Paham Benar', '(2.5 - 3.0)'],
                    ['Parsial / Transisi', '(1.5 - 2.4)'],
                    ['Miskonsepsi Lemah', '(0.5 - 1.4)'],
                    ['Miskonsepsi Kuat', '(0.0 - 0.4)']
                ]
            },
            colors: ['#22c55e', '#eab308', '#f97316', '#ef4444'],
            plotOptions: { bar: { distributed: true, borderRadius: 6, columnWidth: '48%' } },
            legend: { show: false },
            dataLabels: { enabled: true }
        }).render();

        const topicLabels = @json($topicDifficulty->pluck('topic')->values());
        const topicValues = @json($topicDifficulty->pluck('difficulty')->values());
        new ApexCharts(document.querySelector('#difficultyChart'), {
            chart: { type: 'bar', height: 300, toolbar: { show: false } },
            series: [{ name: 'Tingkat Kesulitan (%)', data: topicValues }],
            xaxis: { categories: topicLabels },
            yaxis: { max: 100, title: { text: 'Jawaban Salah (%)' } },
            colors: ['#2A8E9E'],
            plotOptions: { bar: { borderRadius: 6, columnWidth: '48%' } },
            dataLabels: { enabled: true, formatter: val => val + '%' }
        }).render();
    });
</script>
@endpush
