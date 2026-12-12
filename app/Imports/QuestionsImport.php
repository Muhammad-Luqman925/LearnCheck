<?php

namespace App\Imports;

use App\Models\Question;
use App\Models\Topic;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class QuestionsImport implements ToModel, WithHeadingRow
{
    /** @var array<string, Topic> */
    private array $topicCache = [];

    public function model(array $row)
    {
        $questionText = trim((string) ($row['pertanyaan'] ?? ''));
        if ($questionText === '') {
            return null;
        }

        $rawTopic = trim((string) ($row['topik'] ?? ''));
        $topicKey = strtolower($rawTopic);
        if ($topicKey === '') {
            return null;
        }

        if (! isset($this->topicCache[$topicKey])) {
            $topic = Topic::whereRaw('LOWER(name) = ?', [$topicKey])->first();

            if (! $topic) {
                $topic = Topic::create([
                    'name' => Str::title($rawTopic),
                    'description' => 'Diimpor otomatis dari file Excel',
                    'is_active' => true,
                ]);
            }

            $this->topicCache[$topicKey] = $topic;
        }

        $topic = $this->topicCache[$topicKey];
        $difficulty = strtolower(trim((string) ($row['difficulty'] ?? 'sedang')));
        if (! in_array($difficulty, ['mudah', 'sedang', 'sulit'], true)) {
            $difficulty = 'sedang';
        }

        $exists = Question::where('topic_id', $topic->id)
            ->where('difficulty', $difficulty)
            ->where('question_text', $questionText)
            ->exists();

        if ($exists) {
            return null;
        }

        return new Question([
            'topic_id' => $topic->id,
            'name' => trim((string) ($row['kode_soal'] ?? '')) ?: null,
            'difficulty' => $difficulty,
            'question_text' => $questionText,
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
