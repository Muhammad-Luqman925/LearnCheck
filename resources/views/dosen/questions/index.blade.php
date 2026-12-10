@extends('layouts.dosen', ['title' => 'Kumpulan Soal', 'header' => 'Kumpulan Soal'])

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode / pertanyaan..."
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm w-56">
        <select name="topic_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Topik</option>
            @foreach ($topics as $t)
                <option value="{{ $t->id }}" @selected((string)$topicId === (string)$t->id)>{{ $t->name }}</option>
            @endforeach
        </select>
        <select name="difficulty" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Kesulitan</option>
            @foreach (['mudah' => 'Mudah', 'sedang' => 'Sedang', 'sulit' => 'Sulit'] as $k => $v)
                <option value="{{ $k }}" @selected($difficulty === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium">Filter</button>
    </form>

    <div class="flex gap-2">
        <a href="{{ route('dosen.questions.import') }}" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
            📥 Import Excel
        </a>
        <a href="{{ route('dosen.questions.create') }}" class="px-4 py-2 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white text-sm font-semibold">
            + Tambah Soal
        </a>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
            <tr>
                <th class="px-4 py-3 font-semibold">Kode</th>
                <th class="px-4 py-3 font-semibold">Topik</th>
                <th class="px-4 py-3 font-semibold">Pertanyaan</th>
                <th class="px-4 py-3 font-semibold text-center">Kesulitan</th>
                <th class="px-4 py-3 font-semibold text-center">Aktif</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($questions as $q)
                @php
                    $diffClass = match($q->difficulty) {
                        'mudah' => 'bg-emerald-100 text-emerald-700',
                        'sedang' => 'bg-amber-100 text-amber-700',
                        'sulit' => 'bg-red-100 text-red-700',
                        default => 'bg-slate-100 text-slate-700',
                    };
                @endphp
                <tr class="hover:bg-slate-50/70">
                    <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">{{ $q->name ?: '-' }}</td>
                    <td class="px-4 py-3 text-slate-700 whitespace-nowrap">{{ $q->topic?->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-slate-600 max-w-md truncate">{{ $q->question_text }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $diffClass }}">{{ ucfirst($q->difficulty) }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <form method="POST" action="{{ route('dosen.questions.toggle', $q) }}">
                            @csrf @method('PATCH')
                            <button class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $q->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ $q->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                        <a href="{{ route('dosen.questions.edit', $q) }}" class="text-[#2A8E9E] hover:underline font-medium">Ubah</a>
                        <form method="POST" action="{{ route('dosen.questions.destroy', $q) }}" class="inline"
                              onsubmit="return confirm('Hapus soal ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada soal.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $questions->links() }}</div>
@endsection
