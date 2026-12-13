@extends('layouts.dosen', ['title' => $student->exists ? 'Ubah Mahasiswa' : 'Tambah Mahasiswa', 'header' => $student->exists ? 'Ubah Data Peserta' : 'Tambah Peserta Baru'])

@section('content')
<div class="max-w-2xl bento-card p-6 sm:p-8">
    <form method="POST" action="{{ $student->exists ? route('dosen.mahasiswa.update', $student) : route('dosen.mahasiswa.store') }}" class="space-y-4">
        @csrf
        @if ($student->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $student->name) }}" required class="lc-input">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">NIM / NISN *</label>
                <input type="text" name="nim" value="{{ old('nim', $student->nim) }}" required class="lc-input">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Email *</label>
                <input type="email" name="email" value="{{ old('email', $student->email) }}" required class="lc-input">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Universitas / Sekolah</label>
                <input type="text" name="university" value="{{ old('university', $student->university) }}" class="lc-input">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Program Studi / Jurusan</label>
                <select name="major_id" class="lc-input">
                    <option value="">-- Pilih Jurusan --</option>
                    @foreach ($majors as $m)
                        <option value="{{ $m->id }}" @selected((string)old('major_id', $student->major_id) === (string)$m->id)>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Kelas</label>
                <select name="class_id" class="lc-input">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($classes as $c)
                        <option value="{{ $c->id }}" @selected((string)old('class_id', $student->class_id) === (string)$c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">
                Password {{ $student->exists ? '(kosongkan jika tidak diubah)' : '*' }}
            </label>
            <input type="password" name="password" {{ $student->exists ? '' : 'required' }} minlength="8" class="lc-input">
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="lc-btn-primary">Simpan Data</button>
            <a href="{{ route('dosen.mahasiswa.index') }}" class="lc-btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
