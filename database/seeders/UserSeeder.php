<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin utama
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Utama',
                'nim' => null,
                'major_id' => null,
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );
        
        // Dosen contoh
        User::updateOrCreate(
            ['email' => 'riskan-qadar@gmail.com'],
            [
                'name' => 'Dr.Riskan Qadar, M.SI',
                'nim' => null,
                'major_id' => null,
                'password' => Hash::make('RiskanDosen2024'),
                'role' => 'dosen',
            ]
        );
    }
}
