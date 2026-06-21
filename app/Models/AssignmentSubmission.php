<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AssignmentSubmission extends Model
{
    protected $fillable = [
        'assignment_id', 'user_id', 'submitted_data',
        'submitted_at', 'status', 'score', 'feedback'
    ];

    protected function casts(): array
    {
        return [
            'submitted_data' => 'array',
            'submitted_at' => 'datetime',
        ];
    }

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor: Otomatis mendeteksi apakah pengumpulan ini telat atau tidak
    public function getIsLateAttribute()
    {
        // Bandingkan waktu kumpul dengan waktu tenggat di tabel assignment
        if ($this->assignment) {
            return $this->submitted_at->greaterThan($this->assignment->due_date);
        }
        return false;
    }
}
