<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramResource extends Model
{
    protected $fillable = ['program_id', 'title', 'description', 'items'];

    protected function casts(): array
    {
        return [
            'items' => 'array',
        ];
    }
}
