@extends('layouts.dosen', [
    'title' => 'Kelola Dosen & Admin',
    'header' => 'Manajemen Akun Dosen & Admin',
    'breadcrumbs' => [
        ['label' => 'Administrasi'],
        ['label' => 'Kelola Dosen & Admin'],
    ],
])

@section('content')
<div class="bento-card p-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2.5">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, institusi..."
               class="lc-input w-full sm:w-64 !py-2">
        <select name="role" class="lc-input w-full sm:w-44 !py-2">
            <option value="">Semua Role</option>
            <option value="admin" @selected($role === 'admin')>Admin</option>
            <option value="dosen" @selected($role === 'dosen')>Dosen</option>
        </select>
        <button type="submit" class="lc-btn-secondary !py-2">Filter</button>
    </form>

    <a href="{{ route('dosen.users.create') }}" class="lc-btn-primary !py-2 whitespace-nowrap">
        <span>+ Tambah Dosen / Admin</span>
    </a>
</div>

<div class="bento-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[var(--surface-elevated)] border-b lc-border text-xs uppercase tracking-wider lc-text-muted">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Nama & Email</th>
                    <th class="px-5 py-3.5 font-semibold">Institusi</th>
                    <th class="px-5 py-3.5 font-semibold text-center">Role</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y lc-border">
                @forelse ($users as $u)
                    <tr class="hover:bg-[var(--surface-elevated)]/60 transition">
                        <td class="px-5 py-3.5">
                            <div class="font-bold lc-text-primary flex items-center gap-2">
                                <span>{{ $u->name }}</span>
                                @if ((int) auth()->id() === (int) $u->id)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-500 border border-emerald-500/25">Anda</span>
                                @endif
                            </div>
                            <div class="text-xs lc-text-muted">{{ $u->email }}</div>
                        </td>
                        <td class="px-5 py-3.5 lc-text-secondary">{{ $u->university ?: '-' }}</td>
                        <td class="px-5 py-3.5 text-center">
                            @if ($u->role === 'admin')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-flame-500/15 text-flame-500 border border-flame-500/25">Admin</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-500/15 text-sky-500 border border-sky-500/25">Dosen</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2.5">
                            <a href="{{ route('dosen.users.edit', $u) }}" class="text-flame-500 hover:underline font-semibold text-xs">Ubah</a>
                            @if ((int) auth()->id() !== (int) $u->id)
                                <form method="POST" action="{{ route('dosen.users.destroy', $u) }}" class="inline"
                                      onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline font-semibold text-xs cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-10 text-center lc-text-secondary">Belum ada data akun dosen atau admin.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>{{ $users->links() }}</div>
@endsection
