<?php

namespace App\Exports;

use App\Models\QuizSession;
use App\Models\Topic;
use App\Services\DiagnosticScoringService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RekapHasilKuisExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    private array $allTopics;

    private array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
        $this->allTopics = Topic::orderBy('name')->pluck('name')->toArray();
    }

    public function collection(): Collection
    {
        $query = QuizSession::whereNotNull('finished_at')
            ->with([
                'user.class',
                'answers.question' => fn ($q) => $q->withTrashed()->with(['topic' => fn ($t) => $t->withTrashed()]),
            ])
            ->orderByDesc('created_at');

        if (! empty($this->filters['quiz_id'])) {
            $query->where('quiz_id', $this->filters['quiz_id']);
        }
        if (! empty($this->filters['major_id'])) {
            $query->whereHas('user', fn ($u) => $u->where('major_id', $this->filters['major_id']));
        }
        if (! empty($this->filters['class_id'])) {
            $query->whereHas('user', fn ($u) => $u->where('class_id', $this->filters['class_id']));
        }

        $data = [];
        $no = 1;

        $query->chunk(200, function ($sessions) use (&$data, &$no) {
            foreach ($sessions as $session) {
                $user = $session->user;
                $answers = $session->answers;
                $jumlahSoal = $answers->count();

                $topicScores = [];
                $topicCounts = [];
                $totalScoreGlobal = 0;
                $benarGlobal = 0;
                $salahGlobal = 0;
                $polaCounts = [
                    'Benar + Yakin' => 0,
                    'Benar + Ragu' => 0,
                    'Salah + Yakin' => 0,
                    'Salah + Ragu' => 0,
                ];

                foreach ($answers as $ans) {
                    $score = DiagnosticScoringService::calculateScore($ans);
                    $pattern = DiagnosticScoringService::patternForAnswer($ans);
                    $topicName = $ans->question?->topic?->name ?? 'Unknown Topic';

                    $totalScoreGlobal += $score;
                    $polaCounts[$pattern]++;

                    if ($ans->is_correct_answer && $ans->is_correct_reason) {
                        $benarGlobal++;
                    } else {
                        $salahGlobal++;
                    }

                    $topicScores[$topicName] = ($topicScores[$topicName] ?? 0) + $score;
                    $topicCounts[$topicName] = ($topicCounts[$topicName] ?? 0) + 1;
                }

                $rataRataSkor = $jumlahSoal > 0 ? round($totalScoreGlobal / $jumlahSoal, 2) : 0;
                $persenBenar = $jumlahSoal > 0 ? round(($benarGlobal / $jumlahSoal) * 100, 2) : 0;
                $waktuDetik = DiagnosticScoringService::durationSeconds($session);

                $rowData = [
                    'No' => $no++,
                    'Nama' => $user->name ?? '-',
                    'NIM' => $user->nim ?? '-',
                    'Kelas' => $user->class->name ?? '-',
                    'Tanggal Kuis' => $session->created_at?->format('Y-m-d') ?? '-',
                    'Jumlah Soal' => $jumlahSoal,
                    'Waktu (detik)' => $waktuDetik,
                    'Jawaban Benar' => $benarGlobal,
                    'Jawaban Salah' => $salahGlobal,
                    'Persentase Benar (%)' => $persenBenar,
                    'Benar + Yakin' => $polaCounts['Benar + Yakin'],
                    'Benar + Ragu' => $polaCounts['Benar + Ragu'],
                    'Salah + Yakin' => $polaCounts['Salah + Yakin'],
                    'Salah + Ragu' => $polaCounts['Salah + Ragu'],
                ];

                foreach ($this->allTopics as $topic) {
                    $rowData["Skor {$topic}"] = $topicScores[$topic] ?? 0;
                }

                $rowData['Rata-rata Skor'] = $rataRataSkor;

                foreach ($this->allTopics as $topic) {
                    $rowData["JML Soal {$topic}"] = $topicCounts[$topic] ?? 0;
                }

                $data[] = $rowData;
            }
        });

        return collect($data);
    }

    public function headings(): array
    {
        $skorHeadings = array_map(fn ($t) => "Skor {$t}", $this->allTopics);
        $jumlahSoalHeadings = array_map(fn ($t) => "JML Soal {$t}", $this->allTopics);

        return array_merge(
            [
                'No',
                'Nama',
                'NIM',
                'Kelas',
                'Tanggal Kuis',
                'Jumlah Soal',
                'Waktu (detik)',
                'Jawaban Benar',
                'Jawaban Salah',
                'Persentase Benar (%)',
                'Benar + Yakin',
                'Benar + Ragu',
                'Salah + Yakin',
                'Salah + Ragu',
            ],
            $skorHeadings,
            ['Rata-rata Skor'],
            $jumlahSoalHeadings
        );
    }
}