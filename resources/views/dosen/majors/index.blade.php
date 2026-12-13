@extends('layouts.dosen', ['title' => 'Daftar Jurusan', 'header' => 'Master Data — Jurusan'])

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari jurusan..."
               class="lc-input w-64">
        <button type="submit" class="lc-btn-secondary">Cari</button>
    </form>
    <a href="{{ route('dosen.majors.create') }}" class="lc-btn-primary">
        <span>+ Tambah Jurusan</span>
    </a>
</div>

<div class="bento-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[var(--surface-elevated)] border-b lc-border text-xs uppercase tracking-wider lc-text-muted">
                <tr>
                    <th class="px-5 py-3.5 font-semibold w-20">ID</th>
                    <th class="px-5 py-3.5 font-semibold">Nama Jurusan / Program Studi</th>
                    <th class="px-5 py-3.5 font-semibold text-center">Jumlah Kelas</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y lc-border">
                @forelse ($majors as $m)
                    <tr class="hover:bg-[var(--surface-elevated)]/60 transition">
                        <td class="px-5 py-3.5 lc-text-muted font-mono text-xs">#{{ $m->id }}</td>
                        <td class="px-5 py-3.5 font-bold lc-text-primary">{{ $m->name }}</td>
                        <td class="px-5 py-3.5 text-center font-semibold lc-text-primary">{{ $m->classes_count }}</td>
                        <td class="px-5 py-3.5 text-right space-x-2.5">
                            <a href="{{ route('dosen.majors.edit', $m) }}" class="text-flame-500 hover:underline font-semibold text-xs">Ubah</a>
                            <form method="POST" action="{{ route('dosen.majors.destroy', $m) }}" class="inline" onsubmit="return confirm('Hapus jurusan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline font-semibold text-xs cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-10 text-center lc-text-secondary">Belum ada data jurusan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>{{ $majors->links() }}</div>
@endsection
