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
use Illuminate\Support\Facades\Hash;

class MahasiswaResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationGroup = 'Manajemen Mahasiswa';
    protected static ?string $navigationLabel = 'Mahasiswa';
    protected static ?string $modelLabel = 'Mahasiswa';
    protected static ?string $pluralModelLabel = 'Daftar Mahasiswa';
    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nama')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->unique(User::class, 'email', ignorable: fn($record) => $record),

                    Forms\Components\TextInput::make('nim')
                        ->label('NIM')
                        ->required()
                        ->maxLength(50)
                        ->unique(User::class, 'nim', ignorable: fn($record) => $record),

                    Forms\Components\TextInput::make('university')
                        ->label('Universitas')
                        ->maxLength(255)
                        ->nullable(),

                    Forms\Components\Select::make('major_id')
                        ->label('Program Studi')
                        ->options(Major::orderBy('name')->pluck('name', 'id'))
                        ->searchable()
                        ->reactive()
                        ->nullable(),

                    Forms\Components\Select::make('class_id')
                        ->label('Kelas')
                        ->options(function (callable $get) {
                            $majorId = $get('major_id');
                            if (! $majorId) {
                                return [];
                            }
                            return ClassModel::where('major_id', $majorId)->pluck('name', 'id')->toArray();
                        })
                        ->disabled(fn (callable $get) => ! $get('major_id'))
                        ->searchable()
                        ->nullable(),

                    // Password (optional) - only update if filled
                    Forms\Components\TextInput::make('password')
                        ->label('Password (kosong = tidak diubah)')
                        ->password()
                        ->dehydrated(fn($state) => filled($state))
                        ->dehydrateStateUsing(fn($state) => $state ? Hash::make($state) : null)
                        ->helperText('Masukkan untuk mengubah password. Biarkan kosong agar tidak berubah.')
                        ->minLength(8)
                        ->nullable(),
                ]),
            ]);
    }

    // ✅ Badge jumlah mahasiswa aktif
    public static function getNavigationBadge(): ?string
    {
        return (string) User::where('role', 'mahasiswa')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('university')
                    ->label('Universitas')
                    ->searchable()
                    ->toggleable(),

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
                        'primary' => fn($state) => $state === 'mahasiswa',
                    ])
                    ->formatStateUsing(fn($state) => ucfirst($state)),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('university')
                    ->label('Filter Universitas')
                    ->options(fn() => User::whereNotNull('university')->distinct()->pluck('university', 'university')->toArray())
                    ->searchable(),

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
                            ->disabled(fn(callable $get) => !$get('major_id'))
                            ->searchable(),
                    ])
                    ->query(function ($query, array $data) {
                        if (!empty($data['major_id'])) {
                            $query->where('major_id', $data['major_id']);
                        }
                        if (!empty($data['class_id'])) {
                            $query->where('class_id', $data['class_id']);
                        }
                    }),

                Tables\Filters\Filter::make('mahasiswa_only')
                    ->label('Hanya Mahasiswa')
                    ->query(fn($query) => $query->where('role', 'mahasiswa'))
                    ->default(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Ubah'),
                Tables\Actions\DeleteAction::make()->label('Hapus'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('Hapus Terpilih'),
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
