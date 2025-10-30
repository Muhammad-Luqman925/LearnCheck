<?php

namespace App\Filament\Resources\MajorResource\Pages;

use App\Filament\Resources\MajorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMajors extends ListRecords
{
    protected static string $resource = MajorResource::class;

    // ✅ Ubah judul halaman
    protected static ?string $title = 'Daftar Jurusan';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Jurusan')
                ->icon('heroicon-o-plus-circle')
                ->color('success'),
        ];
    }
}
