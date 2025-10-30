<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'quiz_id',
        'topic_order',
        'current_topic_index',
        'current_question_index',
        'current_level',
        'extra_question',
        'end_time',
        'started_at',
        'finished_at',
        'stopped_by',
    ];

    protected $casts = [
        'topic_order' => 'array',
        'extra_question' => 'boolean',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'end_time' => 'datetime',
        'num_topics_tuntas' => 'integer',
        'total_items' => 'integer',
    ];

    // 🔹 Relasi utama
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers()
    {
        return $this->hasMany(QuizAnswer::class);
    }

    public function diagnostics()
    {
        return $this->hasMany(Diagnostic::class);
    }

    public function sessionTopics()
    {
        return $this->hasMany(QuizSessionTopic::class);
    }

    // 🔹 Fungsi utilitas
    public function currentTopic()
    {
        $topics = $this->topic_order ?? [];
        $currentTopicId = $topics[$this->current_topic_index] ?? null;

        return $currentTopicId
            ? $this->quiz->topics()->where('topics.id', $currentTopicId)->first()
            : null;
    }

    public function isFinished(): bool
    {
        return !is_null($this->finished_at);
    }
}
