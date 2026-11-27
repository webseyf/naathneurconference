<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'focus_area',
        'summary',
        'description',
        'strategic_objectives',
        'status',
        'display_order',
    ];

    protected $casts = [
        'display_order' => 'integer',
    ];
}
