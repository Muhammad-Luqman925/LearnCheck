<?php

namespace App\Filament\Resources\ClassModelResource\Pages;

use App\Filament\Resources\ClassModelResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListClassModels extends ListRecords
{
    protected static string $resource = ClassModelResource::class;

    // ✅ Judul halaman (ganti "Class Models" → "Daftar Kelas")
    protected static ?string $title = 'Daftar Kelas';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Kelas') // ✅ ubah teks tombol
                ->icon('heroicon-o-plus-circle') // opsional: tambah ikon
                ->color('success'), // opsional: ubah warna tombol (hijau)
        ];
    }
}
