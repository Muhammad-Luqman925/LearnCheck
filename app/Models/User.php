<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

// TAMBAHAN 2 (di implements)
class User extends Authenticatable implements MustVerifyEmail, FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nim',
        'university',
        'jurusan',
        'email',
        'password',
        'role',
        'major_id',
        'class_id',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- relasi ke tabel lain ---
    public function quizSessions()
    {
        return $this->hasMany(QuizSession::class);
    }

    public function diagnostics()
    {
        return $this->hasMany(Diagnostic::class);
    }

    // --- helper role ---
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isDosen(): bool { return $this->role === 'dosen'; }
    public function isMahasiswa(): bool { return $this->role === 'mahasiswa'; }

    // --- helper untuk validasi login ---
    public function requiresPassword(): bool
    {
        return in_array($this->role, ['dosen', 'admin']);
    }
    public function major()
    {
        return $this->belongsTo(Major::class, 'major_id');
    }
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    // TAMBAHAN 3 (FUNGSI BARU)
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin() || $this->isDosen();
    }
}