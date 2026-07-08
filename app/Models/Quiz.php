<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'duration',
        'is_active',
        'access_code',
    ];

    /** 
     * Relasi ke topik (many-to-many)
     */
public function topics()
{
    return $this->belongsToMany(Topic::class, 'quiz_topic', 'quiz_id', 'topic_id')
                ->withTimestamps();
}
    /**
     * Relasi ke sesi kuis mahasiswa
     */
    public function sessions()
    {
        return $this->hasMany(QuizSession::class);
    }

        // Scope: hanya kuis aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Accessor: label status
    public function getStatusLabelAttribute()
    {
        return $this->is_active ? 'Aktif' : 'Nonaktif';
    }
}
