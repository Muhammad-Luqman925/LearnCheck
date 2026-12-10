@extends('layouts.dosen', ['title' => 'Import Soal Excel', 'header' => 'Import Soal dari Excel / CSV'])

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-5">
    <div>
        <h2 class="text-base font-bold text-slate-900">Unggah File Bank Soal</h2>
        <p class="text-sm text-slate-500 mt-1">
            Pastikan file Excel (<code>.xlsx</code>, <code>.xls</code>) atau <code>.csv</code> memiliki header kolom:
            <code>topik, kode_soal, difficulty, pertanyaan, opsi_a..d, jawaban_benar, alasan_a..d, alasan_benar</code>.
        </p>
    </div>

    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-between gap-4">
        <div class="text-sm text-slate-700">Belum punya template? Unduh contoh format terlebih dahulu.</div>
        <a href="{{ route('dosen.questions.import.sample') }}"
           class="px-3.5 py-2 rounded-lg bg-white border border-slate-300 hover:bg-slate-100 text-xs font-semibold text-slate-700 whitespace-nowrap">
            📄 Download Contoh Format
        </a>
    </div>

    <form method="POST" action="{{ route('dosen.questions.import.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Pilih File Excel / CSV *</label>
            <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
        </div>

        <div class="flex gap-3">
            <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                📥 Mulai Import
            </button>
            <a href="{{ route('dosen.questions.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm">Kembali</a>
        </div>
    </form>
</div>
@endsection
