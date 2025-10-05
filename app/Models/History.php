<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $table = 'history';

    protected $fillable = [
        'submission_id', 'question_id', 'user_answer', 'correct', 'marked_at'
    ];

    protected $casts = [
        'marked_at' => 'datetime'
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
