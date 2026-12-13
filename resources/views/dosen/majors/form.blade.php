@extends('layouts.dosen', ['title' => $major->exists ? 'Ubah Jurusan' : 'Tambah Jurusan', 'header' => $major->exists ? 'Ubah Jurusan' : 'Tambah Jurusan'])

@section('content')
<div class="max-w-xl bento-card p-6 sm:p-8">
    <form method="POST" action="{{ $major->exists ? route('dosen.majors.update', $major) : route('dosen.majors.store') }}" class="space-y-4">
        @csrf
        @if ($major->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Nama Jurusan / Program Studi *</label>
            <input type="text" name="name" value="{{ old('name', $major->name) }}" required maxlength="100" class="lc-input" placeholder="Contoh: Pendidikan Fisika">
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="lc-btn-primary">Simpan</button>
            <a href="{{ route('dosen.majors.index') }}" class="lc-btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
