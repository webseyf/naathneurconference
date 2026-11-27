<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'application_id',
        'membership_no',
        'category_id',
        'full_name',
        'email',
        'telephone',
        'country',
        'status',
        'joined_date',
    ];

    protected $casts = [
        'joined_date' => 'date',
    ];

    public function application()
    {
        return $this->belongsTo(MembershipApplication::class, 'application_id');
    }

    public function category()
    {
        return $this->belongsTo(MembershipCategory::class, 'category_id');
    }

    public static function generateMemberNo(): string
    {
        $count = self::count() + 1;
        return sprintf('NGA-MBR-%04d', $count);
    }
}
