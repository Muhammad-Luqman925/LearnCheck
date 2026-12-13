@extends('layouts.dosen', ['title' => $question->exists ? 'Ubah Soal' : 'Tambah Soal', 'header' => $question->exists ? 'Ubah Soal 4-Tier' : 'Tambah Soal 4-Tier'])

@section('content')
<div class="max-w-4xl bento-card p-6 sm:p-8">
    <form method="POST" action="{{ $question->exists ? route('dosen.questions.update', $question) : route('dosen.questions.store') }}" class="space-y-6">
        @csrf
        @if ($question->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Topik *</label>
                <select name="topic_id" required class="lc-input">
                    <option value="">-- Pilih Topik --</option>
                    @foreach ($topics as $t)
                        <option value="{{ $t->id }}" @selected((string)old('topic_id', $question->topic_id) === (string)$t->id)>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Kode / Nama Soal *</label>
                <input type="text" name="name" value="{{ old('name', $question->name) }}" required class="lc-input" placeholder="Contoh: HN-M-01">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Tingkat Kesulitan *</label>
                <select name="difficulty" required class="lc-input">
                    @foreach (['mudah' => 'Mudah', 'sedang' => 'Sedang', 'sulit' => 'Sulit'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('difficulty', $question->difficulty ?: 'sedang') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider lc-text-secondary mb-1.5">Teks Pertanyaan Utama *</label>
            <textarea name="question_text" rows="3" required class="lc-input" placeholder="Tuliskan pertanyaan konsep fisika...">{{ old('question_text', $question->question_text) }}</textarea>
        </div>

        <div class="bento-elevated p-5 space-y-4">
            <h3 class="font-bold lc-text-primary text-sm flex items-center gap-2">
                <span class="px-2 py-0.5 rounded-md text-xs bg-flame-500/15 text-flame-500 font-extrabold">Tier 1</span>
                <span>Opsi Jawaban Konsep</span>
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                @foreach (['a', 'b', 'c', 'd'] as $opt)
                    <div>
                        <label class="block text-xs font-semibold lc-text-secondary mb-1">Opsi {{ strtoupper($opt) }}</label>
                        <textarea name="option_{{ $opt }}" rows="2" class="lc-input !bg-[var(--surface-card)]">{{ old('option_' . $opt, $question->{'option_' . $opt}) }}</textarea>
                    </div>
                @endforeach
            </div>
            <div>
                <label class="block text-xs font-semibold lc-text-primary mb-1">Jawaban Benar (Teks Persis Salah Satu Opsi) *</label>
                <input type="text" name="correct_answer_text" value="{{ old('correct_answer_text', $question->correct_answer_text) }}" required class="lc-input !bg-[var(--surface-card)]">
            </div>
        </div>

        <div class="bento-elevated p-5 space-y-4">
            <h3 class="font-bold lc-text-primary text-sm flex items-center gap-2">
                <span class="px-2 py-0.5 rounded-md text-xs bg-emerald-500/15 text-emerald-500 font-extrabold">Tier 3</span>
                <span>Opsi Alasan (Penalaran Ilmiah)</span>
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                @foreach (['a', 'b', 'c', 'd'] as $opt)
                    <div>
                        <label class="block text-xs font-semibold lc-text-secondary mb-1">Alasan {{ strtoupper($opt) }}</label>
                        <textarea name="reason_{{ $opt }}" rows="2" class="lc-input !bg-[var(--surface-card)]">{{ old('reason_' . $opt, $question->{'reason_' . $opt}) }}</textarea>
                    </div>
                @endforeach
            </div>
            <div>
                <label class="block text-xs font-semibold lc-text-primary mb-1">Alasan Benar (Teks Persis Salah Satu Alasan) *</label>
                <input type="text" name="correct_reason_text" value="{{ old('correct_reason_text', $question->correct_reason_text) }}" required class="lc-input !bg-[var(--surface-card)]">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm lc-text-primary cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $question->exists ? $question->is_active : true)) class="rounded border-stone-400 text-flame-500 focus:ring-flame-500">
            <span>Aktifkan Soal Ini di Bank Soal</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="lc-btn-primary">Simpan Soal</button>
            <a href="{{ route('dosen.questions.index') }}" class="lc-btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
