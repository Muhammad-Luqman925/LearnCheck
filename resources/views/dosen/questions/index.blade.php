@extends('layouts.dosen', ['title' => 'Kumpulan Soal', 'header' => 'Bank Soal Diagnostik 4-Tier'])

@section('content')
<div class="bento-card p-4 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2.5">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode / pertanyaan..."
               class="lc-input w-full sm:w-56 !py-2">
        <select name="topic_id" class="lc-input w-full sm:w-48 !py-2">
            <option value="">Semua Topik</option>
            @foreach ($topics as $t)
                <option value="{{ $t->id }}" @selected((string)$topicId === (string)$t->id)>{{ $t->name }}</option>
            @endforeach
        </select>
        <select name="difficulty" class="lc-input w-full sm:w-44 !py-2">
            <option value="">Semua Kesulitan</option>
            @foreach (['mudah' => 'Mudah', 'sedang' => 'Sedang', 'sulit' => 'Sulit'] as $k => $v)
                <option value="{{ $k }}" @selected($difficulty === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button type="submit" class="lc-btn-secondary !py-2">Filter</button>
    </form>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('dosen.questions.import') }}" class="lc-btn-secondary !py-2">
            <span>📥 Import Excel</span>
        </a>
        <a href="{{ route('dosen.questions.create') }}" class="lc-btn-primary !py-2">
            <span>+ Tambah Soal</span>
        </a>
    </div>
</div>

<div class="bento-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[var(--surface-elevated)] border-b lc-border text-xs uppercase tracking-wider lc-text-muted">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Kode</th>
                    <th class="px-5 py-3.5 font-semibold">Topik</th>
                    <th class="px-5 py-3.5 font-semibold">Pertanyaan</th>
                    <th class="px-5 py-3.5 font-semibold text-center">Kesulitan</th>
                    <th class="px-5 py-3.5 font-semibold text-center">Aktif</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y lc-border">
                @forelse ($questions as $q)
                    @php
                        $diffClass = match($q->difficulty) {
                            'mudah' => 'bg-emerald-500/15 text-emerald-500 border-emerald-500/25',
                            'sedang' => 'bg-amber-500/15 text-amber-500 border-amber-500/25',
                            'sulit' => 'bg-red-500/15 text-red-500 border-red-500/25',
                            default => 'bg-stone-500/15 lc-text-secondary border-stone-500/20',
                        };
                    @endphp
                    <tr class="hover:bg-[var(--surface-elevated)]/60 transition">
                        <td class="px-5 py-3.5 font-mono text-xs font-bold lc-text-primary whitespace-nowrap">{{ $q->name ?: '-' }}</td>
                        <td class="px-5 py-3.5 font-semibold lc-text-primary whitespace-nowrap">{{ $q->topic?->name ?? '-' }}</td>
                        <td class="px-5 py-3.5 lc-text-secondary max-w-md truncate">{{ $q->question_text }}</td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $diffClass }}">{{ ucfirst($q->difficulty) }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <form method="POST" action="{{ route('dosen.questions.toggle', $q) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-2.5 py-0.5 rounded-full text-xs font-semibold border cursor-pointer {{ $q->is_active ? 'bg-emerald-500/15 text-emerald-500 border-emerald-500/25' : 'bg-red-500/15 text-red-500 border-red-500/25' }}">
                                    {{ $q->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('dosen.questions.edit', $q) }}" class="text-flame-500 hover:underline font-semibold text-xs">Ubah</a>
                            <form method="POST" action="{{ route('dosen.questions.destroy', $q) }}" class="inline"
                                  onsubmit="return confirm('Hapus soal ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline font-semibold text-xs cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center lc-text-secondary">Belum ada butir soal.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>{{ $questions->links() }}</div>
@endsection
