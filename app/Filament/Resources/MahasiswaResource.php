<?php

namespace App\Filament\Resources;

use App\Models\User;
use App\Models\Major;
use App\Models\ClassModel;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Filament\Resources\MahasiswaResource\Pages;

class MahasiswaResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationGroup = 'Manajemen mahasiswa';
    protected static ?string $navigationLabel = 'Mahasiswa';
    protected static ?string $pluralLabel = 'Mahasiswa';
    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),

                Tables\Columns\TextColumn::make('nim')
                    ->label('NIM')
                    ->searchable(),

                Tables\Columns\TextColumn::make('major.name')
                    ->label('Jurusan')
                    ->sortable(),

                Tables\Columns\TextColumn::make('class.name')
                    ->label('Kelas')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('role')
                    ->label('Status')
                    ->colors([
                        'primary' => fn ($state) => $state === 'mahasiswa',
                    ]),
            ])
            ->filters([
                // 🎓 Filter Jurusan & Kelas (dependent)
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
                        // Filter otomatis berdasarkan jurusan & kelas
                        if ($data['major_id']) {
                            $query->where('major_id', $data['major_id']);
                        }
                        if ($data['class_id']) {
                            $query->where('class_id', $data['class_id']);
                        }
                    }),

                // 🧩 Filter tambahan: hanya tampilkan mahasiswa
                Tables\Filters\Filter::make('mahasiswa_only')
                    ->label('Hanya Mahasiswa')
                    ->query(fn ($query) => $query->where('role', 'mahasiswa'))
                    ->default(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMahasiswas::route('/'),
            'create' => Pages\CreateMahasiswa::route('/create'),
            'edit' => Pages\EditMahasiswa::route('/{record}/edit'),
        ];
    }
}
