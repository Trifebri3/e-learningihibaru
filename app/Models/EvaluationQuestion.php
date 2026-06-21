<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationQuestion extends Model
{
    protected $fillable = [
        'evaluation_id',
        'question_text',
        'question_type', // 'text', 'scale', 'single_choice', 'multiple_choice'
        'options', // configured options (array of choices, or scale range config)
        'is_required',
        'order_num'
    ];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
        'order_num' => 'integer'
    ];

    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class);
    }
}
