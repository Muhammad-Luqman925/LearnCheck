@extends('layouts.dosen', ['title' => 'Daftar Kuis', 'header' => 'Daftar Kuis'])

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <form method="GET" class="flex gap-2 w-full sm:w-auto">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul atau kode kuis..."
               class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm w-full sm:w-64">
        <button class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium">Cari</button>
    </form>
    <a href="{{ route('dosen.quizzes.create') }}"
       class="px-4 py-2 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white text-sm font-semibold text-center">
        + Buat Kuis
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
            <tr>
                <th class="px-4 py-3 font-semibold">Judul Kuis</th>
                <th class="px-4 py-3 font-semibold">Kode Akses</th>
                <th class="px-4 py-3 font-semibold">Durasi</th>
                <th class="px-4 py-3 font-semibold">Topik</th>
                <th class="px-4 py-3 font-semibold text-center">Status</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($quizzes as $quiz)
                <tr class="hover:bg-slate-50/70">
                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $quiz->title }}</td>
                    <td class="px-4 py-3">
                        <button type="button" onclick="navigator.clipboard.writeText('{{ $quiz->access_code }}')"
                                title="Klik untuk salin kode"
                                class="px-2.5 py-1 rounded-md bg-amber-100 text-amber-800 font-mono text-xs font-bold hover:bg-amber-200">
                            {{ $quiz->access_code }}
                        </button>
                    </td>
                    <td class="px-4 py-3 text-slate-700">{{ $quiz->duration ? round($quiz->duration / 60) . ' menit' : '-' }}</td>
                    <td class="px-4 py-3 text-slate-600">
                        <div class="flex flex-wrap gap-1">
                            @foreach ($quiz->topics as $t)
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs">{{ $t->name }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <form method="POST" action="{{ route('dosen.quizzes.toggle', $quiz) }}">
                            @csrf @method('PATCH')
                            <button class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $quiz->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ $quiz->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                        <a href="{{ route('dosen.quizzes.edit', $quiz) }}" class="text-[#2A8E9E] hover:underline font-medium">Ubah</a>
                        <form method="POST" action="{{ route('dosen.quizzes.destroy', $quiz) }}" class="inline"
                              onsubmit="return confirm('Hapus kuis ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada kuis.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $quizzes->links() }}</div>
@endsection
