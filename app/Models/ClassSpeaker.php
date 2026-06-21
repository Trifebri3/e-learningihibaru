<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassSpeaker extends Model
{
    protected $fillable = [
        'course_class_id', 'speaker_id', 'name', 'bio', 'photo_path', 'social_media'
    ];

    protected function casts(): array
    {
        return [
            'social_media' => 'array', // Otomatis ubah JSON <-> Array
        ];
    }

    public function courseClass()
    {
        return $this->belongsTo(CourseClass::class);
    }

    public function speaker()
    {
        return $this->belongsTo(Speaker::class);
    }

    public function getNameAttribute($value)
    {
        return $this->speaker ? $this->speaker->name : $value;
    }

    public function getBioAttribute($value)
    {
        return $this->speaker ? $this->speaker->bio : $value;
    }

    public function getPhotoPathAttribute($value)
    {
        return $this->speaker ? $this->speaker->photo_path : $value;
    }

    public function getSocialMediaAttribute($value)
    {
        $social = $this->speaker ? $this->speaker->social_media : $value;
        if (is_string($social)) {
            return json_decode($social, true);
        }
        return $social;
    }
}

