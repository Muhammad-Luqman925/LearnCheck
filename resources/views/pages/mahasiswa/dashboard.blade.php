@extends('layouts.mahasiswa')
@section('title', 'Overview — Portal Peserta LearnCheck')

@section('content')
<div class="space-y-6">
    {{-- Top Greeting Bar (Finovo Style) --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-flame-500">Overview Diagnostik</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold lc-text-primary mt-0.5">
                Halo, {{ $user->name }}
            </h1>
            <p class="text-sm lc-text-secondary mt-1">
                {{ $user->class->name ?? 'Peserta' }}
                @if($user->major?->name) · {{ $user->major->name }} @endif
                @if($user->university) · {{ $user->university }} @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('mahasiswa.standings') }}" class="lc-btn-secondary">
                <span>🏆 Overall Standing</span>
            </a>
            <a href="{{ route('mahasiswa.kuis') }}" class="lc-btn-primary">
                <span>Mulai Kuis Baru</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/>
                </svg>
            </a>
        </div>
    </div>

    {{-- Resume Active / Interrupted Session Banner --}}
    @if (!empty($activeSession))
        <div class="glass-panel p-4 sm:p-5 border-flame-500/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-flame-500/15 text-flame-500 flex items-center justify-center shrink-0 font-bold">
                    ⏳
                </div>
                <div>
                    <p class="text-sm font-bold lc-text-primary">
                        Sesi Kuis Belum Selesai: {{ $activeSession->quiz->title ?? 'Kuis Adaptif' }}
                    </p>
                    <p class="text-xs lc-text-secondary mt-0.5">
                        {{ $activeSession->stopped_by === 'browser_close' ? 'Sesi sempat terhenti karena tab ditutup. Lanjutkan sebelum waktu berakhir.' : 'Sesi ujian masih berjalan. Klik lanjutkan untuk kembali ke ruang soal.' }}
                    </p>
                </div>
            </div>
            <a href="{{ $activeSession->stopped_by === 'browser_close' ? route('mahasiswa.kuis.resume', $activeSession->id) : route('mahasiswa.kuis.soal', $activeSession->id) }}"
               class="lc-btn-primary shrink-0 text-xs">
                <span>Lanjutkan Kuis →</span>
            </a>
        </div>
    @endif

    {{-- Finovo 4-Card Bento KPI Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-12 gap-4">
        {{-- 1. Signature Dark Contrast Hero Card + 3D Hologram Core --}}
        <div data-tilt-card class="xl:col-span-5 bento-contrast p-6 flex flex-col justify-between space-y-5 overflow-hidden">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-stone-300">Rata-rata Penguasaan 4-Tier</span>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/10 text-flame-300 border border-white/10">
                    {{ $completedCount ?? 0 }} kuis selesai
                </span>
            </div>

            <div class="grid grid-cols-12 items-center gap-2">
                <div class="col-span-8">
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white">{{ number_format($avgMastery ?? 0, 1) }}</span>
                        <span class="text-xl font-bold text-stone-400">%</span>
                    </div>
                    <p class="text-xs text-stone-400 mt-1.5 leading-relaxed">
                        Dihitung dari ketepatan konsep, penalaran ilmiah, &amp; keyakinan (Tier 1–4).
                    </p>
                </div>
                <div class="col-span-4 h-24 sm:h-28 relative pointer-events-none">
                    <div data-three-mini-core class="w-full h-full"></div>
                </div>
            </div>

            <div class="w-full h-2 rounded-full bg-white/10 overflow-hidden">
                <div class="h-full rounded-full bg-gradient-to-r from-flame-500 to-amber-400"
                     style="width: {{ min(100, max(4, $avgMastery ?? 0)) }}%"></div>
            </div>
        </div>

        {{-- 2. Flame Orange Spotlight Standing Card --}}
        <a data-tilt-card href="{{ route('mahasiswa.standings', !empty($bestStanding['quiz_id']) ? ['quiz_id' => $bestStanding['quiz_id']] : []) }}"
           class="xl:col-span-3 bento-spotlight p-6 flex flex-col justify-between space-y-4 group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-stone-900/75">Best Standing</span>
                <span class="w-8 h-8 rounded-xl bg-black/15 text-stone-950 flex items-center justify-center text-sm">👑</span>
            </div>

            @if (!empty($bestStanding))
                <div>
                    <p class="text-4xl font-extrabold text-stone-950">#{{ $bestStanding['rank'] }}</p>
                    <p class="text-xs font-bold text-stone-900 mt-1 truncate">{{ $bestStanding['quiz_title'] }}</p>
                    <p class="text-[11px] text-stone-900/75 mt-0.5">
                        dari {{ $bestStanding['total_participants'] }} peserta · {{ $bestStanding['mastery_percent'] }}%
                    </p>
                </div>
            @else
                <div>
                    <p class="text-2xl font-extrabold text-stone-950">Belum Ada</p>
                    <p class="text-xs text-stone-900/80 mt-1">Selesaikan kuis untuk masuk ke Overall Standing kuis terkait.</p>
                </div>
            @endif
        </a>

        {{-- 3. Stats Stack --}}
        <div class="xl:col-span-4 grid grid-cols-2 sm:grid-cols-2 gap-4">
            <div data-tilt-card class="bento-card p-5 flex flex-col justify-between">
                <div class="w-9 h-9 rounded-xl bg-flame-500/15 text-flame-500 flex items-center justify-center font-bold text-sm">
                    📝
                </div>
                <div class="mt-4">
                    <p class="text-xs lc-text-secondary">Total Kuis Diikuti</p>
                    <p class="text-2xl font-extrabold lc-text-primary mt-0.5">{{ $totalQuiz }}</p>
                    <p class="text-[11px] lc-text-muted mt-1">Terakhir: {{ $lastQuizDate }}</p>
                </div>
            </div>

            <div data-tilt-card class="bento-card p-5 flex flex-col justify-between">
                <div class="w-9 h-9 rounded-xl bg-emerald-500/15 text-emerald-500 flex items-center justify-center font-bold text-sm">
                    ⚛️
                </div>
                <div class="mt-4">
                    <p class="text-xs lc-text-secondary">Topik Tereksplorasi</p>
                    <p class="text-2xl font-extrabold lc-text-primary mt-0.5">{{ $totalMateri }}</p>
                    <p class="text-[11px] lc-text-muted mt-1">Materi fisika adaptif</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Activity & Per-Quiz Standing Bento Table --}}
    <div class="bento-card overflow-hidden">
        <div class="p-6 border-b lc-border flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold lc-text-primary">Aktivitas Kuis Terbaru</h2>
                <p class="text-xs lc-text-secondary mt-0.5">Ringkasan diagnosis 4-tier dan posisi peringkat pada masing-masing kuis.</p>
            </div>
            <a href="{{ route('mahasiswa.hasil-kuis') }}" class="text-xs font-semibold text-flame-500 hover:underline">
                Lihat Semua Riwayat →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase tracking-wider lc-text-muted bg-[var(--surface-elevated)] border-b lc-border">
                    <tr>
                        <th class="px-6 py-3.5 font-semibold">Judul Kuis</th>
                        <th class="px-6 py-3.5 font-semibold">Tanggal</th>
                        <th class="px-6 py-3.5 font-semibold">Soal</th>
                        <th class="px-6 py-3.5 font-semibold">Kategori 4-Tier</th>
                        <th class="px-6 py-3.5 font-semibold">Standing Kuis</th>
                        <th class="px-6 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y lc-border">
                    @forelse ($summaryHistory as $item)
                        @php
                            $badgeClass = match($item['category_color'] ?? 'gray') {
                                'green' => 'bg-emerald-500/15 text-emerald-500 border-emerald-500/25',
                                'yellow' => 'bg-amber-500/15 text-amber-500 border-amber-500/25',
                                'orange' => 'bg-orange-500/15 text-orange-500 border-orange-500/25',
                                'red' => 'bg-red-500/15 text-red-500 border-red-500/25',
                                default => 'bg-stone-500/15 lc-text-secondary border-stone-500/20',
                            };
                        @endphp
                        <tr class="hover:bg-[var(--surface-elevated)]/60 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold lc-text-primary">{{ $item['judul'] }}</p>
                                <p class="text-xs lc-text-muted">{{ $item['status'] }}</p>
                            </td>
                            <td class="px-6 py-4 lc-text-secondary">{{ $item['tanggal'] }}</td>
                            <td class="px-6 py-4 lc-text-secondary">{{ $item['pertanyaan'] }} soal</td>
                            <td class="px-6 py-4">
                                @if (!empty($item['is_finished']))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                        <span>{{ $item['category'] }}</span>
                                        <span class="opacity-75">· {{ $item['mastery_percent'] }}%</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-500">
                                        {{ $item['status'] }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if (!empty($item['rank']))
                                    <a href="{{ route('mahasiswa.standings', ['quiz_id' => $item['quiz_id']]) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-flame-500/15 text-flame-500 hover:bg-flame-500/25 transition">
                                        <span>#{{ $item['rank'] }}</span>
                                        @if($item['rank'] === 1) <span>👑</span> @endif
                                    </a>
                                @else
                                    <span class="text-xs lc-text-muted">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if (!empty($item['is_finished']))
                                    <a href="{{ route('mahasiswa.hasil-kuis.detail', $item['id']) }}" class="lc-btn-secondary !py-1.5 !px-3 !text-xs">
                                        Analisis
                                    </a>
                                @elseif (!empty($item['is_stopped']))
                                    <a href="{{ route('mahasiswa.kuis.resume', $item['id']) }}" class="lc-btn-primary !py-1.5 !px-3 !text-xs">
                                        Lanjutkan
                                    </a>
                                @else
                                    <a href="{{ route('mahasiswa.kuis.soal', $item['id']) }}" class="lc-btn-primary !py-1.5 !px-3 !text-xs">
                                        Masuk Soal
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center lc-text-secondary">
                                Belum ada riwayat kuis. Klik <strong>Mulai Kuis Baru</strong> untuk memulai evaluasi diagnostik pertama Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @vite(['resources/js/three-scenes.js'])
@endpush
