<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Speaker extends Model
{
    protected $fillable = ['name', 'bio', 'photo_path', 'social_media'];

    protected function casts(): array
    {
        return [
            'social_media' => 'array',
        ];
    }

    public function classSpeakers()
    {
        return $this->hasMany(ClassSpeaker::class);
    }
}
