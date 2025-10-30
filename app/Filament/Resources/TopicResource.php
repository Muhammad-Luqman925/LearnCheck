<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TopicResource\Pages;
use App\Models\Topic;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Form;
use Filament\Facades\Filament;

class TopicResource extends Resource
{
    protected static ?string $model = Topic::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationGroup = 'Bank Soal';
    protected static ?string $navigationLabel = 'Daftar Topik';
    protected static ?string $modelLabel = 'Topik';
    protected static ?string $pluralModelLabel = 'Daftar Topik';
    protected static ?int $navigationSort = 1;
    protected static ?string $slug = 'topics';

    // ✅ Badge jumlah topik aktif di sidebar
    public static function getNavigationBadge(): ?string
    {
        // Hanya hitung topik yang aktif
        return (string) Topic::where('is_active', true)->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success'; // Bisa diganti: primary, warning, danger, gray
    }

    // 🔒 hanya dosen & admin yang bisa lihat menu
    public static function shouldRegisterNavigation(): bool
    {
        $user = Filament::auth()->user();
        return $user && in_array($user->role, ['dosen', 'admin']);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Topik')
                ->required()
                ->maxLength(255),

            Forms\Components\Textarea::make('description')
                ->label('Deskripsi Topik')
                ->rows(3)
                ->placeholder('Tuliskan deskripsi singkat tentang topik ini...'),

            Forms\Components\Textarea::make('feedback')
                ->label('Feedback Umum')
                ->rows(3)
                ->placeholder('Tuliskan umpan balik umum untuk topik ini...'),

            Forms\Components\Toggle::make('is_active')
                ->label('Aktifkan Topik Ini?')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Topik')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(50),

                Tables\Columns\TextColumn::make('feedback')
                    ->label('Feedback')
                    ->limit(50),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Status')
                    ->onColor('success')
                    ->offColor('danger')
                    ->onIcon('heroicon-o-check-circle')
                    ->offIcon('heroicon-o-x-circle'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i'),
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
            'index' => Pages\ListTopics::route('/'),
            'create' => Pages\CreateTopic::route('/create'),
            'edit' => Pages\EditTopic::route('/{record}/edit'),
        ];
    }
}
