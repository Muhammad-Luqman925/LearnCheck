<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MajorResource\Pages;
use App\Models\Major;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;

class MajorResource extends Resource
{
    protected static ?string $model = Major::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Jurusan';
    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $modelLabel = 'Jurusan';
    protected static ?string $pluralModelLabel = 'Daftar Jurusan';

    // ✅ Tambahkan badge jumlah jurusan di sidebar
    public static function getNavigationBadge(): ?string
    {
        return (string) Major::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary'; // Bisa: success, warning, danger, gray
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Jurusan')
                ->required()
                ->maxLength(100),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')
                ->label('ID')
                ->sortable(),

            Tables\Columns\TextColumn::make('name')
                ->label('Nama Jurusan')
                ->searchable(),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Dibuat')
                ->date(),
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
            'index' => Pages\ListMajors::route('/'),
            'create' => Pages\CreateMajor::route('/create'),
            'edit' => Pages\EditMajor::route('/{record}/edit'),
        ];
    }
}
