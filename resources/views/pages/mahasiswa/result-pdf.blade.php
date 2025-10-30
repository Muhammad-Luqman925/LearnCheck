<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Kuis - {{ $user->name }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333;
            font-size: 12px;
            margin: 25px;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #2A8E9E;
            margin-bottom: 12px;
            padding-bottom: 8px;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            color: #2A8E9E;
            margin-bottom: 6px;
        }

        h3 {
            margin-top: 18px;
            color: #2A8E9E;
            border-bottom: 1px solid #2A8E9E;
            padding-bottom: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        th, td {
            border: 1px solid #999;
            padding: 6px 8px;
            vertical-align: top;
        }

        th {
            background: #eaf6f8;
            color: #333;
            font-weight: bold;
        }

        tr:nth-child(even) { background: #f9f9f9; }

        .status { font-weight: bold; color: #2A8E9E; }

        .footer {
            font-size: 10px;
            text-align: center;
            margin-top: 20px;
            color: #666;
            border-top: 1px dashed #ccc;
            padding-top: 6px;
        }

        /* 🧩 FIX: supaya tabel tidak terpotong */
        thead { display: table-header-group; }
        tfoot { display: table-row-group; }
        tr { page-break-inside: avoid; }
        h3 { page-break-before: always; }
        h3:first-of-type { page-break-before: auto; }

        /* Lebih halus untuk jarak antar elemen */
        p { margin: 2px 0; }
    </style>
</head>
<body>
    {{-- 🔹 HEADER --}}
    <div class="header">
        <h2 class="title">Laporan Hasil Kuis Adaptif</h2>
        <p>
            Nama: <strong>{{ $user->name }}</strong><br>
            Tanggal: {{ $session->created_at->format('d M Y') }}
        </p>
        <p>
            Jumlah Soal: {{ $jumlahSoal }} &nbsp;|&nbsp;
            Benar: {{ $jumlahBenar }} &nbsp;|&nbsp;
            Skor: <strong>{{ $persentase }}%</strong>
        </p>
    </div>

    {{-- 🔹 DETAIL JAWABAN --}}
    <h3>Detail Jawaban Setiap Soal</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 110px;">Topik</th>
                <th>Pertanyaan</th>
                <th style="width: 100px;">Jawaban</th>
                <th style="width: 100px;">Alasan</th>
                <th style="width: 120px;">Status Konsepsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($answers as $i => $answer)
                @php
                    $label = $answer->score_label ??
                        ($answer->is_correct_answer && $answer->is_correct_reason
                            ? 'Paham Stabil'
                            : 'Miskonsepsi / Error');
                    $color = match (true) {
                        str_contains(strtolower($label), 'stabil') => '#28a745',
                        str_contains(strtolower($label), 'mantap') => '#70b849',
                        str_contains(strtolower($label), 'error') => '#f6c23e',
                        str_contains(strtolower($label), 'lemah') => '#ff8c00',
                        str_contains(strtolower($label), 'kuat') => '#e74c3c',
                        default => '#555',
                    };
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $i + 1 }}</td>
                    <td>{{ $answer->question->topic->name ?? '-' }}</td>
                    <td>{{ $answer->question->question_text }}</td>
                    <td>{{ $answer->selected_answer }}</td>
                    <td>{{ $answer->selected_reason }}</td>
                    <td style="color: {{ $color }};"><strong>{{ $label }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- 🔹 RINGKASAN PER MATERI --}}
    <h3>Ringkasan Pemahaman Per Materi</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 160px;">Materi / Topik</th>
                <th>Ringkasan Pemahaman & Feedback</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($topicResults ?? [] as $topic)
                <tr>
                    <td><strong>{{ $topic['name'] }}</strong></td>
                    <td>
                        <p><strong>{{ $topic['summary'] ?? '-' }}</strong></p>
                        @if (!empty($topic['details']))
                            <ul style="margin: 4px 0 0 12px; padding: 0;">
                                @foreach ($topic['details'] as $detail)
                                    <li>
                                        Soal {{ $detail['no'] }} — 
                                        <strong>{{ $detail['status'] }}</strong>:
                                        {{ $detail['feedback'] }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" style="text-align:center; color:#777; font-style:italic;">
                        Belum ada data hasil per materi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- 🔹 FOOTER --}}
    <div class="footer">
        * Laporan ini dihasilkan otomatis oleh sistem analisis kuis adaptif <strong>LearnCheck</strong>.<br>
        Berdasarkan kombinasi jawaban, alasan, dan tingkat keyakinan (Tier 1–4).
    </div>
</body>
</html>
