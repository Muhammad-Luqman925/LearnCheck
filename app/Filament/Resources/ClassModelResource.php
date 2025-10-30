<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClassModelResource\Pages;
use App\Models\ClassModel;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;

class ClassModelResource extends Resource
{
    protected static ?string $model = ClassModel::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Kelas';
    protected static ?string $navigationGroup = 'Master Data';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Kelas')
                ->required()
                ->maxLength(100),

            Forms\Components\Select::make('major_id')
                ->label('Jurusan')
                ->relationship('major', 'name')
                 ->preload()
                ->searchable()
                ->required(),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')->sortable(),
            Tables\Columns\TextColumn::make('name')->label('Nama Kelas')->searchable(),
            Tables\Columns\TextColumn::make('major.name')->label('Jurusan'),
            Tables\Columns\TextColumn::make('created_at')->label('Dibuat')->date(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClassModels::route('/'),
            'create' => Pages\CreateClassModel::route('/create'),
            'edit' => Pages\EditClassModel::route('/{record}/edit'),
        ];
    }
}
