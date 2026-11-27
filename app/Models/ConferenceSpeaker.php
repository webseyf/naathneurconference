<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConferenceSpeaker extends Model
{
    protected $fillable = [
        'conference_id',
        'name',
        'title',
        'organization',
        'bio',
        'photo_path',
        'display_order',
    ];

    protected $casts = [
        'display_order' => 'integer',
    ];

    public function conference()
    {
        return $this->belongsTo(Conference::class);
    }
}
