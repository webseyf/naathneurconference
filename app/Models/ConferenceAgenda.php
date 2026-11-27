<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConferenceAgenda extends Model
{
    protected $fillable = [
        'conference_id',
        'day_number',
        'session_date',
        'start_time',
        'end_time',
        'title',
        'description',
        'speaker_name',
        'venue_room',
        'display_order',
    ];

    protected $casts = [
        'session_date' => 'date',
        'day_number' => 'integer',
        'display_order' => 'integer',
    ];

    public function conference()
    {
        return $this->belongsTo(Conference::class);
    }
}
