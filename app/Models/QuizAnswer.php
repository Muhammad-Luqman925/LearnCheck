<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_session_id',
        'question_id',
        'topic_id',
        'selected_answer',
        'selected_reason',
        'confidence_concept',
        'confidence_reason',
        'is_correct_answer',
        'is_correct_reason',
        'score',
        'served_difficulty',
        'item_order',
        'is_confirmation',
        'response_time',
    ];

    /**
     * 🔹 Relasi ke sesi kuis
     */
    public function session()
    {
        return $this->belongsTo(QuizSession::class, 'quiz_session_id');
    }

    /**
     * 🔹 Relasi ke soal (pakai soft delete agar soal lama tetap terbaca)
     */
    public function question()
    {
        return $this->belongsTo(Question::class)->withTrashed();
    }

    /**
     * 🔹 Relasi ke topik
     */
    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    /**
     * 🔹 Helper: apakah dua-duanya benar
     */
    public function getIsCorrectAttribute(): bool
    {
        return $this->is_correct_answer && $this->is_correct_reason;
    }
    public function quizSession()
{
    return $this->belongsTo(\App\Models\QuizSession::class, 'quiz_session_id');
}
}
