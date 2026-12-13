@extends('layouts.dosen', ['title' => 'Daftar Topik', 'header' => 'Daftar Topik Fisika'])

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <form method="GET" class="flex gap-2 w-full sm:w-auto">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama topik..."
               class="lc-input w-full sm:w-72">
        <button type="submit" class="lc-btn-secondary">Cari</button>
    </form>
    <a href="{{ route('dosen.topics.create') }}" class="lc-btn-primary">
        <span>+ Tambah Topik</span>
    </a>
</div>

<div class="bento-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[var(--surface-elevated)] border-b lc-border text-xs uppercase tracking-wider lc-text-muted">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Nama Topik</th>
                    <th class="px-5 py-3.5 font-semibold">Deskripsi</th>
                    <th class="px-5 py-3.5 font-semibold text-center">Jumlah Soal</th>
                    <th class="px-5 py-3.5 font-semibold text-center">Status</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y lc-border">
                @forelse ($topics as $topic)
                    <tr class="hover:bg-[var(--surface-elevated)]/60 transition">
                        <td class="px-5 py-3.5 font-bold lc-text-primary">{{ $topic->name }}</td>
                        <td class="px-5 py-3.5 lc-text-secondary max-w-md truncate">{{ $topic->description ?: '-' }}</td>
                        <td class="px-5 py-3.5 text-center font-semibold lc-text-primary">{{ $topic->questions_count }}</td>
                        <td class="px-5 py-3.5 text-center">
                            <form method="POST" action="{{ route('dosen.topics.toggle', $topic) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-3 py-1 rounded-full text-xs font-semibold border cursor-pointer {{ $topic->is_active ? 'bg-emerald-500/15 text-emerald-500 border-emerald-500/25' : 'bg-red-500/15 text-red-500 border-red-500/25' }}">
                                    {{ $topic->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('dosen.topics.edit', $topic) }}" class="text-flame-500 hover:underline font-semibold text-xs">Ubah</a>
                            <form method="POST" action="{{ route('dosen.topics.destroy', $topic) }}" class="inline"
                                  onsubmit="return confirm('Hapus topik ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline font-semibold text-xs cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center lc-text-secondary">Belum ada data topik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>{{ $topics->links() }}</div>
@endsection
