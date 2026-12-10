@extends('layouts.dosen', ['title' => $quiz->exists ? 'Ubah Kuis' : 'Buat Kuis', 'header' => $quiz->exists ? 'Ubah Kuis' : 'Buat Kuis'])

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
    <form method="POST" action="{{ $quiz->exists ? route('dosen.quizzes.update', $quiz) : route('dosen.quizzes.store') }}" class="space-y-4">
        @csrf
        @if ($quiz->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Judul Kuis *</label>
            <input type="text" name="title" value="{{ old('title', $quiz->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
            <textarea name="description" rows="2" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $quiz->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Durasi (menit) *</label>
                <input type="number" name="duration_minutes" min="1" max="180" required
                       value="{{ old('duration_minutes', $quiz->duration ? round($quiz->duration / 60) : 10) }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kode Akses (opsional)</label>
                <input type="text" name="access_code" maxlength="20" value="{{ old('access_code', $quiz->access_code) }}"
                       placeholder="Kosongkan untuk otomatis"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm uppercase font-mono">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Pilih Topik *</label>
            @php $checkedTopics = old('topics', $selectedTopics); @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-56 overflow-y-auto p-3 rounded-lg border border-slate-200 bg-slate-50/50">
                @foreach ($topics as $t)
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="topics[]" value="{{ $t->id }}" @checked(in_array($t->id, $checkedTopics))
                               class="rounded border-slate-300 text-[#2A8E9E]">
                        <span>{{ $t->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $quiz->is_active)) class="rounded border-slate-300 text-[#2A8E9E]">
            <span>Aktifkan Kuis Ini</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('dosen.quizzes.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
