<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Intervention extends Model
{
    protected $fillable = [
        'participant_user_id',
        'program_id',
        'facilitator_user_id',
        'trigger_source',
        'finding_summary',
        'action_type',
        'action_notes',
        'status',
        'outcome_notes',
        'outcome_improved',
        'resolved_at',
    ];

    protected $casts = [
        'outcome_improved' => 'boolean',
        'resolved_at' => 'datetime',
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'participant_user_id');
    }

    public function facilitator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'facilitator_user_id');
    }
}
