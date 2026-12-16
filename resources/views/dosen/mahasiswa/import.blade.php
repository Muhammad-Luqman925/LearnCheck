@extends('layouts.dosen', [
    'title' => 'Import Mahasiswa Excel',
    'header' => 'Import Data Mahasiswa dari Excel / CSV',
    'breadcrumbs' => [
        ['label' => 'Master Data'],
        ['label' => 'Mahasiswa / Siswa', 'url' => route('dosen.mahasiswa.index')],
        ['label' => 'Import Excel'],
    ],
])

@section('content')
<div class="max-w-2xl bento-card p-6 sm:p-8 space-y-6">
    <div>
        <p class="text-xs font-bold uppercase tracking-widest text-flame-500">Import Massal</p>
        <h2 class="text-lg font-extrabold lc-text-primary mt-0.5">Unggah File Excel atau CSV</h2>
        <p class="text-xs lc-text-secondary mt-1">
            Kolom yang didukung: <code class="font-mono text-flame-500">nama, nim, email, institusi, jurusan, kelas, password</code>.
            Jika <code class="font-mono">password</code> dikosongkan, password default otomatis adalah <code class="font-mono">password123</code>.
        </p>
    </div>

    <form method="POST" action="{{ route('dosen.mahasiswa.import.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider lc-text-muted mb-1.5">Pilih File (.xlsx, .xls, .csv)</label>
            <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="lc-input !py-2.5">
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-2">
            <button type="submit" class="lc-btn-primary">Mulai Import</button>
            <a href="{{ route('dosen.mahasiswa.import.sample') }}" class="lc-btn-secondary">Download Template CSV</a>
            <a href="{{ route('dosen.mahasiswa.index') }}" class="text-xs font-semibold lc-text-secondary hover:lc-text-primary ml-auto">Kembali</a>
        </div>
    </form>
</div>
@endsection
