<?php

namespace App\Exports;

use App\Models\QuizSession;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Carbon\Carbon;

class RekapHasilKuisExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    private array $allTopics = [
        'Cermin Cekung', 'Cermin Cembung', 'Cermin Datar', 
        'Lensa Cekung', 'Lensa Cembung'
    ];

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // 1. Ambil semua sesi kuis yang sudah selesai, pre-load relasi yang dibutuhkan
        $sessions = QuizSession::whereNotNull('finished_at')
            ->with(['user.class', 'answers.question.topic'])
            ->get();
        
        $data = [];

        // Inisialisasi nomor urut (Jika ingin No. urut berurutan di Excel)
        $no = 1; 

        foreach ($sessions as $session) {
            $user = $session->user;
            $answers = $session->answers;
            $jumlahSoal = $answers->count();
            
            // --- Variabel Akumulasi Per Mahasiswa ---
            $topicScores = []; // Skor Akumulasi (0-3) per Topik
            $topicCounts = []; // Jumlah Soal per Topik
            $totalScoreGlobal = 0; 
            $benarGlobal = 0;
            $salahGlobal = 0;
            $polaCounts = [
                'BenarYakin' => 0, 'BenarRagu' => 0, 
                'SalahYakin' => 0, 'SalahRagu' => 0
            ];

            foreach ($answers as $ans) {
                $confC = strtolower($ans->confidence_concept ?? '');
                $confR = strtolower($ans->confidence_reason ?? '');
                $isA = $ans->is_correct_answer;
                $isR = $ans->is_correct_reason;
                $topicName = $ans->question->topic->name ?? 'Unknown Topic';
                
                // 1. Hitung Skor (0-3) & Pola Keyakinan
                $score = 0;
                $pola = 'SalahRagu'; // Default sementara
                
                if ($isA && $isR) {
                    $score = 3; 
                    $pola = (in_array($confC, ['yakin','sangat yakin']) && in_array($confR, ['yakin','sangat yakin'])) ? 'BenarYakin' : 'BenarRagu';
                } elseif ($isA xor $isR) {
                    $score = 2; // Error / Lucky Guess
                    $pola = 'BenarRagu';
                } elseif (!$isA && !$isR && (in_array($confC, ['ragu','tidak yakin','sama sekali tidak yakin']) || in_array($confR, ['ragu','tidak yakin','sama sekali tidak yakin']))) {
                    $score = 1;
                    $pola = 'SalahRagu';
                } else {
                    $score = 0;
                    $pola = 'SalahYakin'; // Miskonsepsi Kuat
                }
                
                // 2. Akumulasi
                $totalScoreGlobal += $score;
                $polaCounts[$pola]++;

                // Hitung Jawaban Benar/Salah Global (Jawaban Benar = T3, T4)
                if ($isA && $isR) {
                    $benarGlobal++;
                } else {
                    $salahGlobal++;
                }

                // Akumulasi Skor & Jumlah Soal Per Topik
                $topicScores[$topicName] = ($topicScores[$topicName] ?? 0) + $score;
                $topicCounts[$topicName] = ($topicCounts[$topicName] ?? 0) + 1;
            }

            // 3. Perhitungan Akhir
            $rataRataSkor = $jumlahSoal > 0 ? round($totalScoreGlobal / $jumlahSoal, 2) : 0;
            $persenBenar = $jumlahSoal > 0 ? round(($benarGlobal / $jumlahSoal) * 100, 2) : 0;
            
            $waktuDetik = 0;
            if ($session->finished_at && $session->started_at) {
                $waktuDetik = $session->finished_at->diffInSeconds($session->started_at);
            }

            // 4. Susun Row Data sesuai urutan kolom yang diminta
            $rowData = [
                'No' => $no++,
                'Nama' => $user->name,
                'NIM' => $user->nim,
                'Kelas' => $user->class->name ?? '-',
                'Tanggal Kuis' => $session->created_at->format('Y-m-d'),
                'Jumlah Soal' => $jumlahSoal,
                'Waktu (detik)' => $waktuDetik,
                'Jawaban Benar' => $benarGlobal,
                'Jawaban Salah' => $salahGlobal,
                'Persentase Benar (%)' => $persenBenar,
                
                // Pola Keyakinan (4-Tier)
                'Benar + Yakin' => $polaCounts['BenarYakin'],
                'Benar + Ragu' => $polaCounts['BenarRagu'],
                'Salah + Yakin' => $polaCounts['SalahYakin'],
                'Salah + Ragu' => $polaCounts['SalahRagu'],
            ];

            // Tambahkan Skor Akumulasi Per Topik (Skor 0-3)
            foreach ($this->allTopics as $topic) {
                $rowData["Skor {$topic}"] = $topicScores[$topic] ?? 0;
            }

            // Tambahkan Rata-rata Skor Global
            $rowData['Rata-rata Skor'] = $rataRataSkor;

            // Tambahkan Jumlah Soal Per Topik (Data Konstanta)
            foreach ($this->allTopics as $topic) {
                $rowData["JML Soal {$topic}"] = $topicCounts[$topic] ?? 0;
            }

            $data[] = $rowData;
        }

        return collect($data);
    }

    /**
    * @return array
    */
    public function headings(): array
    {
        $skorHeadings = array_map(fn($t) => "Skor {$t}", $this->allTopics);
        $jumlahSoalHeadings = array_map(fn($t) => "JML Soal {$t}", $this->allTopics);

        return array_merge([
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
        [
            'Rata-rata Skor',
        ],
        $jumlahSoalHeadings
        );
    }
}