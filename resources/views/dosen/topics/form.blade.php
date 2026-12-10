@extends('layouts.dosen', ['title' => $topic->exists ? 'Ubah Topik' : 'Tambah Topik', 'header' => $topic->exists ? 'Ubah Topik' : 'Tambah Topik'])

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
    <form method="POST" action="{{ $topic->exists ? route('dosen.topics.update', $topic) : route('dosen.topics.store') }}" class="space-y-4">
        @csrf
        @if ($topic->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Topik *</label>
            <input type="text" name="name" value="{{ old('name', $topic->name) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Topik</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $topic->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Feedback Umum</label>
            <textarea name="feedback" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('feedback', $topic->feedback) }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $topic->is_active)) class="rounded border-slate-300 text-[#2A8E9E]">
            <span>Aktifkan Topik Ini</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('dosen.topics.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
