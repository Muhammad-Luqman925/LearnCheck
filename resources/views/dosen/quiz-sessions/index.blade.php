@extends('layouts.dosen', ['title' => 'Hasil Kuis Mahasiswa', 'header' => 'Daftar Hasil Kuis Mahasiswa'])

@section('content')
<div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-3">
    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <div class="lg:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Mahasiswa / NIM / Univ</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Nama, NIM, Universitas..."
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Jurusan</label>
            <select name="major_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua</option>
                @foreach ($majors as $m)
                    <option value="{{ $m->id }}" @selected((string)$majorId === (string)$m->id)>{{ $m->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Kelas</label>
            <select name="class_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua</option>
                @foreach ($classes as $c)
                    <option value="{{ $c->id }}" @selected((string)$classId === (string)$c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Kuis</label>
            <select name="quiz_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua</option>
                @foreach ($quizzes as $qz)
                    <option value="{{ $qz->id }}" @selected((string)$quizId === (string)$qz->id)>{{ $qz->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button class="flex-1 px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium">Filter</button>
            <a href="{{ route('dosen.quiz-sessions.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-sm text-slate-600">Reset</a>
        </div>
    </form>

    <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100">
        <a href="{{ route('dosen.quiz-sessions.index', array_merge(request()->query(), ['today' => $today ? 0 : 1])) }}"
           class="text-xs font-semibold px-3 py-1.5 rounded-lg border {{ $today ? 'bg-[#2A8E9E] text-white border-[#2A8E9E]' : 'bg-white text-slate-600 border-slate-300' }}">
            {{ $today ? '✓ Kuis Hari Ini' : 'Filter Kuis Hari Ini' }}
        </a>

        <a href="{{ route('dosen.quiz-sessions.export', request()->only(['quiz_id', 'major_id', 'class_id'])) }}"
           class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
            ⬇️ Download Rekap Excel
        </a>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
            <tr>
                <th class="px-4 py-3 font-semibold">Mahasiswa</th>
                <th class="px-4 py-3 font-semibold">NIM / Kelas</th>
                <th class="px-4 py-3 font-semibold">Kuis</th>
                <th class="px-4 py-3 font-semibold text-center">Kategori (Opsi B)</th>
                <th class="px-4 py-3 font-semibold text-center">Rata-rata</th>
                <th class="px-4 py-3 font-semibold">Durasi</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($sessions as $s)
                @php
                    $badgeClass = match($s->computed_color) {
                        'green' => 'bg-emerald-100 text-emerald-700',
                        'yellow' => 'bg-amber-100 text-amber-700',
                        'orange' => 'bg-orange-100 text-orange-700',
                        'red' => 'bg-red-100 text-red-700',
                        default => 'bg-slate-100 text-slate-600',
                    };
                @endphp
                <tr class="hover:bg-slate-50/70">
                    <td class="px-4 py-3">
                        <div class="font-semibold text-slate-900">{{ $s->user?->name ?? '-' }}</div>
                        <div class="text-xs text-slate-500">{{ $s->user?->university ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-mono text-xs text-slate-800">{{ $s->user?->nim ?? '-' }}</div>
                        <div class="text-xs text-slate-500">{{ $s->user?->class?->name ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3 text-slate-700">{{ $s->quiz?->title ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                            {{ $s->computed_category }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center font-semibold text-slate-800">{{ $s->computed_average }} / 3.0</td>
                    <td class="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">{{ $s->computed_duration }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                        <a href="{{ route('dosen.quiz-sessions.show', $s) }}" class="text-[#2A8E9E] hover:underline font-semibold">Detail</a>
                        <form method="POST" action="{{ route('dosen.quiz-sessions.destroy', $s) }}" class="inline"
                              onsubmit="return confirm('Hapus sesi hasil kuis ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Belum ada hasil kuis mahasiswa.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $sessions->links() }}</div>
@endsection
