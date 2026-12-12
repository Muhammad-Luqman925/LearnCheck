@extends('layouts.dosen', ['title' => 'Daftar Topik', 'header' => 'Daftar Topik'])

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <form method="GET" class="flex gap-2 w-full sm:w-auto">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama topik..."
               class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm w-full sm:w-64">
        <button class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium">Cari</button>
    </form>
    <a href="{{ route('dosen.topics.create') }}"
       class="px-4 py-2 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white text-sm font-semibold text-center">
        + Tambah Topik
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
            <tr>
                <th class="px-4 py-3 font-semibold">Nama Topik</th>
                <th class="px-4 py-3 font-semibold">Deskripsi</th>
                <th class="px-4 py-3 font-semibold text-center">Jumlah Soal</th>
                <th class="px-4 py-3 font-semibold text-center">Status</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($topics as $topic)
                <tr class="hover:bg-slate-50/70">
                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $topic->name }}</td>
                    <td class="px-4 py-3 text-slate-600 max-w-md truncate">{{ $topic->description ?: '-' }}</td>
                    <td class="px-4 py-3 text-center">{{ $topic->questions_count }}</td>
                    <td class="px-4 py-3 text-center">
                        <form method="POST" action="{{ route('dosen.topics.toggle', $topic) }}">
                            @csrf @method('PATCH')
                            <button class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $topic->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ $topic->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                        <a href="{{ route('dosen.topics.edit', $topic) }}" class="text-[#2A8E9E] hover:underline font-medium">Ubah</a>
                        <form method="POST" action="{{ route('dosen.topics.destroy', $topic) }}" class="inline"
                              onsubmit="return confirm('Hapus topik ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada data topik.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $topics->links() }}</div>
@endsection
