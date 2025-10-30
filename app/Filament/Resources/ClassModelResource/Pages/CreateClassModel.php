<?php

namespace App\Filament\Resources\ClassModelResource\Pages;

use App\Filament\Resources\ClassModelResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
class CreateClassModel extends CreateRecord
{
    protected static string $resource = ClassModelResource::class;
    protected function getRedirectUrl(): string
    {
        // Setelah berhasil tambah data, langsung kembali ke halaman daftar jurusan
        return $this->getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        Notification::make()
            ->title('Kelas berhasil ditambahkan!')
            ->success()
            ->send();
    }
}
