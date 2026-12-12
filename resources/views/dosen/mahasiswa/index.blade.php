@extends('layouts.dosen', ['title' => 'Daftar Mahasiswa', 'header' => 'Manajemen Mahasiswa'])

@section('content')
<div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, NIM, email..."
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm w-56">
        <select name="university" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Universitas</option>
            @foreach ($universities as $u)
                <option value="{{ $u }}" @selected($university === $u)>{{ $u }}</option>
            @endforeach
        </select>
        <select name="major_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Jurusan</option>
            @foreach ($majors as $m)
                <option value="{{ $m->id }}" @selected((string)$majorId === (string)$m->id)>{{ $m->name }}</option>
            @endforeach
        </select>
        <select name="class_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Kelas</option>
            @foreach ($classes as $c)
                <option value="{{ $c->id }}" @selected((string)$classId === (string)$c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <button class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium">Filter</button>
    </form>

    <a href="{{ route('dosen.mahasiswa.create') }}"
       class="px-4 py-2 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white text-sm font-semibold text-center whitespace-nowrap">
        + Tambah Mahasiswa
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
            <tr>
                <th class="px-4 py-3 font-semibold">Nama & Email</th>
                <th class="px-4 py-3 font-semibold">NIM</th>
                <th class="px-4 py-3 font-semibold">Universitas</th>
                <th class="px-4 py-3 font-semibold">Jurusan / Kelas</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($students as $st)
                <tr class="hover:bg-slate-50/70">
                    <td class="px-4 py-3">
                        <div class="font-semibold text-slate-900">{{ $st->name }}</div>
                        <div class="text-xs text-slate-500">{{ $st->email }}</div>
                    </td>
                    <td class="px-4 py-3 font-mono text-xs text-slate-800">{{ $st->nim }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $st->university ?: '-' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $st->major?->name ?? '-' }} / {{ $st->class?->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                        <a href="{{ route('dosen.mahasiswa.edit', $st) }}" class="text-[#2A8E9E] hover:underline font-medium">Ubah</a>
                        <form method="POST" action="{{ route('dosen.mahasiswa.destroy', $st) }}" class="inline"
                              onsubmit="return confirm('Hapus akun mahasiswa ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada data mahasiswa.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $students->links() }}</div>
@endsection
