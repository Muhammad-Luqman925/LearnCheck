<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Topic extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'feedback',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi: 1 Topik memiliki banyak Soal
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    /**
     * Relasi: 1 Topik memiliki banyak hasil diagnosis
     */
    public function diagnostics()
    {
        return $this->hasMany(Diagnostic::class);
    }

    /**
     * Relasi: 1 Topik bisa masuk ke banyak Kuis (pivot quiz_topic)
     */
    public function quizzes()
    {
        return $this->belongsToMany(Quiz::class, 'quiz_topic', 'topic_id', 'quiz_id')
                    ->withTimestamps();
    }

    /**
     * Relasi: 1 Topik bisa muncul di banyak sesi kuis adaptif
     */
    public function sessionTopics()
    {
        return $this->hasMany(QuizSessionTopic::class);
    }

    /**
     * Event otomatis saat Topik dihapus:
     * semua soal dalam topik ini juga ikut dihapus.
     */
    protected static function booted()
    {
        static::deleting(function ($topic) {
            $topic->questions()->delete();
        });
    }
}
