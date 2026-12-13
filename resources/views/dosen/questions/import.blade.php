@extends('layouts.dosen', ['title' => 'Import Soal Excel', 'header' => 'Import Soal 4-Tier dari Excel / CSV'])

@section('content')
<div class="max-w-2xl bento-card p-6 sm:p-8 space-y-6">
    <div>
        <span class="text-xs font-bold uppercase tracking-widest text-flame-500">Batch Upload</span>
        <h2 class="text-xl font-extrabold lc-text-primary mt-0.5">Unggah File Bank Soal 4-Tier</h2>
        <p class="text-sm lc-text-secondary mt-1 leading-relaxed">
            Pastikan file Excel (<code>.xlsx</code>, <code>.xls</code>) atau <code>.csv</code> memiliki header kolom:
            <code class="text-flame-500">topik, kode_soal, difficulty, pertanyaan, opsi_a..d, jawaban_benar, alasan_a..d, alasan_benar</code>.
        </p>
    </div>

    <div class="bento-elevated p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="text-xs sm:text-sm lc-text-secondary">
            Belum memiliki template format kolom? Unduh contoh resmi di sini.
        </div>
        <a href="{{ route('dosen.questions.import.sample') }}" class="lc-btn-secondary !text-xs shrink-0">
            <span>📄 Download Contoh Format</span>
        </a>
    </div>

    <form method="POST" action="{{ route('dosen.questions.import.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Pilih File Excel / CSV *</label>
            <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="lc-input cursor-pointer">
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="lc-btn-primary">
                <span>📥 Mulai Import Soal</span>
            </button>
            <a href="{{ route('dosen.questions.index') }}" class="lc-btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
