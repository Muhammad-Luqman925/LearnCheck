<?php

namespace Database\Seeders;

use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizSession;
use App\Models\Topic;
use App\Models\User;
use App\Services\AdaptiveEngine;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DummyShowcaseSeeder extends Seeder
{
    /**
     * Seeder data dummy lengkap berbasis 50 soal Optika Geometri (5 topik wajib di tiap kuis):
     * - 1 Akun Dosen Demo + 50 Akun Mahasiswa/Siswa (NIM 2025001 - 2025050)
     * - 5 Topik Optika + 50 Soal 4-Tier (menggunakan soal yang sudah ada di DB jika sudah diimpor)
     * - 5 Daftar Kuis (masing-masing terhubung ke SEMUA 5 topik Optika)
     * - Hasil kuis adaptif 4-tier disimulasikan lewat AdaptiveEngine dengan sebaran variatif
     *   di semua 4 indikator kategori konsepsi & 4 pola jawaban+keyakinan.
     *
     * Aman & non-destruktif: tidak menghapus data eksisting.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $passwordHash = Hash::make('password123');

            // 1. Akun Dosen Demo
            User::updateOrCreate(
                ['email' => 'dosen.demo@learncheck.test'],
                [
                    'name' => 'Dr. Riskan Qadar, M.Si.',
                    'nim' => null,
                    'university' => 'Universitas Mulawarman',
                    'password' => $passwordHash,
                    'role' => 'dosen',
                ]
            );

            // 2. Master Jurusan & Kelas
            $majorsSpec = [
                'Pendidikan Fisika' => [
                    ['name' => 'Fisika A 2025', 'univ' => 'Universitas Mulawarman'],
                    ['name' => 'Fisika B 2025', 'univ' => 'Universitas Mulawarman'],
                ],
                'Pendidikan IPA' => [
                    ['name' => 'IPA Terpadu A 2025', 'univ' => 'Universitas Mulawarman'],
                ],
                'Teknik Informatika' => [
                    ['name' => 'TI-A 2025', 'univ' => 'Universitas Mulawarman'],
                ],
                'MIPA SMA' => [
                    ['name' => 'XII IPA 1', 'univ' => 'SMAN 1 Samarinda'],
                    ['name' => 'XII IPA 2', 'univ' => 'SMAN 2 Balikpapan'],
                ],
            ];

            $classEntries = [];
            foreach ($majorsSpec as $majorName => $classes) {
                $major = Major::firstOrCreate(['name' => $majorName]);
                foreach ($classes as $cls) {
                    $classModel = ClassModel::firstOrCreate([
                        'name' => $cls['name'],
                        'major_id' => $major->id,
                    ]);
                    $classEntries[] = [
                        'class_id' => $classModel->id,
                        'major_id' => $major->id,
                        'univ' => $cls['univ'],
                    ];
                }
            }

            // 3. Pastikan 5 Topik Optika & 50 Soal tersedia (pakai yang sudah ada jika sudah diimpor)
            $topicNames = [
                'Cermin Datar' => 'Konsep pemantulan dan sifat bayangan pada cermin datar.',
                'Cermin Cekung' => 'Titik fokus, jari-jari kelengkungan, dan pembentukan bayangan cermin cekung.',
                'Cermin Cembung' => 'Sifat bayangan maya, tegak, diperkecil, dan aplikasi cermin cembung.',
                'Lensa Cembung' => 'Pembiasan cahaya konvergen dan pembentukan bayangan lensa cembung.',
                'Lensa Cekung' => 'Pembiasan cahaya divergen dan aplikasi lensa cekung.',
            ];

            $topicMap = [];
            foreach ($topicNames as $name => $desc) {
                $topic = Topic::whereRaw('LOWER(name) = ?', [strtolower($name)])->first();
                if (! $topic) {
                    $topic = Topic::create([
                        'name' => $name,
                        'description' => $desc,
                        'is_active' => true,
                    ]);
                } elseif (! $topic->is_active) {
                    $topic->update(['is_active' => true]);
                }
                $topicMap[strtolower($name)] = $topic;
            }

            $jsonPath = database_path('seeders/data/optika_questions.json');
            $rawQuestions = json_decode((string) file_get_contents($jsonPath), true) ?: [];

            foreach ($rawQuestions as $row) {
                $topicKey = strtolower(trim((string) ($row['topik'] ?? '')));
                $topic = $topicMap[$topicKey] ?? null;
                if (! $topic) {
                    continue;
                }

                $difficulty = strtolower(trim((string) ($row['difficulty'] ?? 'sedang')));
                $qText = trim((string) ($row['pertanyaan'] ?? ''));

                $exists = Question::where('topic_id', $topic->id)
                    ->where('difficulty', $difficulty)
                    ->where('question_text', $qText)
                    ->exists();

                if (! $exists) {
                    Question::create([
                        'topic_id' => $topic->id,
                        'name' => trim((string) ($row['kode_soal'] ?? '')) ?: null,
                        'difficulty' => $difficulty,
                        'question_text' => $qText,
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

            $allTopicIds = collect($topicMap)->pluck('id')->values()->all();

            // 4. Buat 5 Daftar Kuis — SEMUA kuis wajib memuat semua 5 topik Optika
            $quizzesSpec = [
                [
                    'code' => 'OPTIKA-K1',
                    'title' => 'Kuis 1: Pre-Test Diagnostik Optika',
                    'description' => 'Pemetaan awal pemahaman 4-tier pada 5 topik Optika Geometri (Cermin & Lensa).',
                    'duration' => 1800,
                ],
                [
                    'code' => 'OPTIKA-K2',
                    'title' => 'Kuis 2: Evaluasi Konsep Cermin & Lensa',
                    'description' => 'Evaluasi lanjutan sifat bayangan dan penalaran ilmiah 5 topik Optika.',
                    'duration' => 1800,
                ],
                [
                    'code' => 'OPTIKA-K3',
                    'title' => 'Kuis 3: Evaluasi Tengah Semester (UTS) Optika',
                    'description' => 'Ujian diagnostik adaptif tengah semester mencakup 5 topik Optika Geometri.',
                    'duration' => 1800,
                ],
                [
                    'code' => 'OPTIKA-K4',
                    'title' => 'Kuis 4: Pendalaman & Remediasi Optika',
                    'description' => 'Penguatan konsep dan deteksi miskonsepsi pada seluruh 5 topik Optika.',
                    'duration' => 1800,
                ],
                [
                    'code' => 'OPTIKA-K5',
                    'title' => 'Kuis 5: Post-Test Akhir Optika Geometri',
                    'description' => 'Evaluasi akhir komprehensif 5 topik Optika (siap dicoba langsung oleh NIM 2025001).',
                    'duration' => 1800,
                ],
            ];

            $quizzes = [];
            foreach ($quizzesSpec as $qSpec) {
                $quiz = Quiz::firstOrCreate(
                    ['access_code' => $qSpec['code']],
                    [
                        'title' => $qSpec['title'],
                        'description' => $qSpec['description'],
                        'duration' => $qSpec['duration'],
                        'is_active' => true,
                    ]
                );
                // Pastikan seluruh 5 topik terpasang pada kuis ini
                $quiz->topics()->sync($allTopicIds);
                $quizzes[] = $quiz;
            }

            // 5. Buat 50 User Peserta (NIM 2025001 s/d 2025050)
            $studentNames = [
                'Luqman Pratama', 'Aisyah Rahmawati', 'Raka Wijaya', 'Nadia Kusuma', 'Dimas Saputra',
                'Siti Nurhaliza', 'Bagas Mahendra', 'Putri Maharani', 'Fajar Hidayat', 'Rizky Ramadhan',
                'Zahra Aulia', 'Bima Nugroho', 'Intan Permata', 'Arif Setiawan', 'Dina Kartika',
                'Reza Pahlevi', 'Maya Sari', 'Ilham Maulana', 'Tari Wulandari', 'Galih Permana',
                'Nisa Fitriani', 'Yoga Pratama', 'Salsa Sabila', 'Hendra Gunawan', 'Larasati Dewi',
                'Farhan Akbar', 'Rani Oktaviani', 'Aditya Nugraha', 'Vina Melati', 'Kevin Alamsyah',
                'Salma Azzahra', 'Danang Prasetyo', 'Citra Lestari', 'Iqbal Hakim', 'Mutiara Indah',
                'Bayu Segara', 'Nabila Putri', 'Taufik Rahman', 'Amelia Rizki', 'Eko Susanto',
                'Fitri Handayani', 'Agung Wibowo', 'Desi Ratnasari', 'Rendi Kurniawan', 'Yuni Astuti',
                'Hafiz Alfarizi', 'Klara Natalia', 'Wahyu Hidayat', 'Syifa Khairunnisa', 'Rifqi Ananda',
            ];

            $students = [];
            foreach ($studentNames as $i => $fullName) {
                $nim = sprintf('2025%03d', $i + 1);
                $cls = $classEntries[$i % count($classEntries)];

                $students[] = User::updateOrCreate(
                    ['nim' => $nim],
                    [
                        'name' => $fullName,
                        'email' => "mhs{$nim}@learncheck.test",
                        'university' => $cls['univ'],
                        'major_id' => $cls['major_id'],
                        'class_id' => $cls['class_id'],
                        'role' => 'mahasiswa',
                        'password' => $passwordHash,
                    ]
                );
            }

            // 6. Sebarkan 50 User ke 5 Kuis (~36-40 peserta per kuis) dengan hasil variatif di semua 4 indikator
            // Pola skor per butir soal untuk menjamin semua 4 kategori akhir & semua 4 pola keyakinan hadir di tiap kuis:
            $bandTemplates = [
                'master_peak'   => [3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3], // avg 3.00 (Paham Benar)
                'master_high'   => [3, 3, 2, 3, 3, 3, 2, 3, 3, 3, 3, 2, 3, 3, 3], // avg ~2.80 (Paham Benar)
                'master_mid'    => [3, 2, 3, 3, 2, 3, 3, 2, 3, 3, 2, 3, 2, 3, 3], // avg ~2.60 (Paham Benar)
                'partial_high'  => [3, 2, 2, 3, 2, 2, 1, 3, 2, 2, 3, 2, 2, 2, 3], // avg ~2.20 (Parsial / Transisi)
                'partial_mid'   => [2, 2, 1, 3, 2, 2, 2, 0, 2, 2, 3, 2, 1, 2, 2], // avg ~1.87 (Parsial / Transisi)
                'partial_low'   => [2, 1, 2, 2, 1, 2, 0, 2, 1, 2, 2, 1, 2, 1, 2], // avg ~1.53 (Parsial / Transisi)
                'weak_high'     => [1, 2, 1, 1, 2, 0, 1, 1, 2, 1, 1, 0, 2, 1, 1], // avg ~1.13 (Miskonsepsi Lemah)
                'weak_low'      => [1, 1, 0, 1, 1, 0, 2, 1, 0, 1, 1, 0, 1, 1, 0], // avg ~0.73 (Miskonsepsi Lemah)
                'strong_mid'    => [0, 1, 0, 0, 1, 0, 0, 1, 0, 0, 1, 0, 0, 1, 0], // avg ~0.33 (Miskonsepsi Kuat)
                'strong_low'    => [0, 0, 0, 1, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0], // avg ~0.13 (Miskonsepsi Kuat)
            ];
            $bandKeys = array_keys($bandTemplates);

            foreach ($quizzes as $quizIdx => $quiz) {
                // Pilih 38 peserta dari 50 user secara deterministik dengan rotasi berbeda per kuis
                $participantCount = 38;
                $selectedIndices = [];
                for ($offset = 0; $offset < $participantCount; $offset++) {
                    $studentIdx = ($offset + ($quizIdx * 11)) % count($students);
                    $selectedIndices[] = $studentIdx;
                }

                // Pastikan NIM 2025001 (index 0) ikut di Kuis 1..4 dan TIDAK ikut di Kuis 5 (index 4)
                if ($quizIdx < 4 && ! in_array(0, $selectedIndices, true)) {
                    $selectedIndices[0] = 0;
                } elseif ($quizIdx === 4) {
                    $selectedIndices = array_values(array_filter($selectedIndices, fn (int $idx) => $idx !== 0));
                }

                foreach ($selectedIndices as $rankSlot => $studentIdx) {
                    $student = $students[$studentIdx];

                    // Rotasi band agar juara & distribusi setiap peserta bervariasi di tiap kuis
                    $bandIdx = ($rankSlot + ($quizIdx * 3) + ($studentIdx % 5)) % count($bandKeys);
                    if ($rankSlot === 0) {
                        // Pastikan setiap kuis selalu punya minimal 1 juara dengan master_peak yang berbeda
                        $bandName = 'master_peak';
                    } else {
                        $bandName = $bandKeys[$bandIdx];
                    }

                    $pattern = $bandTemplates[$bandName];
                    $durationSec = 260 + (($rankSlot * 29 + $quizIdx * 47 + $studentIdx * 13) % 1200);
                    $startedAt = now()->subDays(5 - $quizIdx)->subMinutes(180 - ($rankSlot * 4));

                    $this->simulateAdaptiveSession(
                        $student,
                        $quiz,
                        $allTopicIds,
                        $pattern,
                        $durationSec,
                        $startedAt,
                        $quizIdx + $studentIdx
                    );
                }
            }
        });
    }

    private function simulateAdaptiveSession(
        User $student,
        Quiz $quiz,
        array $allTopicIds,
        array $scorePattern,
        int $durationSeconds,
        $startedAt,
        int $seedOffset
    ): void {
        $alreadyFinished = QuizSession::where('user_id', $student->id)
            ->where('quiz_id', $quiz->id)
            ->whereNotNull('finished_at')
            ->exists();

        if ($alreadyFinished) {
            return;
        }

        // Acak urutan topik secara deterministik per sesi
        $topicOrder = $allTopicIds;
        $shift = $seedOffset % count($topicOrder);
        $topicOrder = array_merge(array_slice($topicOrder, $shift), array_slice($topicOrder, 0, $shift));

        $session = QuizSession::create([
            'user_id' => $student->id,
            'quiz_id' => $quiz->id,
            'topic_order' => $topicOrder,
            'current_topic_index' => 0,
            'current_question_index' => 0,
            'current_level' => 'sedang',
            'extra_question' => false,
            'started_at' => $startedAt,
            'end_time' => $startedAt->copy()->addSeconds((int) $quiz->duration),
        ]);

        $step = 0;
        $question = AdaptiveEngine::nextQuestion($session);

        while ($question && $step < AdaptiveEngine::MAX_QUESTIONS) {
            $targetScore = $scorePattern[($step + $seedOffset) % count($scorePattern)];
            // Untuk band master_peak pastikan seluruh item bernilai 3 agar skor sempurna tetap terjaga
            if (array_sum($scorePattern) === count($scorePattern) * 3) {
                $targetScore = 3;
            }

            [$ansText, $ansOk, $reasonText, $reasonOk, $confConcept, $confReason] = $this->buildFourTierResponse(
                $question,
                $targetScore,
                $step + $seedOffset
            );

            $answer = QuizAnswer::create([
                'quiz_session_id' => $session->id,
                'question_id' => $question->id,
                'selected_answer' => $ansText,
                'selected_reason' => $reasonText,
                'confidence_concept' => $confConcept,
                'confidence_reason' => $confReason,
                'is_correct_answer' => $ansOk,
                'is_correct_reason' => $reasonOk,
            ]);

            $session->refresh();
            $question = AdaptiveEngine::evaluateNextStep($session, $answer);
            $step++;
        }

        // Pastikan sesi ditutup dengan durasi yang realistis untuk leaderboard
        $session->refresh();
        $session->update([
            'started_at' => $startedAt,
            'finished_at' => $startedAt->copy()->addSeconds($durationSeconds),
        ]);
    }

    /**
     * Bangun kombinasi jawaban Tier 1-4 dari opsi asli soal sesuai target skor diagnostik (0-3).
     */
    private function buildFourTierResponse(Question $question, int $targetScore, int $variantSeed): array
    {
        $correctAnswer = trim((string) $question->correct_answer_text);
        $correctReason = trim((string) $question->correct_reason_text);

        $wrongAnswers = array_values(array_filter(
            [$question->option_a, $question->option_b, $question->option_c, $question->option_d],
            fn ($opt) => filled($opt) && trim((string) $opt) !== $correctAnswer
        ));
        $wrongReasons = array_values(array_filter(
            [$question->reason_a, $question->reason_b, $question->reason_c, $question->reason_d],
            fn ($rsn) => filled($rsn) && trim((string) $rsn) !== $correctReason
        ));

        $wrongAnswer = $wrongAnswers[$variantSeed % max(1, count($wrongAnswers))] ?? ($question->option_b ?? $correctAnswer);
        $wrongReason = $wrongReasons[$variantSeed % max(1, count($wrongReasons))] ?? ($question->reason_b ?? $correctReason);

        $highConfs = ['Sangat yakin', 'Yakin'];
        $lowConfs = ['Tidak yakin', 'Sama sekali tidak yakin'];

        return match ($targetScore) {
            3 => [
                $correctAnswer, true,
                $correctReason, true,
                $highConfs[$variantSeed % 2],
                $highConfs[($variantSeed + 1) % 2],
            ],
            2 => [
                $correctAnswer, true,
                $correctReason, true,
                $lowConfs[$variantSeed % 2],
                $highConfs[$variantSeed % 2],
            ],
            1 => [
                $wrongAnswer, false,
                $wrongReason, false,
                $lowConfs[$variantSeed % 2],
                $lowConfs[($variantSeed + 1) % 2],
            ],
            default => [
                $wrongAnswer, false,
                $wrongReason, false,
                $highConfs[$variantSeed % 2],
                $highConfs[($variantSeed + 1) % 2],
            ],
        };
    }
}
