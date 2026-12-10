@extends('layouts.dosen', ['title' => 'Daftar Kelas', 'header' => 'Master Data — Kelas'])

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari kelas..."
               class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm w-56">
        <select name="major_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Jurusan</option>
            @foreach ($majors as $m)
                <option value="{{ $m->id }}" @selected((string)$majorId === (string)$m->id)>{{ $m->name }}</option>
            @endforeach
        </select>
        <button class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium">Filter</button>
    </form>
    <a href="{{ route('dosen.classes.create') }}" class="px-4 py-2 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white text-sm font-semibold text-center">
        + Tambah Kelas
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
            <tr>
                <th class="px-4 py-3 font-semibold">ID</th>
                <th class="px-4 py-3 font-semibold">Nama Kelas</th>
                <th class="px-4 py-3 font-semibold">Jurusan</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($classes as $c)
                <tr>
                    <td class="px-4 py-3 text-slate-500">{{ $c->id }}</td>
                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $c->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $c->major?->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('dosen.classes.edit', $c) }}" class="text-[#2A8E9E] hover:underline font-medium">Ubah</a>
                        <form method="POST" action="{{ route('dosen.classes.destroy', $c) }}" class="inline" onsubmit="return confirm('Hapus kelas ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada data kelas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $classes->links() }}</div>
@endsection
