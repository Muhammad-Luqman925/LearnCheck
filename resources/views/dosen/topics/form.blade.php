@extends('layouts.dosen', ['title' => $topic->exists ? 'Ubah Topik' : 'Tambah Topik', 'header' => $topic->exists ? 'Ubah Topik' : 'Tambah Topik'])

@section('content')
<div class="max-w-2xl bento-card p-6 sm:p-8">
    <form method="POST" action="{{ $topic->exists ? route('dosen.topics.update', $topic) : route('dosen.topics.store') }}" class="space-y-4">
        @csrf
        @if ($topic->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Nama Topik *</label>
            <input type="text" name="name" value="{{ old('name', $topic->name) }}" required class="lc-input" placeholder="Contoh: Hukum Newton">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Deskripsi Topik</label>
            <textarea name="description" rows="3" class="lc-input" placeholder="Ringkasan ruang lingkup materi...">{{ old('description', $topic->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Feedback Umum</label>
            <textarea name="feedback" rows="3" class="lc-input" placeholder="Catatan penguatan konsep untuk mahasiswa...">{{ old('feedback', $topic->feedback) }}</textarea>
        </div>

        <label class="inline-flex items-center gap-2 text-sm lc-text-primary cursor-pointer pt-1">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $topic->exists ? $topic->is_active : true)) class="rounded border-stone-400 text-flame-500 focus:ring-flame-500">
            <span>Aktifkan Topik Ini</span>
        </label>

        <div class="flex gap-3 pt-3">
            <button type="submit" class="lc-btn-primary">Simpan Topik</button>
            <a href="{{ route('dosen.topics.index') }}" class="lc-btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
