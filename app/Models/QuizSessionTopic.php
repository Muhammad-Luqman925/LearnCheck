<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizSessionTopic extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_session_id',
        'topic_id',
        'status',
        'num_items',
        'num_score3',
        'num_score0',
        'last_level',
        'tuntas_at',
    ];

    public function session()
    {
        return $this->belongsTo(QuizSession::class);
    }

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }
}
