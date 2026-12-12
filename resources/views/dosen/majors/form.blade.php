@extends('layouts.dosen', ['title' => $major->exists ? 'Ubah Jurusan' : 'Tambah Jurusan', 'header' => $major->exists ? 'Ubah Jurusan' : 'Tambah Jurusan'])

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
    <form method="POST" action="{{ $major->exists ? route('dosen.majors.update', $major) : route('dosen.majors.store') }}" class="space-y-4">
        @csrf
        @if ($major->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Jurusan *</label>
            <input type="text" name="name" value="{{ old('name', $major->name) }}" required maxlength="100"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('dosen.majors.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
