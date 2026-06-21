<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Quiz extends Model
{
    protected $fillable = [
        'course_class_id', 'title', 'description',
        'start_time', 'end_time', 'duration_minutes',
        'passing_grade', 'max_attempts', 'questions_schema'
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'questions_schema' => 'array', // Magic JSON
        ];
    }

    public function courseClass()
    {
        return $this->belongsTo(CourseClass::class);
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    // Cek apakah kuis sedang dalam masa aktif (bisa dikerjakan)
    public function getIsActiveAttribute()
    {
        $now = now();
        return $now->between($this->start_time, $this->end_time);
    }
}
