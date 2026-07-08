<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\QuizSession;
use Illuminate\Http\Request;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class ResultController extends Controller
{
    /**
     * 🔹 Daftar hasil kuis mahasiswa
     */
    public function index()
    {
        $userId = session('mahasiswa_id');

        $sessions = QuizSession::where('user_id', $userId)
            ->with(['quiz', 'answers'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($session) {
                $jumlahPertanyaan = $session->answers->count();

                $status = $session->finished_at ? 'Selesai' : 'Sedang Berlangsung';
                $statusColor = $session->finished_at ? 'green' : 'yellow';

                return [
                    'id' => $session->id,
                    'tanggal' => $session->created_at->format('d-m-Y'),
                    'jumlah_pertanyaan' => $jumlahPertanyaan,
                    'status' => $status,
                    'status_color' => $statusColor,
                ];
            });

        return view('pages.mahasiswa.hasil-kuis', compact('sessions'));
    }

    /**
     * 🔹 Halaman detail hasil satu kuis + analisis 4-tier
     */
public function show(QuizSession $session)
{
    $userId = session('mahasiswa_id') ?? auth()->id();
    $authUser = auth()->user();

    // ✅ Mahasiswa hanya boleh lihat hasil miliknya sendiri
    if ((int)$session->user_id !== (int)$userId) {
        if (!$authUser || !in_array($authUser->role, ['admin', 'dosen'])) {
            abort(403, 'Akses ditolak.');
        }
    }

    $user = $authUser ?? User::find($userId);

    // 🔹 Ambil semua jawaban
    $answers = $session->answers()
        ->with(['question' => fn($q) => $q->withTrashed()->with(['topic' => fn($t) => $t->withTrashed()])])
        ->get();

        // 🔹 Diagnostik per topik (jika sudah disimpan)
        $diagnostics = $session->diagnostics()
            ->with(['topic' => fn($t) => $t->withTrashed()])
            ->get()
            ->map(fn($d) => [
                'topic' => $d->topic->name ?? '-',
                'status' => ucfirst($d->status ?? '-'),
                'total_score' => $d->total_score ?? 0,
                'num_items' => $d->num_items ?? 0,
            ]);

        // 📊 Ringkasan umum
        $jumlahSoal = $answers->count();
        $jumlahBenar = $answers->where('is_correct_answer', true)
                               ->where('is_correct_reason', true)
                               ->count();
        $totalSalah = $jumlahSoal - $jumlahBenar;

        // 🍩 Pola jawaban (Tier 1 + keyakinan)
        $patternCounts = [
            'Benar + Yakin' => $answers->where('is_correct_answer', true)
                ->whereIn('confidence_concept', ['Sangat yakin', 'Yakin'])->count(),
            'Benar + Ragu' => $answers->where('is_correct_answer', true)
                ->whereIn('confidence_concept', ['Ragu', 'Tidak yakin', 'Sama sekali tidak yakin'])->count(),
            'Salah + Yakin' => $answers->where('is_correct_answer', false)
                ->whereIn('confidence_concept', ['Sangat yakin', 'Yakin'])->count(),
            'Salah + Ragu' => $answers->where('is_correct_answer', false)
                ->whereIn('confidence_concept', ['Ragu', 'Tidak yakin', 'Sama sekali tidak yakin'])->count(),
        ];

        // ⏱️ Durasi pengerjaan
        $mulai = $session->started_at ?? $session->created_at;
        $selesai = $session->finished_at ?? now();
        $durasi = $mulai && $selesai
            ? $selesai->diff($mulai)->format('%h jam %i menit %s detik')
            : '-';

        // 🧩 Hitung skor & label tiap soal (berdasarkan T1–T4)
        foreach ($answers as $ans) {
            $confC = strtolower($ans->confidence_concept);
            $confR = strtolower($ans->confidence_reason);
            $isA = $ans->is_correct_answer;
            $isR = $ans->is_correct_reason;

            if ($isA && $isR) {
                $ans->score_value = 3;
                $ans->score_label = (in_array($confC, ['yakin','sangat yakin']) && in_array($confR, ['yakin','sangat yakin']))
                    ? 'Paham Stabil' : 'Paham Belum Mantap';
                $ans->score_color = 'green';
            } elseif ($isA xor $isR) {
                $ans->score_value = 2;
                $ans->score_label = 'Error / Lucky Guess';
                $ans->score_color = 'yellow';
            } elseif (!$isA && !$isR && (in_array($confC, ['ragu','tidak yakin','sama sekali tidak yakin']) || in_array($confR, ['ragu','tidak yakin','sama sekali tidak yakin']))) {
                $ans->score_value = 1;
                $ans->score_label = 'Miskonsepsi Lemah';
                $ans->score_color = 'orange';
            } else {
                $ans->score_value = 0;
                $ans->score_label = 'Miskonsepsi Kuat / Tidak Tahu';
                $ans->score_color = 'red';
            }
        }
        // ==========================================
        // 🔥 BARU DITAMBAHKAN: LOGIKA RATA-RATA SKOR
        // ==========================================
        
        // 1. Hitung Total Poin dari seluruh soal yang sudah diberi nilai di loop atas
        $totalScore = $answers->sum('score_value'); 

        // 2. Hitung Rata-rata (Mean Score)
        $averageScore = $jumlahSoal > 0 ? round($totalScore / $jumlahSoal, 2) : 0;

        // 3. Tentukan Keputusan Akhir (Berdasarkan Tabel)
        $finalResult = [];
        
        if ($averageScore >= 2.5) {
            $finalResult = [
                'status' => 'Paham Benar (Master)',
                'color'  => 'success', // Hijau
                'desc'   => 'Luar biasa! Jawaban dan alasan kamu konsisten dengan keyakinan tinggi.'
            ];
        } elseif ($averageScore >= 1.5) {
            $finalResult = [
                'status' => 'Parsial / Transisi',
                'color'  => 'warning', // Kuning
                'desc'   => 'Kamu sudah cukup paham, tapi kadang jawabanmu benar dengan alasan yang kurang tepat.'
            ];
        } elseif ($averageScore >= 0.5) {
            $finalResult = [
                'status' => 'Miskonsepsi Lemah',
                'color'  => 'orange', // Oranye (pastikan di CSS ada class text-orange atau warning-dark)
                'desc'   => 'Terdeteksi banyak keraguan. Kamu sering salah konsep tapi menyadarinya (tidak yakin).'
            ];
        } else {
            // 0.0 - 0.4
            $finalResult = [
                'status' => 'Miskonsepsi Kuat',
                'color'  => 'danger', // Merah
                'desc'   => 'Bahaya! Kamu memegang konsep yang salah dengan keyakinan tinggi. Perlu remediasi segera.'
            ];
        }

        // ==========================================
        // END BARU DITAMBAHKAN
        // ==========================================
        // 📚 Ringkasan per topik (2–3 soal / topik)
        $topicResults = [];
        foreach ($session->quiz->topics as $topic) {
            $topicAnswers = $answers->where('question.topic_id', $topic->id);
            if ($topicAnswers->isEmpty()) continue;

            $count = $topicAnswers->groupBy('score_label')->map->count()->toArray();
            arsort($count);
            $dominant = array_key_first($count);

            // mapping feedback deskriptif
            $feedbackMap = [
                'Paham Stabil' => 'Pemahaman sangat baik. Jawaban dan alasan konsisten serta yakin.',
                'Paham Belum Mantap' => 'Konsep sudah benar tapi keyakinan masih rendah.',
                'Error / Lucky Guess' => 'Jawaban dan alasan tidak konsisten, kemungkinan tebak.',
                'Miskonsepsi Lemah' => 'Masih ragu terhadap konsep, perlu latihan tambahan.',
                'Miskonsepsi Kuat / Tidak Tahu' => 'Pemahaman salah dengan keyakinan tinggi, perlu remediasi segera.',
            ];

            // detail tiap soal di topik
            $detail = $topicAnswers->map(function ($ans, $i) use ($feedbackMap) {
                return [
                    'no' => $i + 1,
                    'status' => $ans->score_label,
                    'feedback' => $feedbackMap[$ans->score_label] ?? '',
                ];
            });

            $topicResults[] = [
                'name' => $topic->name,
                'summary' => "Dominan: {$dominant} ({$count[$dominant]} dari {$topicAnswers->count()} soal)",
                'details' => $detail,
            ];
        }

        // 🔹 Data untuk chart progress per topik
        $topicProgress = $session->quiz->topics->map(function ($topic) use ($answers) {
            return [
                'topic' => $topic->name,
                'count' => $answers->where('question.topic_id', $topic->id)->count(),
            ];
        });

        $topicAccumulatedScores = $answers->groupBy('question.topic.name')
    ->map(function ($answersPerTopic, $topicName) {
        
        // Cuma butuh total skor akumulasi (Skor 0-3)
        $totalScore = $answersPerTopic->sum('score_value');
        
        return [
            'Nama_Topik' => $topicName,
            'Skor_Akumulasi' => $totalScore, // 👈 Cuma ini yang kita butuhkan!
        ];
    })->values();

        // ✅ Simpan total soal real-time
// 🔹 Hitung total soal langsung dari relasi
    $jumlahSoal = $answers->count();

        return view('pages.mahasiswa.result-detail', compact(
            'user',
            'session',
            'answers',
            'jumlahSoal',
            'jumlahBenar',
            'totalSalah',
            'durasi',
            'patternCounts',
            'diagnostics',
            'topicResults',
            'topicProgress',
            'averageScore',  // <--- TAMBAHKAN INI (JANGAN LUPA KOMA)
            'finalResult',
            'topicAccumulatedScores'
        ));
    }

    /**
     * 🔹 Export hasil ke PDF
     */
public function exportPdf(QuizSession $session)
{
    $userId = session('mahasiswa_id') ?? auth()->id();
    $authUser = auth()->user();

    if ((int)$session->user_id !== (int)$userId) {
        if (!$authUser || !in_array($authUser->role, ['admin', 'dosen'])) {
            abort(403, 'Akses ditolak.');
        }
    }

    $user = $authUser ?? User::find($userId);
    // 🔹 Ambil jawaban beserta topik
    $answers = $session->answers()->with('question.topic')->get();

    // 🔹 Hitung benar / total
    $jumlahBenar = $answers->where('is_correct_answer', true)
                           ->where('is_correct_reason', true)
                           ->count();
    $jumlahSoal = $answers->count();
    $persentase = $jumlahSoal > 0 ? round(($jumlahBenar / $jumlahSoal) * 100, 1) : 0;

    // 🔹 Tentukan label konsepsi (0–3)
    $answers->each(function ($ans) {
        $confC = $ans->confidence_concept;
        $confR = $ans->confidence_reason;
        $isA = $ans->is_correct_answer;
        $isR = $ans->is_correct_reason;

        if ($isA && $isR) {
            $ans->score_label = 'Paham Stabil';
        } elseif ($isA xor $isR) {
            $ans->score_label = 'Error / Lucky Guess';
        } else {
            $ragu = ['Ragu', 'Tidak yakin', 'Sama sekali tidak yakin'];
            $ans->score_label = (in_array($confC, $ragu) && in_array($confR, $ragu))
                ? 'Miskonsepsi Lemah'
                : 'Miskonsepsi Kuat';
        }
    });

    // 🔹 Buat ringkasan per topik
    $topicResults = [];
    foreach ($session->quiz->topics as $topic) {
        $topicAnswers = $answers->where('question.topic_id', $topic->id);
        if ($topicAnswers->isEmpty()) continue;

        $counts = $topicAnswers->groupBy('score_label')->map->count();
        $summary = collect($counts)
            ->map(fn($v, $k) => "$k ($v)")
            ->join(', ');

        $topicResults[] = [
            'name' => $topic->name,
            'summary' => "Pada materi ini terdapat: {$summary}.",
        ];
    }

    // 🔹 Ambil diagnostik (jika ada)
    $diagnostics = $session->diagnostics()->with('topic')->get();

    // 🔹 Generate PDF
    $pdf = Pdf::loadView('pages.mahasiswa.result-pdf', [
        'user' => $user,
        'session' => $session,
        'answers' => $answers,
        'jumlahBenar' => $jumlahBenar,
        'jumlahSoal' => $jumlahSoal,
        'persentase' => $persentase,
        'diagnostics' => $diagnostics,
        'topicResults' => $topicResults, // ✅ biar bagian “Ringkasan Per Materi” tidak kosong
    ])->setPaper('a4', 'portrait');

    // 🔹 Pilihan hasil
    // 1️⃣ Buka di tab baru (PDF view)
    // return $pdf->stream("Hasil_Kuis_{$user->name}.pdf");

    // 2️⃣ Langsung unduh otomatis (rekomendasi)
    $filename = 'Laporan_Kuis_' . str_replace(' ', '_', $user->name) . '_' . now()->format('d-m-Y') . '.pdf';
    return $pdf->download($filename);
}

}
