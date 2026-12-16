@extends('layouts.dosen', [
    'title' => 'Analisis Butir Soal',
    'header' => 'Analisis Butir Soal & Miskonsepsi 4-Tier',
    'breadcrumbs' => [
        ['label' => 'Kuis & Evaluasi'],
        ['label' => 'Analisis Butir Soal'],
    ],
])

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bento-card p-5">
        <p class="text-xs lc-text-muted uppercase font-bold tracking-wider">Soal Terfilter</p>
        <p class="text-3xl font-extrabold lc-text-primary mt-1">{{ $summary['total_questions'] }}</p>
        <p class="text-xs lc-text-secondary mt-1">{{ $summary['answered_questions'] }} sudah memiliki respons</p>
    </div>
    <div class="bento-card p-5">
        <p class="text-xs lc-text-muted uppercase font-bold tracking-wider">Rata-rata Paham Benar</p>
        <p class="text-3xl font-extrabold text-emerald-500 mt-1">{{ $summary['avg_sound'] }}%</p>
        <p class="text-xs lc-text-secondary mt-1">Skor 3 (Konsep &amp; alasan yakin)</p>
    </div>
    <div class="bento-card p-5">
        <p class="text-xs lc-text-muted uppercase font-bold tracking-wider">Rata-rata Miskonsepsi Kuat</p>
        <p class="text-3xl font-extrabold text-red-500 mt-1">{{ $summary['avg_strong_misc'] }}%</p>
        <p class="text-xs lc-text-secondary mt-1">Skor 0 (Prioritas remediasi)</p>
    </div>
    <div class="bento-contrast p-5">
        <p class="text-xs text-stone-400 uppercase font-bold tracking-wider">Fokus Diagnostik</p>
        <p class="text-sm font-bold text-white mt-1.5 leading-snug">Urutkan berdasarkan Miskonsepsi Kuat tertinggi untuk menemukan soal paling menjebak.</p>
    </div>
</div>

<div class="bento-card p-4">
    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Topik</label>
            <select name="topic_id" class="lc-input !py-2">
                <option value="">Semua Topik</option>
                @foreach ($topics as $t)
                    <option value="{{ $t->id }}" @selected((string)$topicId === (string)$t->id)>{{ $t->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Kuis</label>
            <select name="quiz_id" class="lc-input !py-2">
                <option value="">Semua Kuis</option>
                @foreach ($quizzes as $qz)
                    <option value="{{ $qz->id }}" @selected((string)$quizId === (string)$qz->id)>{{ $qz->title }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Kesulitan</label>
            <select name="difficulty" class="lc-input !py-2">
                <option value="">Semua</option>
                @foreach (['mudah' => 'Mudah', 'sedang' => 'Sedang', 'sulit' => 'Sulit'] as $k => $v)
                    <option value="{{ $k }}" @selected($difficulty === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Urutkan</label>
            <select name="sort" class="lc-input !py-2">
                <option value="misconception_desc" @selected($sort === 'misconception_desc')>Miskonsepsi Kuat Tertinggi</option>
                <option value="avg_asc" @selected($sort === 'avg_asc')>Rata-rata Skor Terendah</option>
                <option value="sound_desc" @selected($sort === 'sound_desc')>Paham Benar Tertinggi</option>
                <option value="total_desc" @selected($sort === 'total_desc')>Respons Terbanyak</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="lc-btn-primary flex-1 !py-2">Terapkan</button>
            <a href="{{ route('dosen.item-analysis.index') }}" class="lc-btn-secondary !py-2 !px-3.5">Reset</a>
        </div>
    </form>
</div>

<div class="bento-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[var(--surface-elevated)] border-b lc-border text-xs uppercase tracking-wider lc-text-muted">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Soal & Topik</th>
                    <th class="px-4 py-3.5 font-semibold text-center">Respons</th>
                    <th class="px-4 py-3.5 font-semibold text-center">Rata-rata</th>
                    <th class="px-4 py-3.5 font-semibold text-center">Paham (3)</th>
                    <th class="px-4 py-3.5 font-semibold text-center">Parsial (2)</th>
                    <th class="px-4 py-3.5 font-semibold text-center">Misk. Lemah (1)</th>
                    <th class="px-4 py-3.5 font-semibold text-center">Misk. Kuat (0)</th>
                    <th class="px-4 py-3.5 font-semibold text-center">Salah Konsep / Alasan</th>
                </tr>
            </thead>
            <tbody class="divide-y lc-border">
                @forelse ($items as $item)
                    @php $q = $item['question']; @endphp
                    <tr class="hover:bg-[var(--surface-elevated)]/60 transition">
                        <td class="px-5 py-3.5 max-w-sm">
                            <div class="flex items-center gap-2 mb-0.5">
                                <span class="font-mono text-xs font-bold text-flame-500">{{ $q->name ?: ('#' . $q->id) }}</span>
                                <span class="text-xs font-semibold lc-text-primary">{{ $q->topic?->name ?? '-' }}</span>
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase bg-[var(--surface-elevated)] lc-text-muted">{{ $q->difficulty }}</span>
                            </div>
                            <p class="text-xs lc-text-secondary line-clamp-2">{{ $q->question_text }}</p>
                        </td>
                        <td class="px-4 py-3.5 text-center font-bold lc-text-primary">{{ $item['total'] }}</td>
                        <td class="px-4 py-3.5 text-center font-extrabold lc-text-primary">
                            {{ $item['avg_score'] !== null ? number_format($item['avg_score'], 2) . ' / 3' : '-' }}
                        </td>
                        <td class="px-4 py-3.5 text-center text-xs font-semibold text-emerald-500">
                            {{ $item['counts'][3] }} <span class="lc-text-muted">({{ $item['sound_pct'] }}%)</span>
                        </td>
                        <td class="px-4 py-3.5 text-center text-xs font-semibold text-amber-500">
                            {{ $item['counts'][2] }}
                        </td>
                        <td class="px-4 py-3.5 text-center text-xs font-semibold text-orange-500">
                            {{ $item['counts'][1] }}
                        </td>
                        <td class="px-4 py-3.5 text-center text-xs font-bold text-red-500">
                            {{ $item['counts'][0] }} <span class="lc-text-muted font-normal">({{ $item['strong_misc_pct'] }}%)</span>
                        </td>
                        <td class="px-4 py-3.5 text-center text-xs lc-text-secondary whitespace-nowrap">
                            {{ $item['concept_err_pct'] }}% / {{ $item['reason_err_pct'] }}%
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-5 py-10 text-center lc-text-secondary">Belum ada soal yang sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
