<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class QuizAttempt extends Model
{
    protected $fillable = [
        'quiz_id', 'user_id', 'attempt_number',
        'answers_data', 'started_at', 'finished_at',
        'total_score', 'status'
    ];

    protected function casts(): array
    {
        return [
            'answers_data' => 'array',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    // Cek apakah timer peserta sudah habis
    public function getIsTimeUpAttribute()
    {
        if ($this->finished_at) return false; // Sudah selesai

        $deadline = $this->started_at->copy()->addMinutes($this->quiz->duration_minutes);
        return now()->greaterThan($deadline);
    }
}
