<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadershipProfile extends Model
{
    protected $fillable = [
        'name',
        'position',
        'office_category',
        'biography',
        'responsibilities',
        'public_email',
        'public_phone',
        'photo_path',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];
}
