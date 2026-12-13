<?php

namespace App\Exports;

use App\Services\QuizStandingService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class QuizStandingExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public function __construct(
        private int $quizId,
        private string $quizTitle,
        private array $filters = []
    ) {}

    public function collection(): Collection
    {
        $standings = QuizStandingService::getStandingsForQuiz($this->quizId, $this->filters);

        return $standings->map(fn (array $row) => [
            'Peringkat' => '#' . $row['rank'],
            'Kuis' => $this->quizTitle,
            'Nama Peserta' => $row['name'],
            'NIM / NISN' => $row['nim'],
            'Institusi' => $row['university'],
            'Jurusan' => $row['major_name'],
            'Kelas' => $row['class_name'],
            'Mastery 4-Tier (%)' => $row['mastery_percent'],
            'Rata-rata Skor (0-3)' => $row['average_score'],
            'Kategori Diagnostik' => $row['category'],
            'Akurasi Konsep+Alasan (%)' => $row['accuracy_percent'],
            'Benar / Total Soal' => $row['correct_both'] . ' / ' . $row['total_questions'],
            'Durasi' => $row['duration_formatted'],
            'Durasi (Detik)' => $row['duration_seconds'],
            'Waktu Selesai' => $row['finished_at']?->format('Y-m-d H:i:s') ?? '-',
        ]);
    }

    public function headings(): array
    {
        return [
            'Peringkat',
            'Kuis',
            'Nama Peserta',
            'NIM / NISN',
            'Institusi',
            'Jurusan',
            'Kelas',
            'Mastery 4-Tier (%)',
            'Rata-rata Skor (0-3)',
            'Kategori Diagnostik',
            'Akurasi Konsep+Alasan (%)',
            'Benar / Total Soal',
            'Durasi',
            'Durasi (Detik)',
            'Waktu Selesai',
        ];
    }
}
