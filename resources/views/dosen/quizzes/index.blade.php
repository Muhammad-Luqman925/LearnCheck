@extends('layouts.dosen', ['title' => 'Daftar Kuis', 'header' => 'Manajemen Kuis Adaptif'])

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <form method="GET" class="flex gap-2 w-full sm:w-auto">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul atau kode kuis..."
               class="lc-input w-full sm:w-72">
        <button type="submit" class="lc-btn-secondary">Cari</button>
    </form>
    <a href="{{ route('dosen.quizzes.create') }}" class="lc-btn-primary">
        <span>+ Buat Kuis Baru</span>
    </a>
</div>

<div class="bento-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[var(--surface-elevated)] border-b lc-border text-xs uppercase tracking-wider lc-text-muted">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Judul Kuis</th>
                    <th class="px-5 py-3.5 font-semibold">Kode Akses</th>
                    <th class="px-5 py-3.5 font-semibold">Durasi</th>
                    <th class="px-5 py-3.5 font-semibold">Topik Materi</th>
                    <th class="px-5 py-3.5 font-semibold text-center">Status</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y lc-border">
                @forelse ($quizzes as $quiz)
                    <tr class="hover:bg-[var(--surface-elevated)]/60 transition">
                        <td class="px-5 py-3.5 font-bold lc-text-primary">{{ $quiz->title }}</td>
                        <td class="px-5 py-3.5">
                            <button type="button" onclick="navigator.clipboard.writeText('{{ $quiz->access_code }}')"
                                    title="Klik untuk menyalin kode akses"
                                    class="px-2.5 py-1 rounded-lg bg-flame-500/15 text-flame-500 border border-flame-500/25 font-mono text-xs font-extrabold hover:bg-flame-500/25 cursor-pointer">
                                {{ $quiz->access_code }}
                            </button>
                        </td>
                        <td class="px-5 py-3.5 lc-text-secondary whitespace-nowrap">{{ $quiz->duration ? round($quiz->duration / 60) . ' menit' : '-' }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex flex-wrap gap-1">
                                @foreach ($quiz->topics as $t)
                                    <span class="px-2 py-0.5 rounded-md bg-[var(--surface-elevated)] border lc-border lc-text-secondary text-xs">{{ $t->name }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <form method="POST" action="{{ route('dosen.quizzes.toggle', $quiz) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-2.5 py-0.5 rounded-full text-xs font-semibold border cursor-pointer {{ $quiz->is_active ? 'bg-emerald-500/15 text-emerald-500 border-emerald-500/25' : 'bg-red-500/15 text-red-500 border-red-500/25' }}">
                                    {{ $quiz->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2.5">
                            <a href="{{ route('dosen.standings.index', ['quiz_id' => $quiz->id]) }}" class="text-amber-500 hover:underline font-semibold text-xs">🏆 Standing</a>
                            <a href="{{ route('dosen.quizzes.edit', $quiz) }}" class="text-flame-500 hover:underline font-semibold text-xs">Ubah</a>
                            <form method="POST" action="{{ route('dosen.quizzes.destroy', $quiz) }}" class="inline"
                                  onsubmit="return confirm('Hapus kuis ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline font-semibold text-xs cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center lc-text-secondary">Belum ada kuis yang dibuat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>{{ $quizzes->links() }}</div>
@endsection
