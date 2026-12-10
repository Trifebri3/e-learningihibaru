<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParticipantInsight extends Model
{
    protected $fillable = [
        'user_id',
        'program_id',
        'attendance_rate',
        'avg_score',
        'assignment_completion_rate',
        'module_progress_rate',
        'engagement_score',
        'support_priority',
        'explainable_factors',
        'ai_recommendation',
        'computed_at',
    ];

    protected $casts = [
        'attendance_rate' => 'float',
        'avg_score' => 'float',
        'assignment_completion_rate' => 'float',
        'module_progress_rate' => 'float',
        'engagement_score' => 'float',
        'explainable_factors' => 'array',
        'computed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
