@extends('layouts.dosen', ['title' => 'Hasil Kuis Mahasiswa', 'header' => 'Rekap Sesi Evaluasi Mahasiswa'])

@section('content')
<div class="bento-card p-4 sm:p-5 space-y-4">
    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <div class="lg:col-span-2">
            <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Cari Mahasiswa / NIM / Univ</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Nama, NIM, Universitas..."
                   class="lc-input !py-2">
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Jurusan</label>
            <select name="major_id" class="lc-input !py-2">
                <option value="">Semua Jurusan</option>
                @foreach ($majors as $m)
                    <option value="{{ $m->id }}" @selected((string)$majorId === (string)$m->id)>{{ $m->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider lc-text-muted mb-1">Kelas</label>
            <select name="class_id" class="lc-input !py-2">
                <option value="">Semua Kelas</option>
                @foreach ($classes as $c)
                    <option value="{{ $c->id }}" @selected((string)$classId === (string)$c->id)>{{ $c->name }}</option>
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
        <div class="flex gap-2">
            <button type="submit" class="lc-btn-primary flex-1 !py-2">Filter</button>
            <a href="{{ route('dosen.quiz-sessions.index') }}" class="lc-btn-secondary !py-2 !px-3.5">Reset</a>
        </div>
    </form>

    <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t lc-border">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('dosen.quiz-sessions.index', array_merge(request()->query(), ['status' => 'all'])) }}"
               class="text-xs font-semibold px-3.5 py-1.5 rounded-xl border transition {{ ($status ?? 'all') === 'all' ? 'bg-flame-500 text-white border-flame-500' : 'bg-[var(--surface-elevated)] lc-text-secondary lc-border hover:lc-text-primary' }}">
                Semua Sesi
            </a>
            <a href="{{ route('dosen.quiz-sessions.index', array_merge(request()->query(), ['status' => 'active'])) }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold px-3.5 py-1.5 rounded-xl border transition {{ ($status ?? 'all') === 'active' ? 'bg-emerald-500 text-white border-emerald-500' : 'bg-[var(--surface-elevated)] lc-text-secondary lc-border hover:lc-text-primary' }}">
                <span class="w-2 h-2 rounded-full {{ ($activeSessionsCount ?? 0) > 0 ? 'bg-emerald-400 animate-pulse' : 'bg-stone-400' }}"></span>
                <span>Sedang Berjalan ({{ $activeSessionsCount ?? 0 }})</span>
            </a>
            <a href="{{ route('dosen.quiz-sessions.index', array_merge(request()->query(), ['status' => 'finished'])) }}"
               class="text-xs font-semibold px-3.5 py-1.5 rounded-xl border transition {{ ($status ?? 'all') === 'finished' ? 'bg-flame-500 text-white border-flame-500' : 'bg-[var(--surface-elevated)] lc-text-secondary lc-border hover:lc-text-primary' }}">
                Selesai
            </a>
            <a href="{{ route('dosen.quiz-sessions.index', array_merge(request()->query(), ['today' => $today ? 0 : 1])) }}"
               class="text-xs font-semibold px-3.5 py-1.5 rounded-xl border transition {{ $today ? 'bg-flame-500 text-white border-flame-500' : 'bg-[var(--surface-elevated)] lc-text-secondary lc-border hover:lc-text-primary' }}">
                {{ $today ? '✓ Sesi Hari Ini' : 'Hari Ini' }}
            </a>
            @if ($quizId)
                <a href="{{ route('dosen.standings.index', ['quiz_id' => $quizId]) }}" class="lc-btn-secondary !py-1.5 !px-3 !text-xs">
                    Standing Kuis Ini
                </a>
            @endif
        </div>

        <a href="{{ route('dosen.quiz-sessions.export', request()->only(['quiz_id', 'major_id', 'class_id'])) }}"
           class="lc-btn-primary !py-2 !text-xs">
            <span>Download Rekap Excel</span>
        </a>
    </div>
</div>

<div class="bento-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[var(--surface-elevated)] border-b lc-border text-xs uppercase tracking-wider lc-text-muted">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Mahasiswa</th>
                    <th class="px-5 py-3.5 font-semibold">NIM / Kelas</th>
                    <th class="px-5 py-3.5 font-semibold">Kuis</th>
                    <th class="px-5 py-3.5 font-semibold text-center">Kategori 4-Tier</th>
                    <th class="px-5 py-3.5 font-semibold text-center">Rata-rata</th>
                    <th class="px-5 py-3.5 font-semibold">Durasi</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y lc-border">
                @forelse ($sessions as $s)
                    @php
                        $badgeClass = match($s->computed_color) {
                            'green' => 'bg-emerald-500/15 text-emerald-500 border-emerald-500/25',
                            'yellow' => 'bg-amber-500/15 text-amber-500 border-amber-500/25',
                            'orange' => 'bg-orange-500/15 text-orange-500 border-orange-500/25',
                            'red' => 'bg-red-500/15 text-red-500 border-red-500/25',
                            default => 'bg-stone-500/15 lc-text-secondary border-stone-500/20',
                        };
                    @endphp
                    <tr class="hover:bg-[var(--surface-elevated)]/60 transition">
                        <td class="px-5 py-3.5">
                            <div class="font-bold lc-text-primary">{{ $s->user?->name ?? '-' }}</div>
                            <div class="text-xs lc-text-muted">{{ $s->user?->university ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="font-mono text-xs font-semibold lc-text-primary">{{ $s->user?->nim ?? '-' }}</div>
                            <div class="text-xs lc-text-muted">{{ $s->user?->class?->name ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-3.5 font-medium lc-text-primary">{{ $s->quiz?->title ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                {{ $s->computed_category }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-center font-extrabold lc-text-primary">{{ $s->computed_average }} / 3.0</td>
                        <td class="px-5 py-3.5 text-xs lc-text-secondary whitespace-nowrap">{{ $s->computed_duration }}</td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2.5">
                            <a href="{{ route('dosen.quiz-sessions.show', $s) }}" class="text-flame-500 hover:underline font-bold text-xs">Detail</a>
                            @if ($s->finished_at === null)
                                <form method="POST" action="{{ route('dosen.quiz-sessions.force-finish', $s) }}" class="inline"
                                      onsubmit="return confirm('Tutup paksa sesi mahasiswa ini?')">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-amber-500 hover:underline font-semibold text-xs cursor-pointer">Tutup Paksa</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('dosen.quiz-sessions.destroy', $s) }}" class="inline"
                                  onsubmit="return confirm('Hapus sesi hasil kuis ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline font-semibold text-xs cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center lc-text-secondary">Belum ada hasil kuis mahasiswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>{{ $sessions->links() }}</div>
@endsection
