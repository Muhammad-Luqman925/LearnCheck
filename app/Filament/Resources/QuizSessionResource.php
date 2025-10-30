<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuizSessionResource\Pages;
use App\Models\QuizSession;
use App\Models\User;
use App\Models\Major;
use App\Models\ClassModel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Facades\Filament;

class QuizSessionResource extends Resource
{
    protected static ?string $model = QuizSession::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Hasil Kuis';
    protected static ?string $navigationLabel = 'Hasil Kuis Mahasiswa';
    protected static ?int $navigationSort = 1;

    // ✅ Label Bahasa Indonesia
    protected static ?string $modelLabel = 'Hasil Kuis';
    protected static ?string $pluralModelLabel = 'Daftar Hasil Kuis Mahasiswa';

    // ✅ Menentukan siapa saja yang bisa lihat menu ini
    public static function shouldRegisterNavigation(): bool
    {
        $user = Filament::auth()->user();
        return $user && in_array($user->role, ['admin', 'dosen']);
    }

    // ✅ Tambahkan badge (angka jumlah hasil kuis)
    public static function getNavigationBadge(): ?string
    {
        // Bisa filter sesuai role
        $user = Filament::auth()->user();

        if ($user && $user->role === 'dosen') {
            // misal nanti kalau dosen hanya melihat mahasiswa bimbingan tertentu
            return (string) QuizSession::count();
        }

        // default untuk admin
        return (string) QuizSession::count();
    }

    // (Opsional) ubah warna badge-nya
    public static function getNavigationBadgeColor(): ?string
    {
        return 'success'; // pilihan: primary, success, warning, danger, gray
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Mahasiswa')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.nim')
                    ->label('NIM')
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.major.name')
                    ->label('Jurusan')
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.class.name')
                    ->label('Kelas')
                    ->sortable(),

                Tables\Columns\TextColumn::make('answers_count')
                    ->label('Jumlah Soal')
                    ->counts('answers')
                    ->sortable(),

                Tables\Columns\TextColumn::make('started_at')
                    ->label('Mulai')
                    ->dateTime('d M Y H:i'),

                Tables\Columns\TextColumn::make('finished_at')
                    ->label('Selesai')
                    ->dateTime('d M Y H:i'),
            ])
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
                                if (!$majorId) {
                                    return [];
                                }

                                return ClassModel::where('major_id', $majorId)
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->disabled(fn (callable $get) => !$get('major_id'))
                            ->searchable(),
                    ])
                    ->query(function ($query, array $data) {
                        if ($data['major_id']) {
                            $query->whereHas('user.major', fn ($q) => $q->where('id', $data['major_id']));
                        }

                        if ($data['class_id']) {
                            $query->whereHas('user.class', fn ($q) => $q->where('id', $data['class_id']));
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('Lihat Detail'),
                Tables\Actions\DeleteAction::make()->label('Hapus'),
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
