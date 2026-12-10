@extends('layouts.dosen', ['title' => $classModel->exists ? 'Ubah Kelas' : 'Tambah Kelas', 'header' => $classModel->exists ? 'Ubah Kelas' : 'Tambah Kelas'])

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
    <form method="POST" action="{{ $classModel->exists ? route('dosen.classes.update', $classModel) : route('dosen.classes.store') }}" class="space-y-4">
        @csrf
        @if ($classModel->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kelas *</label>
            <input type="text" name="name" value="{{ old('name', $classModel->name) }}" required maxlength="100"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Jurusan *</label>
            <select name="major_id" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                <option value="">-- Pilih Jurusan --</option>
                @foreach ($majors as $m)
                    <option value="{{ $m->id }}" @selected((string)old('major_id', $classModel->major_id) === (string)$m->id)>{{ $m->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('dosen.classes.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
