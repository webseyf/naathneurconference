<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnershipInquiry extends Model
{
    protected $fillable = [
        'organization_name',
        'contact_person',
        'email',
        'telephone',
        'country',
        'partnership_type',
        'proposal_summary',
        'status',
        'admin_notes',
    ];

    public const TYPES = [
        'Institutional Cooperation' => 'Institutional & NGO Cooperation',
        'Conference Sponsorship' => 'Conference Sponsorship & Host Support',
        'Community Programme Partner' => 'Community & Cultural Programme Partnership',
        'Academic & Research Collaboration' => 'Academic & Research Collaboration',
        'Humanitarian Support' => 'Humanitarian & Development Cooperation',
    ];
}
