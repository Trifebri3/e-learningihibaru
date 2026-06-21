<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'user_email',
        'user_nip',
        'type',
        'offender_name',
        'program_id',
        'program_name',
        'subject',
        'content',
        'evidence_link',
        'status',
        'admin_response',
        'responded_by',
        'responded_at',
    
    ];

    protected function casts(): array
    {
        return [
            'responded_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke admin yang merespon (User lokal)
     */
    public function responder()
    {
        return $this->belongsTo(User::class, 'responded_by');
    }
}
