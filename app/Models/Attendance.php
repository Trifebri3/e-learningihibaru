<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Attendance extends Model
{
    protected $fillable = [
        'course_class_id', 'title', 'type', 'token_code',
        'form_schema', 'open_time', 'duration_minutes'
    ];

    protected function casts(): array
    {
        return [
            'open_time' => 'datetime',
            'form_schema' => 'array', // Konversi JSON otomatis
        ];
    }

    public function courseClass()
    {
        return $this->belongsTo(CourseClass::class);
    }

    public function records()
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    // MAGIC: Ngecek otomatis apakah saat ini absen masih dibuka atau sudah ditutup
    public function getIsOpenAttribute()
    {
        $now = now();
        $closeTime = $this->open_time->copy()->addMinutes($this->duration_minutes);

        // Return TRUE jika waktu sekarang berada di antara jam buka dan jam tutup
        return $now->between($this->open_time, $closeTime);
    }

    // Hitung waktu tutup persisnya jam berapa
    public function getCloseTimeAttribute()
    {
        return $this->open_time->copy()->addMinutes($this->duration_minutes);
    }
}
