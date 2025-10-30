<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use EightyNine\ExcelImport\ExcelImportAction;
use Filament\Notifications\Notification;
use App\Imports\QuestionsImport;
use Maatwebsite\Excel\HeadingRowImport;
class ImportQuestions extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-tray';
    protected static ?string $navigationLabel = 'Import Soal dari Excel';
    protected static ?string $navigationGroup = 'Bank Soal';
    protected static ?string $slug = 'import-questions';
    protected static string $view = 'filament.pages.import-questions';

    protected function getHeaderActions(): array
    {
        return [
            ExcelImportAction::make()
                ->color('success')
                ->label('📥 Import Soal Excel')
                ->slideOver()
                ->use(QuestionsImport::class)

                // 🧩 Validasi isi file
                ->validateUsing([
                    'topik' => 'required|string',
                    'kode_soal' => 'required|string',
                    'difficulty' => 'required|string',
                    'pertanyaan' => 'required|string',
                    'opsi_a' => 'required|string',
                    'opsi_b' => 'required|string',
                    'opsi_c' => 'required|string',
                    'opsi_d' => 'required|string',
                    'jawaban_benar' => 'required|string',
                    'alasan_a' => 'required|string',
                    'alasan_b' => 'required|string',
                    'alasan_c' => 'required|string',
                    'alasan_d' => 'required|string',
                    'alasan_benar' => 'required|string',
                ])
                    ->validateUsing([
                        'pertanyaan' => 'required',
                        'difficulty' => 'required',
                    ])

                ->beforeImport(function ($data, $livewire, $excelImportAction) {
                    // Ambil file upload dari form
                    $uploadedFile = $data['upload'] ?? null;

                    if (!$uploadedFile) {
                        throw new \Exception('File tidak ditemukan saat upload.');
                    }

                    // Pastikan ini objek Livewire TemporaryUploadedFile
                    if (is_array($uploadedFile)) {
                        $uploadedFile = $uploadedFile[0] ?? null;
                    }

                    if (is_object($uploadedFile) && method_exists($uploadedFile, 'getRealPath')) {
                        $path = $uploadedFile->getRealPath();
                    } else {
                        throw new \Exception('Gagal membaca file upload (format tidak dikenali).');
                    }

                    // Ambil header langsung dari file Excel
                    $headings = (new \Maatwebsite\Excel\HeadingRowImport)->toArray($path)[0][0] ?? [];
                    $headings = array_map(fn($h) => strtolower(trim($h)), $headings);

                    // Daftar kolom yang diharapkan
                    $expected = [
                        'topik','kode_soal','difficulty','pertanyaan',
                        'opsi_a','opsi_b','opsi_c','opsi_d',
                        'jawaban_benar',
                        'alasan_a','alasan_b','alasan_c','alasan_d','alasan_benar'
                    ];

                    $expected = array_map(fn($h) => strtolower(trim($h)), $expected);

                    $missing = array_diff($expected, $headings);
                    if ($missing) {
                        throw new \Exception('Kolom Excel tidak sesuai: ' . implode(', ', $missing));
                    }
                })
                // ✅ Notif sukses setelah import
                ->afterImport(function () {
                    Notification::make()
                        ->title('Import Berhasil 🎉')
                        ->body('Semua soal berhasil dimasukkan ke database.')
                        ->success()
                        ->send();
                })

                // 📄 Buat tombol unduh contoh format Excel
                ->sampleExcel(
                    sampleData: [[
                        'topik' => 'Cermin Datar',
                        'kode_soal' => 'CD1',
                        'difficulty' => 'Mudah',
                        'pertanyaan' => 'Contoh pertanyaan...',
                        'opsi_a' => 'Opsi A',
                        'opsi_b' => 'Opsi B',
                        'opsi_c' => 'Opsi C',
                        'opsi_d' => 'Opsi D',
                        'jawaban_benar' => 'opsi_b',
                        'alasan_a' => 'Alasan A',
                        'alasan_b' => 'Alasan B',
                        'alasan_c' => 'Alasan C',
                        'alasan_d' => 'Alasan D',
                        'alasan_benar' => 'alasan_b',
                    ]],
                    fileName: 'sample_soal.xlsx',
                    sampleButtonLabel: 'Download Contoh Format'
                ),
        ];
    }
}
