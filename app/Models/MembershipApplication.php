<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipApplication extends Model
{
    protected $fillable = [
        'reference_no',
        'category_id',
        'full_name',
        'email',
        'telephone',
        'country',
        'city',
        'occupation',
        'statement_of_intent',
        'privacy_consent',
        'status',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'privacy_consent' => 'boolean',
        'reviewed_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(MembershipCategory::class, 'category_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function memberRecord()
    {
        return $this->hasOne(Member::class, 'application_id');
    }

    public static function generateReferenceNo(): string
    {
        $year = date('Y');
        $random = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        return "MEM-{$year}-{$random}";
    }
}
