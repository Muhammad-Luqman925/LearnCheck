@extends('layouts.dosen', ['title' => $student->exists ? 'Ubah Mahasiswa' : 'Tambah Mahasiswa', 'header' => $student->exists ? 'Ubah Data Mahasiswa' : 'Tambah Mahasiswa'])

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
    <form method="POST" action="{{ $student->exists ? route('dosen.mahasiswa.update', $student) : route('dosen.mahasiswa.store') }}" class="space-y-4">
        @csrf
        @if ($student->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama *</label>
                <input type="text" name="name" value="{{ old('name', $student->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">NIM *</label>
                <input type="text" name="nim" value="{{ old('nim', $student->nim) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email', $student->email) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Universitas</label>
                <input type="text" name="university" value="{{ old('university', $student->university) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Program Studi</label>
                <select name="major_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih Jurusan --</option>
                    @foreach ($majors as $m)
                        <option value="{{ $m->id }}" @selected((string)old('major_id', $student->major_id) === (string)$m->id)>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kelas</label>
                <select name="class_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($classes as $c)
                        <option value="{{ $c->id }}" @selected((string)old('class_id', $student->class_id) === (string)$c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">
                Password {{ $student->exists ? '(kosongkan jika tidak diubah)' : '*' }}
            </label>
            <input type="password" name="password" {{ $student->exists ? '' : 'required' }} minlength="8"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('dosen.mahasiswa.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
