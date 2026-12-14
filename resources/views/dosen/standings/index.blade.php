@extends('layouts.dosen', ['title' => 'Overall Standing per Kuis', 'header' => 'Overall Standing per Kuis'])

@section('content')
<div class="space-y-6">
    {{-- Header & Quiz Pills --}}
    <div class="bento-card p-5 space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-flame-500">Leaderboard Terpisah Per Kuis</span>
                <h2 class="text-xl font-extrabold lc-text-primary mt-0.5">
                    {{ $selectedQuiz ? 'Klasemen: ' . $selectedQuiz->title : 'Pilih Kuis' }}
                </h2>
                <p class="text-xs lc-text-secondary mt-0.5">
                    Diurutkan berdasarkan % Penguasaan 4-Tier, akurasi konsep+alasan, dan durasi penyelesaian tercepat.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 self-start md:self-auto">
                <form method="POST" action="{{ route('dosen.standings.seed-dummy', [], false) }}"
                      onsubmit="return confirm('Generate data dummy Optika (5 kuis, 50 peserta, hasil 4-tier variatif)? Data asli Anda tetap aman.')">
                    @csrf
                    <button type="submit" class="lc-btn-secondary !text-xs">
                        <span>⚡ Isi Data Dummy Optika</span>
                    </button>
                </form>

                @if ($selectedQuiz)
                    <a href="{{ route('dosen.standings.export', array_merge($filters, ['quiz_id' => $selectedQuiz->id])) }}"
                       class="lc-btn-primary !text-xs">
                        <span>⬇️ Export Klasemen Excel</span>
                    </a>
                @endif
            </div>
        </div>

        @if ($quizzes->isNotEmpty())
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                @foreach ($quizzes as $q)
                    @php $isSelected = $selectedQuiz && $selectedQuiz->id === $q->id; @endphp
                    <a href="{{ route('dosen.standings.index', array_merge($filters, ['quiz_id' => $q->id])) }}"
                       class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold border transition {{ $isSelected ? 'bg-flame-500 text-white border-flame-500 shadow-md shadow-flame-500/25' : 'bg-[var(--surface-elevated)] lc-text-secondary lc-border hover:lc-text-primary' }}">
                        <span>{{ $q->title }}</span>
                        <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $isSelected ? 'bg-black/20 text-white' : 'bg-black/5 dark:bg-white/5 lc-text-muted' }}">
                            {{ $q->completed_sessions_count }}
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    @if ($selectedQuiz)
        {{-- Summary KPIs --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bento-contrast p-5">
                <p class="text-xs text-stone-400">Rata-rata Penguasaan Kuis Ini</p>
                <p class="text-3xl font-extrabold text-white mt-1">{{ $avgMastery }}<span class="text-base text-stone-400">%</span></p>
                <p class="text-xs text-flame-300 mt-1">{{ $selectedQuiz->title }}</p>
            </div>
            <div class="bento-card p-5">
                <p class="text-xs lc-text-secondary">Peserta Selesai (Tersaring)</p>
                <p class="text-3xl font-extrabold lc-text-primary mt-1">{{ $standings->count() }}</p>
                <p class="text-xs lc-text-muted mt-1">1 sesi terbaik per mahasiswa</p>
            </div>
            <div class="bento-card p-5">
                <p class="text-xs lc-text-secondary">Kategori Paham Benar</p>
                <p class="text-3xl font-extrabold text-emerald-500 mt-1">{{ $soundCount }}</p>
                <p class="text-xs lc-text-muted mt-1">Rata-rata skor 2.5 – 3.0</p>
            </div>
        </div>

        {{-- Cohort Filters --}}
        <form method="GET" action="{{ route('dosen.standings.index') }}" class="bento-card p-4">
            <input type="hidden" name="quiz_id" value="{{ $selectedQuiz->id }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Cari Nama / NIM</label>
                    <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Nama atau NIM..." class="lc-input !py-2">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Institusi</label>
                    <select name="university" class="lc-input !py-2">
                        <option value="">Semua Institusi</option>
                        @foreach ($universities as $u)
                            <option value="{{ $u }}" @selected($filters['university'] === $u)>{{ $u }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Jurusan</label>
                    <select name="major_id" class="lc-input !py-2">
                        <option value="">Semua Jurusan</option>
                        @foreach ($majors as $m)
                            <option value="{{ $m->id }}" @selected((string)$filters['major_id'] === (string)$m->id)>{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Kelas</label>
                    <select name="class_id" class="lc-input !py-2">
                        <option value="">Semua Kelas</option>
                        @foreach ($classes as $c)
                            <option value="{{ $c->id }}" @selected((string)$filters['class_id'] === (string)$c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="lc-btn-primary flex-1 !py-2">Filter</button>
                    <a href="{{ route('dosen.standings.index', ['quiz_id' => $selectedQuiz->id]) }}" class="lc-btn-secondary !py-2 !px-3.5">Reset</a>
                </div>
            </div>
        </form>

        {{-- Full Dosen Standings Table (Includes NIM & Direct Session Inspection) --}}
        <div class="bento-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[var(--surface-elevated)] text-xs uppercase tracking-wider lc-text-muted border-b lc-border">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold w-20">Rank</th>
                            <th class="px-5 py-3.5 font-semibold">Mahasiswa</th>
                            <th class="px-5 py-3.5 font-semibold">NIM / Kelas</th>
                            <th class="px-5 py-3.5 font-semibold text-center">Kategori 4-Tier</th>
                            <th class="px-5 py-3.5 font-semibold text-center">Mastery (%)</th>
                            <th class="px-5 py-3.5 font-semibold text-center">Benar / Soal</th>
                            <th class="px-5 py-3.5 font-semibold">Durasi</th>
                            <th class="px-5 py-3.5 font-semibold text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y lc-border">
                        @forelse ($standings as $row)
                            @php
                                $catBadge = match($row['category_color']) {
                                    'green' => 'bg-emerald-500/15 text-emerald-500 border-emerald-500/25',
                                    'yellow' => 'bg-amber-500/15 text-amber-500 border-amber-500/25',
                                    'orange' => 'bg-orange-500/15 text-orange-500 border-orange-500/25',
                                    'red' => 'bg-red-500/15 text-red-500 border-red-500/25',
                                    default => 'bg-stone-500/15 lc-text-secondary border-stone-500/20',
                                };
                            @endphp
                            <tr class="hover:bg-[var(--surface-elevated)]/60 transition">
                                <td class="px-5 py-3.5 font-extrabold">
                                    @if ($row['rank'] === 1)
                                        <span class="text-flame-500">1st 👑</span>
                                    @elseif ($row['rank'] === 2)
                                        <span class="text-slate-400">2nd 🥈</span>
                                    @elseif ($row['rank'] === 3)
                                        <span class="text-amber-500">3rd 🥉</span>
                                    @else
                                        <span class="lc-text-secondary">#{{ $row['rank'] }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-bold lc-text-primary">{{ $row['name'] }}</p>
                                    <p class="text-xs lc-text-muted">{{ $row['university'] }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-mono text-xs font-semibold lc-text-primary">{{ $row['nim'] }}</p>
                                    <p class="text-xs lc-text-muted">{{ $row['major_name'] }} · {{ $row['class_name'] }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $catBadge }}">
                                        {{ $row['category'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="font-extrabold lc-text-primary">{{ $row['mastery_percent'] }}%</span>
                                    <span class="block text-[11px] lc-text-muted">{{ $row['average_score'] }} / 3.0</span>
                                </td>
                                <td class="px-5 py-3.5 text-center text-xs lc-text-secondary">
                                    <strong class="lc-text-primary">{{ $row['correct_both'] }}</strong> / {{ $row['total_questions'] }}
                                    <span class="block text-[11px] lc-text-muted">({{ $row['accuracy_percent'] }}%)</span>
                                </td>
                                <td class="px-5 py-3.5 text-xs lc-text-secondary whitespace-nowrap">
                                    {{ $row['duration_formatted'] }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('dosen.quiz-sessions.show', $row['session_id']) }}"
                                       class="lc-btn-secondary !py-1.5 !px-3 !text-xs">
                                        Analisis
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center lc-text-secondary">
                                    Belum ada peserta yang menyelesaikan kuis ini dengan filter tersebut.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="bento-card p-10 text-center lc-text-secondary">
            Belum ada kuis yang dibuat. Buat kuis terlebih dahulu untuk melihat Overall Standing.
        </div>
    @endif
</div>
@endsection
