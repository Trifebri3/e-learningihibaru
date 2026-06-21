<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProgramStatus extends Model
{
    protected $table = 'user_program_statuses';

    protected $fillable = [
        'user_id', 'program_id', 'status', 'deactivated_at', 'reason'
    ];

    protected function casts(): array
    {
        return [
            'deactivated_at' => 'datetime',
        ];
    }
}
