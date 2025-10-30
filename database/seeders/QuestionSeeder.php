<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $topics = Topic::all();

        foreach ($topics as $topic) {
            $levels = ['mudah', 'sedang', 'sulit'];

            foreach ($levels as $level) {
                Question::create([
                    'topic_id' => $topic->id,
                    'name' => "Soal {$level} untuk topik {$topic->name}",
                    'level' => $level,
                    'question_text' => "Pertanyaan {$level} tentang {$topic->name}.",
                    'option_a' => 'Pilihan A',
                    'option_b' => 'Pilihan B',
                    'option_c' => 'Pilihan C',
                    'option_d' => 'Pilihan D',
                    'correct_answer_text' => 'Pilihan A',
                    'reason_a' => 'Alasan A',
                    'reason_b' => 'Alasan B',
                    'reason_c' => 'Alasan C',
                    'reason_d' => 'Alasan D',
                    'correct_reason_text' => 'Alasan A',
                ]);
            }
        }
    }
}
