<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Assignment extends Model
{
    protected $fillable = [
        'course_class_id', 'title', 'description',
        'attachment_path', 'due_date', 'submission_schema'
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'datetime',
            'submission_schema' => 'array', // Magic JSON to Array
        ];
    }

    public function courseClass()
    {
        return $this->belongsTo(CourseClass::class);
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    // Accessor untuk mengecek apakah tugas sudah lewat tenggat
    public function getIsOverdueAttribute()
    {
        return now()->greaterThan($this->due_date);
    }
}
