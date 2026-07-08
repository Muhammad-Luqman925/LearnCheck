<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuizSessionResource\Pages;
use App\Models\QuizSession;
use App\Models\Major;
use App\Models\ClassModel;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Blade; // Tambahkan ini
use Filament\Actions\Action;         // Tambahkan ini (jika menggunakan Filament 3)
use Maatwebsite\Excel\Facades\Excel; // Tambahkan ini
use App\Exports\RekapHasilKuisExport; // Tambahkan ini

class QuizSessionResource extends Resource
{
    protected static ?string $model = QuizSession::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Hasil Kuis';
    protected static ?string $navigationLabel = 'Hasil Kuis Mahasiswa';
    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Hasil Kuis';
    protected static ?string $pluralModelLabel = 'Daftar Hasil Kuis Mahasiswa';

    public static function shouldRegisterNavigation(): bool
    {
        $user = Filament::auth()->user();
        return $user && in_array($user->role, ['admin', 'dosen']);
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) QuizSession::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Mahasiswa')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'), // Biar nama lebih tebal
                Tables\Columns\TextColumn::make('user.university')
                    ->label('Universitas')
                    ->searchable() 
                    ->toggleable(),

                Tables\Columns\TextColumn::make('user.nim')
                    ->label('NIM')
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.class.name')
                    ->label('Kelas')
                    ->sortable(),

                // 🔥 KOLOM BARU: STATUS PEMAHAMAN (BADGE)
                Tables\Columns\TextColumn::make('status_pemahaman')
                    ->label('Kategori Pemahaman')
                    ->badge() // Jadikan tampilan badge (tombol bulat)
                    ->state(function (QuizSession $record) {
                        // 1. Hitung Skor Rata-rata Manual
                        $totalScore = 0;
                        $jumlahSoal = $record->answers->count();

                        if ($jumlahSoal === 0) return '-';

                        foreach ($record->answers as $ans) {
                            $confC = strtolower($ans->confidence_concept);
                            $confR = strtolower($ans->confidence_reason);
                            $isA = $ans->is_correct_answer;
                            $isR = $ans->is_correct_reason;

                            if ($isA && $isR) $totalScore += 3;
                            elseif ($isA xor $isR) $totalScore += 2;
                            elseif (!$isA && !$isR && (in_array($confC, ['ragu','tidak yakin','sama sekali tidak yakin']) || in_array($confR, ['ragu','tidak yakin','sama sekali tidak yakin']))) $totalScore += 1;
                            else $totalScore += 0;
                        }

                        $average = $totalScore / $jumlahSoal;

                        // 2. Return Label
                        if ($average >= 2.5) return 'Paham Benar';
                        if ($average >= 1.5) return 'Parsial/Transisi';
                        if ($average >= 0.5) return 'Miskonsepsi Lemah';
                        return 'Miskonsepsi Kuat';
                    })
                    ->color(function (string $state): string {
                        // 3. Tentukan Warna Badge
                        return match ($state) {
                            'Paham Benar' => 'success', // Hijau
                            'Parsial/Transisi' => 'warning', // Kuning
                            'Miskonsepsi Lemah' => 'orange', // Orange (filament support danger/warning/success/gray/info) -> biasanya warning/orange
                            'Miskonsepsi Kuat' => 'danger', // Merah
                            default => 'gray',
                        };
                    })
                    ->tooltip(function (QuizSession $record) {
                        // Tambahan: Pas di-hover muncul nilai aslinya
                        // Kita hitung ulang (agak boros dikit tapi aman buat tooltip)
                        $totalScore = 0;
                        $jumlahSoal = $record->answers->count();
                        if($jumlahSoal == 0) return 'Skor: 0';
                        
                        foreach ($record->answers as $ans) {
                             $confC = strtolower($ans->confidence_concept);
                             $confR = strtolower($ans->confidence_reason);
                             $isA = $ans->is_correct_answer;
                             $isR = $ans->is_correct_reason;
 
                             if ($isA && $isR) $totalScore += 3;
                             elseif ($isA xor $isR) $totalScore += 2;
                             elseif (!$isA && !$isR && (in_array($confC, ['ragu','tidak yakin','sama sekali tidak yakin']) || in_array($confR, ['ragu','tidak yakin','sama sekali tidak yakin']))) $totalScore += 1;
                             else $totalScore += 0;
                        }
                        $avg = round($totalScore / $jumlahSoal, 2);
                        return "Rata-rata Skor: {$avg}";
                    }),

                Tables\Columns\TextColumn::make('started_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true), // Disembunyikan default biar gak penuh

                // ✅ GANTI DENGAN INI (DURASI PENGERJAAN):
                Tables\Columns\TextColumn::make('durasi_pengerjaan')
                    ->label('Waktu Pengerjaan')
                    ->state(function (QuizSession $record) {
                        // 1. Cek apakah sudah selesai
                        if (!$record->finished_at || !$record->started_at) {
                            return '-'; // Atau 'Belum Selesai'
                        }

                        // 2. Hitung Selisih Waktu
                        $start = $record->started_at;
                        $end = $record->finished_at;
                        
                        // 3. Format Tampilan (Jam : Menit : Detik)
                        // Kalau lebih dari 1 jam, tampilkan jamnya
                        if ($end->diffInHours($start) > 0) {
                            return $end->diff($start)->format('%h jam %i mnt');
                        }

                        // Kalau cuma menit & detik (Standard kuis)
                        return $end->diff($start)->format('%i mnt %s dtk');
                    }),

                    
            ])
            ->headerActions([ // 🔥 TAMBAHKAN ACTION DI SINI
        Tables\Actions\Action::make('export_rekap')
            ->label('Download Data Excel (Semua)')
            ->color('success')
            ->icon('heroicon-o-arrow-down-tray')
            ->action(function () {
                // Memanggil class Export yang sudah kita buat
                return Excel::download(new RekapHasilKuisExport, 'rekap_hasil_kuis_mahasiswa_' . now()->format('Ymd_His') . '.xlsx');
            })
            ->requiresConfirmation() // Opsional: Konfirmasi sebelum download
    ])
            ->defaultSort('created_at', 'desc') // Urutkan dari yang terbaru
            ->filters([
                Tables\Filters\Filter::make('today')
                    ->label('Kuis Hari Ini')
                    ->query(fn ($query) => $query->whereDate('created_at', now()->toDateString())),

                Tables\Filters\Filter::make('jurusan_kelas')
                    ->label('Filter Jurusan & Kelas')
                    ->form([
                        Forms\Components\Select::make('major_id')
                            ->label('Jurusan')
                            ->options(Major::pluck('name', 'id'))
                            ->searchable()
                            ->reactive(),

                        Forms\Components\Select::make('class_id')
                            ->label('Kelas')
                            ->options(function (callable $get) {
                                $majorId = $get('major_id');
                                if (!$majorId) return [];
                                return ClassModel::where('major_id', $majorId)->pluck('name', 'id')->toArray();
                            })
                            ->disabled(fn (callable $get) => !$get('major_id'))
                            ->searchable(),
                    ])
                    ->query(function ($query, array $data) {
                        if ($data['major_id']) $query->whereHas('user.major', fn ($q) => $q->where('id', $data['major_id']));
                        if ($data['class_id']) $query->whereHas('user.class', fn ($q) => $q->where('id', $data['class_id']));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('Detail'),
                Tables\Actions\DeleteAction::make()->label(''), // Hapus ikon tong sampah aja biar rapi
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('Hapus Terpilih'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuizSessions::route('/'),
            'view' => Pages\ViewQuizSession::route('/{record}'),
        ];
    }
}