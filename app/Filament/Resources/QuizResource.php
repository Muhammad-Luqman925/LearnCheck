<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuizResource\Pages;
use App\Models\Quiz;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;

class QuizResource extends Resource
{
    protected static ?string $model = Quiz::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationGroup = 'Bank Soal';
    protected static ?string $navigationLabel = 'Daftar Kuis';
    protected static ?string $pluralModelLabel = 'Kuis';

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

                        // ✅ Input durasi dalam menit (disimpan dalam detik)
                        Forms\Components\TextInput::make('duration')
                            ->label('Durasi (menit)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(180)
                            ->required()
                            ->default(10)
                            ->hint('Masukkan dalam menit, contoh: 30 = 30 menit')
                            // Saat form edit dibuka, ubah detik → menit
                            ->afterStateHydrated(function ($component, $record) {
                                if ($record && $record->duration) {
                                    $component->state(round($record->duration / 60));
                                }
                            })
                            // Saat disimpan, ubah menit → detik
                            ->dehydrateStateUsing(fn ($state) => (int) $state * 60)
                            ->helperText('Durasi akan otomatis dikonversi ke detik di sistem.'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktifkan Kuis Ini?')
                            ->default(false),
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

                // ✅ Tampilkan durasi dalam menit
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
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
