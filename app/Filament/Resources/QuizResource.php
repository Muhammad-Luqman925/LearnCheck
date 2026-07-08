<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuizResource\Pages;
use App\Models\Quiz;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class QuizResource extends Resource
{
    protected static ?string $model = Quiz::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationGroup = 'Bank Soal';
    protected static ?string $navigationLabel = 'Daftar Kuis';
    protected static ?string $modelLabel = 'Kuis';
    protected static ?string $pluralModelLabel = 'Daftar Kuis';
    protected static ?int $navigationSort = 3;

    // ✅ Tampilkan badge jumlah kuis di sidebar
    public static function getNavigationBadge(): ?string
    {
        return (string) Quiz::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info'; // bisa: primary, success, warning, danger, gray
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Kuis')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Kuis')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(2)
                            ->placeholder('Opsional'),

                        // ✅ Input durasi (menit → detik)
                        Forms\Components\TextInput::make('duration')
                            ->label('Durasi (menit)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(180)
                            ->required()
                            ->default(10)
                            ->hint('Masukkan dalam menit, contoh: 30 = 30 menit')
                            ->afterStateHydrated(function ($component, $record) {
                                if ($record && $record->duration) {
                                    $component->state(round($record->duration / 60));
                                }
                            })
                            ->dehydrateStateUsing(fn ($state) => (int) $state * 60)
                            ->helperText('Durasi akan otomatis dikonversi ke detik di sistem.'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktifkan Kuis Ini?')
                            ->default(false),

                        Forms\Components\TextInput::make('access_code')
                            ->label('Kode Kuis')
                            ->helperText('Kosongkan jika ingin kode dibuat otomatis oleh sistem')
                            ->maxLength(20)
                            ->nullable()
                            ->unique(ignoreRecord: true)
                            ->dehydrateStateUsing(function ($state) {
                                return $state ?: strtoupper(Str::random(6));
                            }),

                    ]),

                Forms\Components\Section::make('Pilih Topik')
                    ->description('Pilih satu atau lebih topik yang akan dimasukkan ke dalam kuis ini.')
                    ->schema([
                        Forms\Components\Select::make('topics')
                            ->label('Topik')
                            ->multiple()
                            ->relationship('topics', 'name')
                            ->required()
                            ->preload()
                            ->searchable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Kuis')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('access_code')
                ->label('Kode Kuis')
                ->copyable() // 🔥 bisa klik-copy
                ->badge()
                ->color('warning')
                ->sortable()
                ->searchable(),


                Tables\Columns\TextColumn::make('duration')
                    ->label('Durasi')
                    ->formatStateUsing(fn ($state) => $state ? round($state / 60) . ' menit' : '-')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('topics.name')
                    ->label('Topik')
                    ->badge()
                    ->limit(30)
                    ->separator(', '),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i'),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make()->label('Ubah'),
                Tables\Actions\DeleteAction::make()->label('Hapus'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuizzes::route('/'),
            'create' => Pages\CreateQuiz::route('/create'),
            'edit' => Pages\EditQuiz::route('/{record}/edit'),
        ];
    }
}
