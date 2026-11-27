<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conference extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'edition',
        'theme',
        'start_date',
        'end_date',
        'location',
        'venue',
        'description',
        'status',
        'registration_open',
        'is_featured',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'registration_open' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function agendas()
    {
        return $this->hasMany(ConferenceAgenda::class)->orderBy('day_number')->orderBy('display_order');
    }

    public function speakers()
    {
        return $this->hasMany(ConferenceSpeaker::class)->orderBy('display_order');
    }

    public function registrations()
    {
        return $this->hasMany(DelegateRegistration::class);
    }

    public function isUpcoming(): bool
    {
        return $this->status === 'upcoming' && $this->start_date >= now()->toDateString();
    }

    public function getDisplayVenueAttribute(): string
    {
        // 1. If conference has a specific confirmed venue that is not TBA
        if (!empty($this->venue) && trim($this->venue) !== '' && !in_array(strtolower(trim($this->venue)), ['to be announced', 'tba', 'venue announcement pending', 'pending', 'tbd'])) {
            return $this->venue;
        }

        // 2. Check website settings if administrator updated it globally
        $globalVenue = WebsiteSetting::get('conference_venue');
        if (!empty($globalVenue) && trim($globalVenue) !== '' && !in_array(strtolower(trim($globalVenue)), ['to be announced', 'tba', 'venue announcement pending', 'pending', 'tbd'])) {
            return $globalVenue;
        }

        return 'Venue Announcement Pending';
    }

    public function getDisplayLocationAttribute(): string
    {
        $venue = $this->display_venue;
        $city = $this->location ?: WebsiteSetting::get('conference_city', 'Addis Ababa, Ethiopia');

        if ($venue !== 'Venue Announcement Pending') {
            return "{$venue}, {$city}";
        }

        return "{$city} (Venue Announcement Pending)";
    }
}
