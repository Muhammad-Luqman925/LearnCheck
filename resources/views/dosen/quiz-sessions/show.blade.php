@extends('layouts.dosen', ['title' => 'Detail Hasil Kuis', 'header' => 'Detail Diagnostik Mahasiswa'])

@section('content')
<div class="flex items-center justify-between">
    <a href="{{ route('dosen.quiz-sessions.index') }}" class="text-sm text-[#2A8E9E] hover:underline font-medium">← Kembali ke Daftar Hasil</a>
    <span class="text-xs text-slate-500">Sesi #{{ $session->id }} • {{ $session->created_at?->format('d M Y H:i') }}</span>
</div>

{{-- Info Mahasiswa & Keputusan Sistem --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-2 text-sm">
        <h3 class="font-bold text-slate-900 text-base border-b border-slate-100 pb-2">Informasi Mahasiswa</h3>
        <div class="flex justify-between"><span class="text-slate-500">Nama</span><span class="font-semibold">{{ $user?->name ?? '-' }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">NIM</span><span class="font-mono">{{ $user?->nim ?? '-' }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Universitas</span><span>{{ $user?->university ?? '-' }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Jurusan / Kelas</span><span>{{ $user?->major?->name ?? '-' }} / {{ $user?->class?->name ?? '-' }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Kuis</span><span class="font-medium">{{ $session->quiz?->title ?? '-' }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Durasi</span><span>{{ $durasi }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Total Soal / Benar</span><span>{{ $jumlahSoal }} soal ({{ $jumlahBenar }} benar penuh)</span></div>
    </div>

    @php
        $tw = $finalResult['tailwind'] ?? 'slate';
        $borderColor = match($tw) {
            'green' => 'border-l-emerald-500',
            'yellow' => 'border-l-amber-500',
            'orange' => 'border-l-orange-500',
            'red' => 'border-l-red-500',
            default => 'border-l-slate-400',
        };
        $scoreText = match($tw) {
            'green' => 'text-emerald-600',
            'yellow' => 'text-amber-600',
            'orange' => 'text-orange-600',
            'red' => 'text-red-600',
            default => 'text-slate-700',
        };
    @endphp
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 border-l-8 {{ $borderColor }} p-6 shadow-xs flex flex-col justify-between">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Keputusan Sistem (Opsi B)</span>
                <h2 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $finalResult['status'] }}</h2>
                <p class="text-sm text-slate-600 mt-1">{{ $finalResult['desc'] }}</p>
            </div>
            <div class="text-left sm:text-right">
                <div class="text-xs uppercase font-bold text-slate-400">Rata-rata Skor</div>
                <div class="text-4xl font-extrabold {{ $scoreText }}">{{ $averageScore }}<span class="text-lg text-slate-400">/3.0</span></div>
                <div class="text-xs text-slate-500 mt-0.5">Total poin: {{ $totalScore }} / {{ $jumlahSoal * 3 }}</div>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6 pt-4 border-t border-slate-100 text-center">
            @foreach ($patternCounts as $label => $cnt)
                <div class="rounded-lg bg-slate-50 p-2.5">
                    <div class="text-lg font-bold text-slate-900">{{ $cnt }}</div>
                    <div class="text-[11px] text-slate-500">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Skor Akumulasi & Ringkasan Per Topik --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
        <h3 class="font-bold text-slate-900 mb-3">Skor Akumulasi Per Topik</h3>
        <div id="topicScoreChart" class="min-h-[260px]"></div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3">
        <h3 class="font-bold text-slate-900">Ringkasan Per Materi</h3>
        @forelse ($topicResults as $tr)
            <div class="p-3.5 rounded-lg border border-slate-200 bg-slate-50/50">
                <div class="flex items-center justify-between">
                    <h4 class="font-semibold text-slate-900 text-sm">{{ $tr['name'] }}</h4>
                    <span class="text-xs font-semibold text-[#2A8E9E]">Skor: {{ $tr['total_score'] }} (avg {{ $tr['average_score'] }})</span>
                </div>
                <p class="text-xs text-slate-600 mt-1">{{ $tr['summary'] }}</p>
            </div>
        @empty
            <p class="text-sm text-slate-400">Belum ada ringkasan materi.</p>
        @endforelse
    </div>
</div>

{{-- Detail Jawaban --}}
<div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
    <div class="px-5 py-4 border-b border-slate-200">
        <h3 class="font-bold text-slate-900">Detail Jawaban 4-Tier</h3>
    </div>
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
            <tr>
                <th class="px-4 py-3 font-semibold">#</th>
                <th class="px-4 py-3 font-semibold">Topik & Soal</th>
                <th class="px-4 py-3 font-semibold">Tier 1 & 2 (Konsep)</th>
                <th class="px-4 py-3 font-semibold">Tier 3 & 4 (Alasan)</th>
                <th class="px-4 py-3 font-semibold text-center">Skor</th>
                <th class="px-4 py-3 font-semibold">Kategori</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($answers as $i => $ans)
                @php
                    $cClass = match($ans->score_color) {
                        'green' => 'bg-emerald-100 text-emerald-700',
                        'yellow' => 'bg-amber-100 text-amber-700',
                        'orange' => 'bg-orange-100 text-orange-700',
                        default => 'bg-red-100 text-red-700',
                    };
                @endphp
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-500">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 max-w-xs">
                        <div class="text-xs font-semibold text-[#2A8E9E]">{{ $ans->question?->topic?->name ?? '-' }} ({{ $ans->question?->difficulty ?? '-' }})</div>
                        <div class="text-xs text-slate-700 mt-0.5">{{ \Illuminate\Support\Str::limit($ans->question?->question_text ?? '-', 100) }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs">
                        <span class="font-semibold {{ $ans->is_correct_answer ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $ans->is_correct_answer ? '✓ Benar' : '✕ Salah' }}
                        </span>
                        <div class="text-slate-500">{{ $ans->confidence_concept }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs">
                        <span class="font-semibold {{ $ans->is_correct_reason ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $ans->is_correct_reason ? '✓ Benar' : '✕ Salah' }}
                        </span>
                        <div class="text-slate-500">{{ $ans->confidence_reason }}</div>
                    </td>
                    <td class="px-4 py-3 text-center font-bold text-slate-900">{{ $ans->score_value }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $cClass }}">{{ $ans->score_label }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rows = @json($topicAccumulatedScores);
        new ApexCharts(document.querySelector('#topicScoreChart'), {
            chart: { type: 'bar', height: 260, toolbar: { show: false } },
            series: [{ name: 'Skor Akumulasi', data: rows.map(r => r.Skor_Akumulasi) }],
            xaxis: { categories: rows.map(r => r.Nama_Topik) },
            colors: ['#2A8E9E'],
            plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } },
            dataLabels: { enabled: true }
        }).render();
    });
</script>
@endpush
