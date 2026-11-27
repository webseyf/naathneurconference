<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'eligibility_criteria',
        'benefits',
        'fee_display',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function applications()
    {
        return $this->hasMany(MembershipApplication::class, 'category_id');
    }

    public function members()
    {
        return $this->hasMany(Member::class, 'category_id');
    }
}
