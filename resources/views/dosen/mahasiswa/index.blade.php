@extends('layouts.dosen', ['title' => 'Daftar Mahasiswa', 'header' => 'Manajemen Mahasiswa & Siswa'])

@section('content')
<div class="bento-card p-4 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2.5">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, NIM, email..."
               class="lc-input w-full sm:w-56 !py-2">
        <select name="university" class="lc-input w-full sm:w-48 !py-2">
            <option value="">Semua Institusi</option>
            @foreach ($universities as $u)
                <option value="{{ $u }}" @selected($university === $u)>{{ $u }}</option>
            @endforeach
        </select>
        <select name="major_id" class="lc-input w-full sm:w-44 !py-2">
            <option value="">Semua Jurusan</option>
            @foreach ($majors as $m)
                <option value="{{ $m->id }}" @selected((string)$majorId === (string)$m->id)>{{ $m->name }}</option>
            @endforeach
        </select>
        <select name="class_id" class="lc-input w-full sm:w-40 !py-2">
            <option value="">Semua Kelas</option>
            @foreach ($classes as $c)
                <option value="{{ $c->id }}" @selected((string)$classId === (string)$c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="lc-btn-secondary !py-2">Filter</button>
    </form>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('dosen.mahasiswa.import') }}" class="lc-btn-secondary !py-2 whitespace-nowrap">
            <span>Import Excel</span>
        </a>
        <a href="{{ route('dosen.mahasiswa.create') }}" class="lc-btn-primary !py-2 whitespace-nowrap">
            <span>+ Tambah Peserta</span>
        </a>
    </div>
</div>

<div class="bento-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[var(--surface-elevated)] border-b lc-border text-xs uppercase tracking-wider lc-text-muted">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Nama & Email</th>
                    <th class="px-5 py-3.5 font-semibold">NIM / NISN</th>
                    <th class="px-5 py-3.5 font-semibold">Institusi</th>
                    <th class="px-5 py-3.5 font-semibold">Jurusan / Kelas</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y lc-border">
                @forelse ($students as $st)
                    <tr class="hover:bg-[var(--surface-elevated)]/60 transition">
                        <td class="px-5 py-3.5">
                            <div class="font-bold lc-text-primary">{{ $st->name }}</div>
                            <div class="text-xs lc-text-muted">{{ $st->email }}</div>
                        </td>
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold lc-text-primary">{{ $st->nim }}</td>
                        <td class="px-5 py-3.5 lc-text-secondary">{{ $st->university ?: '-' }}</td>
                        <td class="px-5 py-3.5 lc-text-secondary">{{ $st->major?->name ?? '-' }} / {{ $st->class?->name ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2.5">
                            <a href="{{ route('dosen.mahasiswa.edit', $st) }}" class="text-flame-500 hover:underline font-semibold text-xs">Ubah</a>
                            <form method="POST" action="{{ route('dosen.mahasiswa.destroy', $st) }}" class="inline"
                                  onsubmit="return confirm('Hapus akun mahasiswa ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline font-semibold text-xs cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center lc-text-secondary">Belum ada data mahasiswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>{{ $students->links() }}</div>
@endsection
