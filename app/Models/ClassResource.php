<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassResource extends Model
{
    protected $fillable = ['course_class_id', 'title', 'description', 'items'];

    protected function casts(): array
    {
        return [
            'items' => 'array', // Magic konversi JSON otomatis
        ];
    }

    public function courseClass()
    {
        return $this->belongsTo(CourseClass::class);
    }
}
