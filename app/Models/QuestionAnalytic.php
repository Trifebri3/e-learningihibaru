<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionAnalytic extends Model
{
    protected $fillable = [
        'quiz_id',
        'question_index',
        'question_text',
        'difficulty_index',
        'discrimination_index',
        'omission_rate',
        'attempts_count',
        'evaluation_label',
        'distractor_stats',
        'computed_at',
    ];

    protected $casts = [
        'difficulty_index' => 'float',
        'discrimination_index' => 'float',
        'omission_rate' => 'float',
        'distractor_stats' => 'array',
        'computed_at' => 'datetime',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }
}
