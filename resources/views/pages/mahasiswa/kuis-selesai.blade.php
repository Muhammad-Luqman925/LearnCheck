@extends('layouts.mahasiswa')
@section('title', 'Ringkasan & Standings Kuis — ' . ($session->quiz->title ?? 'LearnCheck'))

@section('content')
@php
    $standings = $standings ?? collect();
    $myStanding = $myStanding ?? null;
    $masteryPercent = $masteryPercent ?? 0;
    $averageScore = $averageScore ?? 0;
    $finalStatus = $finalResult['status'] ?? 'Evaluasi Selesai';
    $finalTailwind = $finalResult['tailwind'] ?? 'green';
    $statusBadge = match($finalTailwind) {
        'green' => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30',
        'yellow' => 'bg-amber-500/20 text-amber-300 border-amber-400/30',
        'orange' => 'bg-orange-500/20 text-orange-300 border-orange-400/30',
        'red' => 'bg-red-500/20 text-red-300 border-red-400/30',
        default => 'bg-white/10 text-stone-200 border-white/15',
    };
@endphp

<div x-data="{ activeTab: 'standings' }" class="max-w-4xl mx-auto space-y-6">
    {{-- =========================================================
         TROPHY CELEBRATION HERO CARD (Adaptasi Referensi Quiz Summary)
    ========================================================== --}}
    <div class="bento-contrast p-6 sm:p-10 text-center relative overflow-hidden space-y-6">
        <div class="flex items-center justify-between text-xs text-stone-400">
            <span class="font-semibold uppercase tracking-wider text-flame-400">Quiz Summary</span>
            <span>{{ $session->quiz->title ?? 'Kuis Adaptif 4-Tier' }}</span>
        </div>

        {{-- Trophy Emblem --}}
        <div class="relative inline-flex items-center justify-center">
            <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-amber-300 via-flame-500 to-amber-600 p-0.5 shadow-2xl shadow-flame-500/40">
                <div class="w-full h-full rounded-[22px] bg-[#1A1410] flex items-center justify-center text-5xl">
                    🏆
                </div>
            </div>
            @if ($myStanding)
                <span class="absolute -bottom-2.5 px-3 py-0.5 rounded-full text-xs font-extrabold bg-flame-500 text-white shadow-md">
                    Rank #{{ $myStanding['rank'] }}
                </span>
            @endif
        </div>

        <div class="space-y-2 pt-1">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">
                Selamat, {{ $user->name ?? 'Peserta' }}!
            </h1>
            <p class="text-sm text-stone-300">
                Penguasaan 4-Tier kamu mencapai
                <span class="font-extrabold text-emerald-400">+{{ $masteryPercent }}%</span>
                ({{ $averageScore }} / 3.00)
            </p>
            <div class="pt-1">
                <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold border {{ $statusBadge }}">
                    {{ $finalStatus }}
                </span>
            </div>
        </div>

        {{-- 3 Metrics Strip (Total Soal | Benar | Salah) --}}
        <div class="grid grid-cols-3 divide-x divide-white/10 rounded-2xl bg-white/5 border border-white/10 py-4 max-w-xl mx-auto">
            <div class="px-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-white">{{ sprintf('%02d', $totalQuestions ?? 0) }}</p>
                <p class="text-xs text-stone-400 mt-0.5">Total Soal</p>
            </div>
            <div class="px-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-emerald-400">{{ sprintf('%02d', $totalCorrect ?? 0) }}</p>
                <p class="text-xs text-stone-400 mt-0.5">Konsep+Alasan Benar</p>
            </div>
            <div class="px-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-red-400">{{ sprintf('%02d', $totalWrong ?? 0) }}</p>
                <p class="text-xs text-stone-400 mt-0.5">Perlu Penguatan</p>
            </div>
        </div>
    </div>

    {{-- =========================================================
         SEGMENTED TABS: STANDINGS | SUMMARY | ACTIONS
    ========================================================== --}}
    <div class="bento-card overflow-hidden">
        <div class="px-5 pt-4 border-b lc-border flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-6 text-sm font-bold">
                <button
                    type="button"
                    @click="activeTab = 'standings'"
                    :class="activeTab === 'standings' ? 'text-flame-500 border-b-2 border-flame-500' : 'lc-text-secondary hover:lc-text-primary'"
                    class="pb-3.5 transition cursor-pointer"
                >
                    Standings ({{ $standings->count() }})
                </button>

                <button
                    type="button"
                    @click="activeTab = 'summary'"
                    :class="activeTab === 'summary' ? 'text-flame-500 border-b-2 border-flame-500' : 'lc-text-secondary hover:lc-text-primary'"
                    class="pb-3.5 transition cursor-pointer"
                >
                    Ringkasan Topik
                </button>
            </div>

            <a href="{{ route('mahasiswa.hasil-kuis.detail', $session->id) }}" class="text-xs font-bold text-flame-500 hover:underline pb-3">
                Lihat Analisis Lengkap →
            </a>
        </div>

        {{-- TAB 1: SCOPED PER-QUIZ STANDINGS --}}
        <div x-show="activeTab === 'standings'" class="divide-y lc-border">
            <div class="px-6 py-3 bg-[var(--surface-elevated)] flex items-center justify-between text-xs font-semibold uppercase tracking-wider lc-text-muted">
                <span>Rank & Peserta ({{ $session->quiz->title ?? 'Kuis Ini' }})</span>
                <span>Penguasaan (%)</span>
            </div>

            @forelse ($standings as $row)
                @php
                    $isMe = (int) $row['user_id'] === (int) $user->id;
                @endphp
                <div class="px-6 py-4 flex items-center justify-between gap-4 {{ $isMe ? 'bg-emerald-500/10' : 'hover:bg-[var(--surface-elevated)]/60' }} transition">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-11 text-sm font-extrabold shrink-0">
                            @if ($row['rank'] === 1)
                                <span class="text-flame-500">1st 👑</span>
                            @elseif ($row['rank'] === 2)
                                <span class="text-slate-400">2nd 🥈</span>
                            @elseif ($row['rank'] === 3)
                                <span class="text-amber-500">3rd 🥉</span>
                            @else
                                <span class="lc-text-secondary">{{ $row['rank'] }}th</span>
                            @endif
                        </div>

                        <div class="w-10 h-10 rounded-2xl {{ $isMe ? 'bg-flame-500 text-white' : 'bg-[var(--surface-elevated)] lc-text-primary border lc-border' }} font-bold text-xs flex items-center justify-center shrink-0">
                            {{ $row['initials'] }}
                        </div>

                        <div class="min-w-0">
                            <p class="font-bold lc-text-primary truncate">
                                {{ $row['name'] }}
                                @if ($isMe)
                                    <span class="ml-1.5 px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-flame-500 text-white">Kamu</span>
                                @endif
                            </p>
                            <p class="text-xs lc-text-muted truncate">
                                {{ $row['category'] }} · {{ $row['institution_label'] }} · {{ $row['duration_formatted'] }}
                            </p>
                        </div>
                    </div>

                    <div class="text-right shrink-0">
                        <p class="text-base font-extrabold lc-text-primary">{{ $row['mastery_percent'] }}%</p>
                        <p class="text-[11px] lc-text-muted">{{ $row['average_score'] }}/3.0</p>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm lc-text-secondary">
                    Klasemen akan muncul setelah sesi kuis selesai dikunci.
                </div>
            @endforelse
        </div>

        {{-- TAB 2: TOPIC DIAGNOSTIC SUMMARY --}}
        <div x-show="activeTab === 'summary'" x-cloak class="p-6 space-y-3">
            @if (!empty($topicResults))
                @foreach ($topicResults as $tr)
                    <div class="bento-elevated p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <p class="font-bold lc-text-primary">{{ $tr['name'] }}</p>
                            <p class="text-xs lc-text-secondary">{{ $tr['summary'] }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-xl text-xs font-extrabold bg-flame-500/15 text-flame-500 self-start sm:self-auto">
                            Rata-rata {{ $tr['average_score'] }} / 3.0
                        </span>
                    </div>
                @endforeach
            @elseif ($diagnostics->isNotEmpty())
                @foreach ($diagnostics as $d)
                    <div class="bento-elevated p-4 flex items-center justify-between">
                        <span class="font-semibold lc-text-primary">{{ $d->topic->name ?? 'Topik Fisika' }}</span>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-flame-500/15 text-flame-500 uppercase">
                            {{ $d->status ?? 'Selesai' }}
                        </span>
                    </div>
                @endforeach
            @else
                <p class="text-sm lc-text-secondary text-center py-4">Belum ada rincian diagnostik per topik.</p>
            @endif
        </div>
    </div>

    {{-- Bottom Navigation Buttons --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('mahasiswa.kuis') }}" class="lc-btn-secondary">
            <span>← Kembali ke Katalog Kuis</span>
        </a>

        <div class="flex flex-wrap items-center gap-2.5">
            @if ($session->quiz_id)
                <a href="{{ route('mahasiswa.standings', ['quiz_id' => $session->quiz_id]) }}" class="lc-btn-secondary">
                    <span>🏆 Halaman Standing</span>
                </a>
            @endif
            <a href="{{ route('mahasiswa.hasil-kuis.cetak', $session->id) }}" target="_blank" rel="noopener noreferrer" class="lc-btn-secondary">
                <span>Unduh PDF</span>
            </a>
            <a href="{{ route('mahasiswa.hasil-kuis.detail', $session->id) }}" class="lc-btn-primary">
                <span>Detail Analisis 4-Tier →</span>
            </a>
        </div>
    </div>
</div>
@endsection
