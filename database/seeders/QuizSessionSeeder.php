<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\QuizSession;
use App\Models\Diagnostic;

class QuizSessionSeeder extends Seeder
{
    public function run(): void
    {
        // ambil user mahasiswa
        $students = User::where('role', 'mahasiswa')->get();

        // kalau belum ada, buat dummy mahasiswa
        if ($students->isEmpty()) {
            $students = collect([
                User::create([
                    'name' => 'Muhammad Luqman',
                    'nim' => '230122001',
                    'jurusan' => 'Sistem Informasi',
                    'role' => 'mahasiswa',
                ]),
                User::create([
                    'name' => 'Dewi Anggraini',
                    'nim' => '230122002',
                    'jurusan' => 'Fisika',
                    'role' => 'mahasiswa',
                ]),
            ]);
        }

        foreach ($students as $student) {
            // buat sesi kuis dummy
            $session = QuizSession::create([
                'user_id' => $student->id,
                'started_at' => now()->subMinutes(rand(30, 90)),
                'finished_at' => now(),
                'total_score' => rand(60, 95),
                'total_questions' => 10,
            ]);

            $topicRecord = \App\Models\Topic::inRandomOrder()->first();

                Diagnostic::create([
                    'quiz_session_id' => $session->id,
                    'topic_id' => $topicRecord->id,
                    'classification' => collect(['paham', 'miskonsepsi', 'error'])->random(),
                ]);
            }
        }
    }

