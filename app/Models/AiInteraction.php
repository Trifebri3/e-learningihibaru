<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiInteraction extends Model
{
    protected $fillable = [
        'user_id',
        'program_id',
        'role_context',
        'question',
        'answer',
        'referenced_materials',
        'engine_mode',
        'latency_ms',
    ];

    protected $casts = [
        'referenced_materials' => 'array',
    ];
}
