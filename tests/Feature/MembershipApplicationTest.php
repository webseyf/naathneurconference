<?php

namespace Tests\Feature;

use App\Models\MembershipApplication;
use App\Models\MembershipCategory;
use Tests\TestCase;

class MembershipApplicationTest extends TestCase
{
    public function test_membership_application_succeeds_and_generates_reference(): void
    {
        $category = MembershipCategory::first();

        $response = $this->post('/membership/apply', [
            'category_id' => $category->id,
            'full_name' => 'Nyakuoth Chuol Rial',
            'email' => 'nyakuoth.c@example.com',
            'telephone' => '+251 922 345 678',
            'country' => 'Ethiopia',
            'city' => 'Gambella',
            'occupation' => 'Community Educator',
            'statement_of_intent' => 'I am deeply committed to the cultural heritage preservation and educational advancement of the Naath community.',
            'privacy_consent' => '1',
            '_form_time' => time() - 10,
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('membership_applications', [
            'email' => 'nyakuoth.c@example.com',
            'full_name' => 'Nyakuoth Chuol Rial',
            'status' => 'pending',
        ]);

        $app = MembershipApplication::where('email', 'nyakuoth.c@example.com')->first();
        $this->assertNotNull($app->reference_no);
        $this->assertStringStartsWith('MEM-', $app->reference_no);
    }
}

