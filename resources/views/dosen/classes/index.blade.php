@extends('layouts.dosen', ['title' => 'Daftar Kelas', 'header' => 'Master Data — Kelas'])

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari kelas..."
               class="lc-input w-56">
        <select name="major_id" class="lc-input w-52">
            <option value="">Semua Jurusan</option>
            @foreach ($majors as $m)
                <option value="{{ $m->id }}" @selected((string)$majorId === (string)$m->id)>{{ $m->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="lc-btn-secondary">Filter</button>
    </form>
    <a href="{{ route('dosen.classes.create') }}" class="lc-btn-primary">
        <span>+ Tambah Kelas</span>
    </a>
</div>

<div class="bento-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[var(--surface-elevated)] border-b lc-border text-xs uppercase tracking-wider lc-text-muted">
                <tr>
                    <th class="px-5 py-3.5 font-semibold w-20">ID</th>
                    <th class="px-5 py-3.5 font-semibold">Nama Kelas</th>
                    <th class="px-5 py-3.5 font-semibold">Jurusan / Program Studi</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y lc-border">
                @forelse ($classes as $c)
                    <tr class="hover:bg-[var(--surface-elevated)]/60 transition">
                        <td class="px-5 py-3.5 lc-text-muted font-mono text-xs">#{{ $c->id }}</td>
                        <td class="px-5 py-3.5 font-bold lc-text-primary">{{ $c->name }}</td>
                        <td class="px-5 py-3.5 lc-text-secondary">{{ $c->major?->name ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-right space-x-2.5">
                            <a href="{{ route('dosen.classes.edit', $c) }}" class="text-flame-500 hover:underline font-semibold text-xs">Ubah</a>
                            <form method="POST" action="{{ route('dosen.classes.destroy', $c) }}" class="inline" onsubmit="return confirm('Hapus kelas ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline font-semibold text-xs cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-10 text-center lc-text-secondary">Belum ada data kelas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>{{ $classes->links() }}</div>
@endsection
