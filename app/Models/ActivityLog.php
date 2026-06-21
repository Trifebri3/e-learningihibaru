<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'program_id', 'activity', 'details'];

    /**
     * Helper to easily record a user activity
     */
    public static function log($userId, $programId, $activity, $details = null)
    {
        if (!$userId) return null;
        
        return self::create([
            'user_id' => $userId,
            'program_id' => $programId,
            'activity' => $activity,
            'details' => $details
        ]);
    }
}
