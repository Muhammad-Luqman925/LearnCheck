<?php

namespace App\Imports;

use App\Models\Question;
use App\Models\Topic;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class QuestionsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // lewati baris kosong
        if (empty($row['pertanyaan'])) {
            return null;
        }

        // normalisasi nama topik agar case-insensitive
        $topicName = trim(strtolower($row['topik'] ?? ''));

        if (!$topicName) {
            return null; // baris tanpa topik di-skip
        }

        // cari topik lama (case-insensitive)
        $topic = Topic::whereRaw('LOWER(name) = ?', [$topicName])->first();

        if (!$topic) {
            $topic = Topic::create([
                'name' => Str::title($row['topik']),
                'description' => 'Diimpor otomatis dari file Excel',
            ]);
        }

        // pastikan tidak ada duplikat pertanyaan di topik dan level yang sama
        $exists = Question::where('topic_id', $topic->id)
            ->where('difficulty', trim($row['difficulty'] ?? ''))
            ->where('question_text', trim($row['pertanyaan'] ?? ''))
            ->exists();

        if ($exists) {
            return null; // skip duplikat
        }

        // buat record baru
        return new Question([
            'topic_id' => $topic->id,
            'name' => $row['kode_soal'] ?? null,
            'difficulty' => $row['difficulty'] ?? null,
            'question_text' => $row['pertanyaan'] ?? null,
            'option_a' => $row['opsi_a'] ?? null,
            'option_b' => $row['opsi_b'] ?? null,
            'option_c' => $row['opsi_c'] ?? null,
            'option_d' => $row['opsi_d'] ?? null,
            'correct_answer_text' => $row['jawaban_benar'] ?? null,
            'reason_a' => $row['alasan_a'] ?? null,
            'reason_b' => $row['alasan_b'] ?? null,
            'reason_c' => $row['alasan_c'] ?? null,
            'reason_d' => $row['alasan_d'] ?? null,
            'correct_reason_text' => $row['alasan_benar'] ?? null,
            'is_active' => true,
        ]);
    }
}
