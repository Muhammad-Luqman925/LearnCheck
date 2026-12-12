@extends('layouts.dosen', ['title' => $question->exists ? 'Ubah Soal' : 'Tambah Soal', 'header' => $question->exists ? 'Ubah Soal' : 'Tambah Soal'])

@section('content')
<div class="max-w-4xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
    <form method="POST" action="{{ $question->exists ? route('dosen.questions.update', $question) : route('dosen.questions.store') }}" class="space-y-6">
        @csrf
        @if ($question->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Topik *</label>
                <select name="topic_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih Topik --</option>
                    @foreach ($topics as $t)
                        <option value="{{ $t->id }}" @selected((string)old('topic_id', $question->topic_id) === (string)$t->id)>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kode / Nama Soal *</label>
                <input type="text" name="name" value="{{ old('name', $question->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tingkat Kesulitan *</label>
                <select name="difficulty" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach (['mudah' => 'Mudah', 'sedang' => 'Sedang', 'sulit' => 'Sulit'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('difficulty', $question->difficulty) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Teks Pertanyaan *</label>
            <textarea name="question_text" rows="3" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('question_text', $question->question_text) }}</textarea>
        </div>

        <div class="border border-slate-200 rounded-xl p-4 space-y-3 bg-slate-50/50">
            <h3 class="font-semibold text-slate-800 text-sm">Tier 1 — Opsi Jawaban (Konsep)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach (['a', 'b', 'c', 'd'] as $opt)
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Opsi {{ strtoupper($opt) }}</label>
                        <textarea name="option_{{ $opt }}" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">{{ old('option_' . $opt, $question->{'option_' . $opt}) }}</textarea>
                    </div>
                @endforeach
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Jawaban Benar (Teks Persis Opsi) *</label>
                <input type="text" name="correct_answer_text" value="{{ old('correct_answer_text', $question->correct_answer_text) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            </div>
        </div>

        <div class="border border-slate-200 rounded-xl p-4 space-y-3 bg-slate-50/50">
            <h3 class="font-semibold text-slate-800 text-sm">Tier 3 — Opsi Alasan (Reasoning)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach (['a', 'b', 'c', 'd'] as $opt)
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Alasan {{ strtoupper($opt) }}</label>
                        <textarea name="reason_{{ $opt }}" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">{{ old('reason_' . $opt, $question->{'reason_' . $opt}) }}</textarea>
                    </div>
                @endforeach
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Alasan Benar (Teks Persis Alasan) *</label>
                <input type="text" name="correct_reason_text" value="{{ old('correct_reason_text', $question->correct_reason_text) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $question->is_active)) class="rounded border-slate-300 text-[#2A8E9E]">
            <span>Aktifkan Soal</span>
        </label>

        <div class="flex gap-3">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#2A8E9E] hover:bg-[#237a88] text-white text-sm font-semibold">Simpan Soal</button>
            <a href="{{ route('dosen.questions.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
