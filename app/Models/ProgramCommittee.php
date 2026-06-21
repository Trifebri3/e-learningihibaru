<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramCommittee extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id',
        'name',
        'role',
        'bio',
        'photo_path',
        'social_media',
    ];

    protected $casts = [
        'social_media' => 'array',
    ];
}
