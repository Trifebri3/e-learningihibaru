<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'program_id',
        'course_class_id',
        'module_id',
        'event_type',
        'session_id',
        'duration_seconds',
        'metadata',
        'created_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];
}
