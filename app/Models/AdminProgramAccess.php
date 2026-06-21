<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminProgramAccess extends Model
{
    protected $table = 'admin_program_access';

    protected $fillable = ['user_id', 'program_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
