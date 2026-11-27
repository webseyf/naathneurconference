<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'telephone',
        'inquiry_category',
        'subject',
        'message',
        'status',
        'admin_response',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public const CATEGORIES = [
        'General Inquiry' => 'General Inquiry',
        'Conference Registration' => 'General Conference & Delegations',
        'Membership Affairs' => 'Membership & Affiliations',
        'Secretariat & Governance' => 'General Secretariat & Executive Affairs',
        'Media & Communications' => 'Media & Institutional Press',
        'Partnerships & Cooperation' => 'International Partnerships & Cooperation',
    ];
}
