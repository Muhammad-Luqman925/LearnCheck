@extends('layouts.dosen', ['title' => $classModel->exists ? 'Ubah Kelas' : 'Tambah Kelas', 'header' => $classModel->exists ? 'Ubah Kelas' : 'Tambah Kelas'])

@section('content')
<div class="max-w-xl bento-card p-6 sm:p-8">
    <form method="POST" action="{{ $classModel->exists ? route('dosen.classes.update', $classModel) : route('dosen.classes.store') }}" class="space-y-4">
        @csrf
        @if ($classModel->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Nama Kelas *</label>
            <input type="text" name="name" value="{{ old('name', $classModel->name) }}" required maxlength="100" class="lc-input" placeholder="Contoh: Fisika A 2025">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Jurusan / Program Studi *</label>
            <select name="major_id" required class="lc-input">
                <option value="">-- Pilih Jurusan --</option>
                @foreach ($majors as $m)
                    <option value="{{ $m->id }}" @selected((string)old('major_id', $classModel->major_id) === (string)$m->id)>{{ $m->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="lc-btn-primary">Simpan</button>
            <a href="{{ route('dosen.classes.index') }}" class="lc-btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
