<?php

namespace App\Imports;

use App\Models\ClassModel;
use App\Models\Major;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MahasiswaImport implements ToModel, WithHeadingRow
{
    private string $defaultPasswordHash;

    /** @var array<string, Major> */
    private array $majorCache = [];

    /** @var array<string, ClassModel> */
    private array $classCache = [];

    public function __construct()
    {
        $this->defaultPasswordHash = Hash::make('password123');
    }

    public function model(array $row)
    {
        $name = trim((string) ($row['nama'] ?? $row['name'] ?? ''));
        $nim = trim((string) ($row['nim'] ?? $row['nisn'] ?? ''));
        $email = trim((string) ($row['email'] ?? ''));

        if ($name === '' || $nim === '') {
            return null;
        }

        if ($email === '') {
            $email = 'mhs' . preg_replace('/\s+/', '', $nim) . '@learncheck.test';
        }

        if (User::where('nim', $nim)->orWhere('email', $email)->exists()) {
            return null;
        }

        $majorName = trim((string) ($row['jurusan'] ?? $row['major'] ?? ''));
        $major = null;
        if ($majorName !== '') {
            $key = strtolower($majorName);
            $major = $this->majorCache[$key] ??= Major::firstOrCreate(['name' => $majorName]);
        }

        $className = trim((string) ($row['kelas'] ?? $row['class'] ?? ''));
        $classModel = null;
        if ($className !== '' && $major) {
            $cKey = $major->id . '|' . strtolower($className);
            $classModel = $this->classCache[$cKey] ??= ClassModel::firstOrCreate([
                'name' => $className,
                'major_id' => $major->id,
            ]);
        }

        $rawPassword = trim((string) ($row['password'] ?? ''));

        return new User([
            'name' => $name,
            'nim' => $nim,
            'email' => $email,
            'university' => trim((string) ($row['institusi'] ?? $row['universitas'] ?? $row['university'] ?? '')) ?: null,
            'major_id' => $major?->id,
            'class_id' => $classModel?->id,
            'role' => 'mahasiswa',
            'password' => $rawPassword !== '' ? Hash::make($rawPassword) : $this->defaultPasswordHash,
        ]);
    }
}
