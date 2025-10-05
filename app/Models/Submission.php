<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
        'user_id', 'quiz_id', 'total_score', 'completed_at', 'improvement_tips'
    ];

    protected $casts = [
        'improvement_tips' => 'array',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function history()
    {
        return $this->hasMany(History::class);
    }
}
