<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class Evaluation extends Model
{
    protected $fillable = ['title', 'description', 'target_type', 'target_id', 'is_mandatory'];

    protected $casts = [
        'is_mandatory' => 'boolean',
    ];

    public function questions()
    {
        return $this->hasMany(EvaluationQuestion::class)->orderBy('order_num', 'asc');
    }

    public function responses()
    {
        return $this->hasMany(EvaluationResponse::class);
    }

    /**
     * Get the name of the target (class title or program name)
     */
    public function getTargetName()
    {
        if ($this->target_type === 'class') {
            $class = CourseClass::find($this->target_id);
            return $class ? 'Kelas: ' . $class->title : 'Kelas #' . $this->target_id;
        }

        // Try getting program from student session first
        if (session()->has('my_programs')) {
            $program = collect(session('my_programs'))->firstWhere('program_id', (int)$this->target_id);
            if ($program) {
                return 'Program: ' . ($program['program_name'] ?? $program['name'] ?? 'Program #' . $this->target_id);
            }
        }

        // Fallback to fetch program name dynamically or return ID
        return 'Program ID #' . $this->target_id;
    }
}
