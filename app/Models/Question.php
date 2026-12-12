<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'topic_id',
        'difficulty',  // ganti dari 'level'
        'name',
        'question_text',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer_text',
        'reason_a',
        'reason_b',
        'reason_c',
        'reason_d',
        'correct_reason_text',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // 🔹 Relasi ke topik
    public function topic()
    {
        return $this->belongsTo(Topic::class)->withTrashed();
    }

    // 🔹 Relasi ke jawaban mahasiswa
    public function answers()
    {
        return $this->hasMany(QuizAnswer::class);
    }

    // 🔹 Scope untuk soal aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // 🔹 Scope untuk filter kesulitan
    public function scopeDifficulty($query, $level)
    {
        return $query->where('difficulty', $level);
    }

    // 🔹 Getter opsi jawaban
    public function getOptionsAttribute()
    {
        return array_filter([$this->option_a, $this->option_b, $this->option_c, $this->option_d]);
    }

    // 🔹 Getter opsi alasan
    public function getReasonOptionsAttribute()
    {
        return array_filter([$this->reason_a, $this->reason_b, $this->reason_c, $this->reason_d]);
    }

    // 🔹 Saat dihapus permanen, jaga histori mahasiswa (soft delete tetap pertahankan relasi)
    protected static function booted()
    {
        static::deleting(function ($question) {
            if ($question->isForceDeleting()) {
                $question->answers()->update(['question_id' => null]);
            }
        });
    }
}
