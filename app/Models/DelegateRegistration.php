<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DelegateRegistration extends Model
{
    protected $fillable = [
        'conference_id',
        'reference_no',
        'full_name',
        'email',
        'telephone',
        'country',
        'organization',
        'delegate_category',
        'message',
        'privacy_consent',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'privacy_consent' => 'boolean',
    ];

    public function conference()
    {
        return $this->belongsTo(Conference::class);
    }

    public static function generateReferenceNo(): string
    {
        $year = date('Y');
        $random = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        return "CONF-{$year}-{$random}";
    }
}
