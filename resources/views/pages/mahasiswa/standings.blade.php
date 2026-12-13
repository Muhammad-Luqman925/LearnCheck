@extends('layouts.mahasiswa')
@section('title', 'Overall Standing per Kuis — LearnCheck')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-flame-500">
                <span>🏆 Klasemen Terpisah Per Kuis</span>
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold lc-text-primary mt-1">
                Overall Standing
            </h1>
            <p class="text-sm lc-text-secondary mt-1 max-w-2xl">
                Peringkat dihitung khusus berdasarkan masing-masing kuis yang dikerjakan (tidak digabung lintas kuis), diurutkan dari <strong>% Penguasaan 4-Tier</strong>, akurasi konsep+alasan, dan durasi tercepat.
            </p>
        </div>

        @if ($selectedQuiz && $user->class_id)
            {{-- Cohort Scope Switcher --}}
            <div class="inline-flex p-1 rounded-xl border lc-border bg-[var(--surface-card)] self-start">
                <a href="{{ route('mahasiswa.standings', ['quiz_id' => $selectedQuiz->id, 'scope' => 'all']) }}"
                   class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $scope === 'all' ? 'bg-[var(--nav-active-bg)] text-[var(--nav-active-text)] shadow-xs' : 'lc-text-secondary hover:lc-text-primary' }}">
                    Semua Peserta
                </a>
                <a href="{{ route('mahasiswa.standings', ['quiz_id' => $selectedQuiz->id, 'scope' => 'class']) }}"
                   class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $scope === 'class' ? 'bg-[var(--nav-active-bg)] text-[var(--nav-active-text)] shadow-xs' : 'lc-text-secondary hover:lc-text-primary' }}">
                    Kelas Saya ({{ $user->class->name ?? 'Kelas' }})
                </a>
            </div>
        @endif
    </div>

    {{-- Per-Quiz Selector Bar --}}
    <div class="bento-card p-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
            <p class="text-xs font-bold uppercase tracking-wider lc-text-muted">Pilih Kuis untuk Melihat Klasemen</p>
            @if ($quizzes->count() > 5)
                <form method="GET" action="{{ route('mahasiswa.standings') }}" class="sm:w-64">
                    <input type="hidden" name="scope" value="{{ $scope }}">
                    <select name="quiz_id" onchange="this.form.submit()" class="lc-input !py-1.5 !text-xs">
                        @foreach ($quizzes as $q)
                            <option value="{{ $q->id }}" {{ $selectedQuiz && $selectedQuiz->id === $q->id ? 'selected' : '' }}>
                                {{ $q->title }} ({{ $q->completed_participants_count }} selesai)
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>

        @if ($quizzes->isNotEmpty())
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                @foreach ($quizzes as $q)
                    @php $activePill = $selectedQuiz && $selectedQuiz->id === $q->id; @endphp
                    <a href="{{ route('mahasiswa.standings', ['quiz_id' => $q->id, 'scope' => $scope]) }}"
                       class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold border transition {{ $activePill ? 'bg-flame-500 text-white border-flame-500 shadow-md shadow-flame-500/25' : 'bg-[var(--surface-elevated)] lc-text-secondary lc-border hover:lc-text-primary hover:border-flame-500/40' }}">
                        <span>{{ $q->title }}</span>
                        <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $activePill ? 'bg-black/20 text-white' : 'bg-black/5 dark:bg-white/5 lc-text-muted' }}">
                            {{ $q->completed_participants_count }}
                        </span>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-sm lc-text-secondary">Belum ada kuis aktif yang tersedia.</p>
        @endif
    </div>

    @if ($selectedQuiz)
        {{-- Current User Standing Sticky Highlight --}}
        @if ($myStanding)
            <div class="bento-contrast p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-flame-500 to-amber-400 text-stone-950 font-extrabold text-lg flex items-center justify-center shrink-0 shadow-lg shadow-flame-500/30">
                        #{{ $myStanding['rank'] }}
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-flame-300">Posisi Kamu di {{ $selectedQuiz->title }}</p>
                        <p class="text-lg font-extrabold text-white">
                            Peringkat #{{ $myStanding['rank'] }} dari {{ $standings->count() }} Peserta
                        </p>
                        <p class="text-xs text-stone-300">
                            Kategori: <strong>{{ $myStanding['category'] }}</strong> · Durasi {{ $myStanding['duration_formatted'] }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-5 sm:text-right">
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-stone-400">Penguasaan 4-Tier</p>
                        <p class="text-2xl font-extrabold text-flame-400">{{ $myStanding['mastery_percent'] }}%</p>
                    </div>
                    <a href="{{ route('mahasiswa.hasil-kuis.detail', $myStanding['session_id']) }}" class="lc-btn-primary !text-xs">
                        Analisis Saya
                    </a>
                </div>
            </div>
        @else
            <div class="glass-panel p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-bold lc-text-primary">Kamu belum tercatat di klasemen "{{ $selectedQuiz->title }}"</p>
                    <p class="text-xs lc-text-secondary mt-0.5">Selesaikan kuis ini terlebih dahulu agar skor penguasaan 4-tier kamu masuk ke Overall Standing.</p>
                </div>
                <a href="{{ route('mahasiswa.kuis') }}" class="lc-btn-primary !text-xs shrink-0">
                    Buka Katalog Kuis →
                </a>
            </div>
        @endif

        @if ($standings->isNotEmpty())
            {{-- Top 3 Podium Cards --}}
            @php
                $first = $podium->get(0);
                $second = $podium->get(1);
                $third = $podium->get(2);
            @endphp
            <div class="grid md:grid-cols-3 gap-4 items-end pt-2">
                {{-- 2nd Place --}}
                <div class="order-2 md:order-1">
                    @if ($second)
                        <div class="bento-card p-5 text-center space-y-3 relative {{ $second['user_id'] === $user->id ? 'ring-2 ring-flame-500' : '' }}">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-slate-400/15 text-slate-400 border border-slate-400/25">
                                🥈 2nd Place
                            </span>
                            <div class="w-14 h-14 rounded-2xl bg-slate-500/20 border border-slate-400/30 mx-auto flex items-center justify-center font-extrabold text-base lc-text-primary">
                                {{ $second['initials'] }}
                            </div>
                            <div>
                                <p class="font-bold lc-text-primary truncate">
                                    {{ $second['name'] }}
                                    @if($second['user_id'] === $user->id) <span class="text-flame-500">(Kamu)</span> @endif
                                </p>
                                <p class="text-xs lc-text-muted truncate">{{ $second['institution_label'] }}</p>
                            </div>
                            <div class="pt-2 border-t lc-border flex items-center justify-around text-xs">
                                <div>
                                    <p class="lc-text-muted">Mastery</p>
                                    <p class="font-extrabold text-base lc-text-primary">{{ $second['mastery_percent'] }}%</p>
                                </div>
                                <div>
                                    <p class="lc-text-muted">Skor 4-Tier</p>
                                    <p class="font-bold lc-text-primary">{{ $second['average_score'] }}/3.0</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- 1st Place Champion --}}
                <div class="order-1 md:order-2">
                    @if ($first)
                        <div class="bento-spotlight p-6 text-center space-y-3.5 relative md:-translate-y-2">
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-black/20 text-white">
                                👑 1st Champion
                            </span>
                            <div class="w-16 h-16 rounded-2xl bg-stone-950 text-flame-400 mx-auto flex items-center justify-center font-extrabold text-lg shadow-lg">
                                {{ $first['initials'] }}
                            </div>
                            <div>
                                <p class="font-extrabold text-lg text-stone-950 truncate">
                                    {{ $first['name'] }}
                                    @if($first['user_id'] === $user->id) <span>(Kamu)</span> @endif
                                </p>
                                <p class="text-xs font-medium text-stone-900/80 truncate">{{ $first['institution_label'] }}</p>
                            </div>
                            <div class="pt-3 border-t border-black/15 flex items-center justify-around text-xs text-stone-900">
                                <div>
                                    <p class="opacity-75 font-medium">Mastery</p>
                                    <p class="font-extrabold text-xl text-stone-950">{{ $first['mastery_percent'] }}%</p>
                                </div>
                                <div>
                                    <p class="opacity-75 font-medium">Skor 4-Tier</p>
                                    <p class="font-extrabold text-base text-stone-950">{{ $first['average_score'] }}/3.0</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- 3rd Place --}}
                <div class="order-3">
                    @if ($third)
                        <div class="bento-card p-5 text-center space-y-3 relative {{ $third['user_id'] === $user->id ? 'ring-2 ring-flame-500' : '' }}">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-amber-600/15 text-amber-500 border border-amber-500/25">
                                🥉 3rd Place
                            </span>
                            <div class="w-14 h-14 rounded-2xl bg-amber-500/15 border border-amber-500/30 mx-auto flex items-center justify-center font-extrabold text-base text-amber-500">
                                {{ $third['initials'] }}
                            </div>
                            <div>
                                <p class="font-bold lc-text-primary truncate">
                                    {{ $third['name'] }}
                                    @if($third['user_id'] === $user->id) <span class="text-flame-500">(Kamu)</span> @endif
                                </p>
                                <p class="text-xs lc-text-muted truncate">{{ $third['institution_label'] }}</p>
                            </div>
                            <div class="pt-2 border-t lc-border flex items-center justify-around text-xs">
                                <div>
                                    <p class="lc-text-muted">Mastery</p>
                                    <p class="font-extrabold text-base lc-text-primary">{{ $third['mastery_percent'] }}%</p>
                                </div>
                                <div>
                                    <p class="lc-text-muted">Skor 4-Tier</p>
                                    <p class="font-bold lc-text-primary">{{ $third['average_score'] }}/3.0</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Full Per-Quiz Leaderboard Table (Privacy Safe: No NIM of other students) --}}
            <div class="bento-card overflow-hidden">
                <div class="p-5 sm:p-6 border-b lc-border flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold lc-text-primary">Daftar Peringkat — {{ $selectedQuiz->title }}</h2>
                        <p class="text-xs lc-text-secondary">{{ $standings->count() }} peserta telah menyelesaikan kuis ini</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs uppercase tracking-wider lc-text-muted bg-[var(--surface-elevated)] border-b lc-border">
                            <tr>
                                <th class="px-5 py-3.5 font-semibold w-20">Rank</th>
                                <th class="px-5 py-3.5 font-semibold">Peserta</th>
                                <th class="px-5 py-3.5 font-semibold">Kelas / Institusi</th>
                                <th class="px-5 py-3.5 font-semibold">Kategori 4-Tier</th>
                                <th class="px-5 py-3.5 font-semibold">Penguasaan (%)</th>
                                <th class="px-5 py-3.5 font-semibold text-right">Durasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y lc-border">
                            @foreach ($standings as $row)
                                @php
                                    $isMe = (int) $row['user_id'] === (int) $user->id;
                                    $catBadge = match($row['category_color']) {
                                        'green' => 'bg-emerald-500/15 text-emerald-500 border-emerald-500/25',
                                        'yellow' => 'bg-amber-500/15 text-amber-500 border-amber-500/25',
                                        'orange' => 'bg-orange-500/15 text-orange-500 border-orange-500/25',
                                        'red' => 'bg-red-500/15 text-red-500 border-red-500/25',
                                        default => 'bg-stone-500/15 lc-text-secondary border-stone-500/20',
                                    };
                                @endphp
                                <tr class="{{ $isMe ? 'bg-flame-500/10' : 'hover:bg-[var(--surface-elevated)]/60' }} transition">
                                    <td class="px-5 py-3.5 font-extrabold">
                                        @if ($row['rank'] === 1)
                                            <span class="inline-flex items-center gap-1 text-flame-500">1st 👑</span>
                                        @elseif ($row['rank'] === 2)
                                            <span class="text-slate-400">2nd 🥈</span>
                                        @elseif ($row['rank'] === 3)
                                            <span class="text-amber-500">3rd 🥉</span>
                                        @else
                                            <span class="lc-text-secondary">#{{ $row['rank'] }}</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-xl {{ $isMe ? 'bg-flame-500 text-white' : 'bg-[var(--surface-elevated)] lc-text-primary border lc-border' }} text-xs font-bold flex items-center justify-center shrink-0">
                                                {{ $row['initials'] }}
                                            </div>
                                            <div>
                                                <p class="font-bold lc-text-primary">
                                                    {{ $row['name'] }}
                                                    @if ($isMe)
                                                        <span class="ml-1.5 px-1.5 py-0.5 text-[10px] font-bold rounded-md bg-flame-500 text-white">Kamu</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 lc-text-secondary text-xs">{{ $row['institution_label'] }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $catBadge }}">
                                            {{ $row['category'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-20 h-1.5 rounded-full bg-[var(--surface-elevated)] overflow-hidden hidden sm:block">
                                                <div class="h-full rounded-full bg-flame-500" style="width: {{ min(100, $row['mastery_percent']) }}%"></div>
                                            </div>
                                            <span class="font-extrabold lc-text-primary">{{ $row['mastery_percent'] }}%</span>
                                            <span class="text-xs lc-text-muted">({{ $row['average_score'] }}/3)</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 text-right text-xs lc-text-secondary whitespace-nowrap">
                                        {{ $row['duration_formatted'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="bento-card p-12 text-center space-y-2">
                <p class="text-lg font-bold lc-text-primary">Belum Ada Peserta yang Menyelesaikan Kuis Ini</p>
                <p class="text-sm lc-text-secondary">Jadilah peserta pertama yang menuntaskan <strong>{{ $selectedQuiz->title }}</strong> dan raih podium #1!</p>
            </div>
        @endif
    @endif
</div>
@endsection
