<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuestionResource\Pages;
use App\Models\Question;
use App\Models\Topic;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Facades\Filament;

class QuestionResource extends Resource
{
    protected static ?string $model = Question::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static ?string $navigationGroup = 'Bank Soal';
    protected static ?string $navigationLabel = 'Kumpulan Soal';
    protected static ?string $modelLabel = 'Soal';
    protected static ?string $pluralModelLabel = 'Kumpulan Soal';
    protected static ?int $navigationSort = 2;
    protected static ?string $slug = 'questions';

    // 🔒 tampil hanya untuk dosen & admin
    public static function shouldRegisterNavigation(): bool
    {
        $user = Filament::auth()->user();
        return $user && in_array($user->role, ['admin', 'dosen']);
    }

    // ✅ Badge jumlah soal di sidebar
    public static function getNavigationBadge(): ?string
    {
        return (string) Question::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary'; // opsi lain: success, warning, danger, gray
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('topic_id')
                    ->label('Topik')
                    ->options(Topic::pluck('name', 'id'))
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('name')
                    ->label('Kode Soal / Nama Soal')
                    ->required(),

                Forms\Components\Select::make('difficulty')
                    ->label('Tingkat Kesulitan')
                    ->options([
                        'mudah' => 'Mudah',
                        'sedang' => 'Sedang',
                        'sulit' => 'Sulit',
                    ])
                    ->required(),

                Forms\Components\Textarea::make('question_text')
                    ->label('Teks Pertanyaan')
                    ->rows(3)
                    ->required(),

                Forms\Components\Section::make('Opsi Jawaban (Konsep)')
                    ->schema([
                        Forms\Components\Textarea::make('option_a')->label('Opsi A'),
                        Forms\Components\Textarea::make('option_b')->label('Opsi B'),
                        Forms\Components\Textarea::make('option_c')->label('Opsi C'),
                        Forms\Components\Textarea::make('option_d')->label('Opsi D'),
                        Forms\Components\TextInput::make('correct_answer_text')
                            ->label('Jawaban Benar (Teks)')
                            ->placeholder('contoh: A')
                            ->required(),
                    ])
                    ->collapsible(),

                Forms\Components\Section::make('Opsi Alasan (Reasoning)')
                    ->schema([
                        Forms\Components\Textarea::make('reason_a')->label('Alasan A'),
                        Forms\Components\Textarea::make('reason_b')->label('Alasan B'),
                        Forms\Components\Textarea::make('reason_c')->label('Alasan C'),
                        Forms\Components\Textarea::make('reason_d')->label('Alasan D'),
                        Forms\Components\TextInput::make('correct_reason_text')
                            ->label('Alasan Benar (Teks)')
                            ->placeholder('contoh: C')
                            ->required(),
                    ])
                    ->collapsible(),

                Forms\Components\Toggle::make('is_active')
                    ->label('Aktifkan Soal?')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('topic.name')
                    ->label('Topik')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Kode Soal'),

                Tables\Columns\TextColumn::make('difficulty')
                    ->label('Kesulitan')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'mudah' => 'success',
                        'sedang' => 'warning',
                        'sulit' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif?')
                    ->onIcon('heroicon-o-check-circle')
                    ->offIcon('heroicon-o-x-circle')
                    ->onColor('success')
                    ->offColor('danger'),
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
                Tables\Actions\DeleteBulkAction::make()->label('Hapus Terpilih'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuestions::route('/'),
            'create' => Pages\CreateQuestion::route('/create'),
            'edit' => Pages\EditQuestion::route('/{record}/edit'),
        ];
    }
}
