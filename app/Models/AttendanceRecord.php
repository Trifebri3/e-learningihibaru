<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceRecord extends Model
{
    protected $fillable = [
        'attendance_id', 'user_id', 'form_responses', 'submitted_at'
    ];

    protected function casts(): array
    {
        return [
            'form_responses' => 'array',
            'submitted_at' => 'datetime',
        ];
    }

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
