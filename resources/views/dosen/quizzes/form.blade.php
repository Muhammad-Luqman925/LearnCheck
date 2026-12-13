@extends('layouts.dosen', ['title' => $quiz->exists ? 'Ubah Kuis' : 'Buat Kuis', 'header' => $quiz->exists ? 'Ubah Konfigurasi Kuis' : 'Buat Kuis Baru'])

@section('content')
<div class="max-w-2xl bento-card p-6 sm:p-8">
    <form method="POST" action="{{ $quiz->exists ? route('dosen.quizzes.update', $quiz) : route('dosen.quizzes.store') }}" class="space-y-5">
        @csrf
        @if ($quiz->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Judul Kuis *</label>
            <input type="text" name="title" value="{{ old('title', $quiz->title) }}" required class="lc-input" placeholder="Contoh: Evaluasi Mekanika & Dinamika">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Deskripsi</label>
            <textarea name="description" rows="2" class="lc-input" placeholder="Instruksi singkat untuk peserta...">{{ old('description', $quiz->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Durasi Pengerjaan (Menit) *</label>
                <input type="number" name="duration_minutes" min="1" max="180" required
                       value="{{ old('duration_minutes', $quiz->duration ? round($quiz->duration / 60) : 15) }}"
                       class="lc-input">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Kode Akses (Opsional)</label>
                <input type="text" name="access_code" maxlength="20" value="{{ old('access_code', $quiz->access_code) }}"
                       placeholder="Kosongkan untuk kode otomatis"
                       class="lc-input uppercase font-mono">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-2">Pilih Topik yang Diujikan *</label>
            @php $checkedTopics = old('topics', $selectedTopics); @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-60 overflow-y-auto p-4 bento-elevated">
                @foreach ($topics as $t)
                    <label class="flex items-center gap-2.5 text-sm lc-text-primary cursor-pointer">
                        <input type="checkbox" name="topics[]" value="{{ $t->id }}" @checked(in_array($t->id, $checkedTopics))
                               class="rounded border-stone-400 text-flame-500 focus:ring-flame-500">
                        <span>{{ $t->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm lc-text-primary cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $quiz->exists ? $quiz->is_active : true)) class="rounded border-stone-400 text-flame-500 focus:ring-flame-500">
            <span>Aktifkan Kuis Ini di Katalog Peserta</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="lc-btn-primary">Simpan Kuis</button>
            <a href="{{ route('dosen.quizzes.index') }}" class="lc-btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
