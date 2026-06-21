<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassMaterial extends Model
{
    protected $fillable = [
        'course_class_id', 'title', 'brief_summary', 'content_blocks', 'order_number', 'is_mandatory'
    ];

    protected function casts(): array
    {
        return [
            'content_blocks' => 'array', // Otomatis parsing JSON ke Array
            'is_mandatory' => 'boolean',
        ];
    }

    public function courseClass()
    {
        return $this->belongsTo(CourseClass::class);
    }
}
