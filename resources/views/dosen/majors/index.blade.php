@extends('layouts.dosen', ['title' => 'Daftar Jurusan', 'header' => 'Master Data — Jurusan'])

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari jurusan..."
               class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm w-64">
        <button class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium">Cari</button>
    </form>
    <a href="{{ route('dosen.majors.create') }}" class="px-4 py-2 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white text-sm font-semibold text-center">
        + Tambah Jurusan
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
            <tr>
                <th class="px-4 py-3 font-semibold">ID</th>
                <th class="px-4 py-3 font-semibold">Nama Jurusan</th>
                <th class="px-4 py-3 font-semibold text-center">Jumlah Kelas</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($majors as $m)
                <tr>
                    <td class="px-4 py-3 text-slate-500">{{ $m->id }}</td>
                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $m->name }}</td>
                    <td class="px-4 py-3 text-center">{{ $m->classes_count }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('dosen.majors.edit', $m) }}" class="text-[#2A8E9E] hover:underline font-medium">Ubah</a>
                        <form method="POST" action="{{ route('dosen.majors.destroy', $m) }}" class="inline" onsubmit="return confirm('Hapus jurusan ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada data jurusan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $majors->links() }}</div>
@endsection
