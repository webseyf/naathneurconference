<?php

namespace Tests\Feature;

use App\Models\Conference;
use App\Models\DelegateRegistration;
use Tests\TestCase;

class ConferenceRegistrationTest extends TestCase
{
    public function test_delegate_registration_submission_succeeds_and_creates_reference(): void
    {
        $conference = Conference::where('status', 'upcoming')->first();

        $response = $this->post('/conference/register', [
            'conference_id' => $conference->id,
            'full_name' => 'Gatluak Biel Deng',
            'email' => 'gatluak.biel@example.com',
            'telephone' => '+251 911 234 567',
            'country' => 'Ethiopia',
            'organization' => 'Community Youth Initiative',
            'delegate_category' => 'Youth Leader / Student',
            'message' => 'Attending for community youth leadership development.',
            'privacy_consent' => '1',
            '_form_time' => time() - 10, // Form open for 10s
        ]);

        $response->assertStatus(302);
        
        $this->assertDatabaseHas('delegate_registrations', [
            'email' => 'gatluak.biel@example.com',
            'full_name' => 'Gatluak Biel Deng',
            'status' => 'pending',
        ]);

        $registration = DelegateRegistration::where('email', 'gatluak.biel@example.com')->first();
        $this->assertNotNull($registration->reference_no);
        $this->assertStringStartsWith('CONF-', $registration->reference_no);
    }

    public function test_delegate_registration_fails_when_privacy_consent_is_missing(): void
    {
        $conference = Conference::where('status', 'upcoming')->first();

        $response = $this->from('/conference/register')->post('/conference/register', [
            'conference_id' => $conference->id,
            'full_name' => 'Test Delegate',
            'email' => 'test@example.com',
            'telephone' => '+251 900 000 000',
            'country' => 'South Sudan',
            'delegate_category' => 'General Delegate',
            // Missing privacy_consent
            '_form_time' => time() - 10,
        ]);

        $response->assertSessionHasErrors('privacy_consent');
    }

    public function test_honeypot_blocks_bot_submissions(): void
    {
        $conference = Conference::where('status', 'upcoming')->first();

        $response = $this->from('/conference/register')->post('/conference/register', [
            'conference_id' => $conference->id,
            'full_name' => 'Bot Spammer',
            'email' => 'bot@spammer.com',
            'telephone' => '123456',
            'country' => 'Unknown',
            'delegate_category' => 'General Delegate',
            'privacy_consent' => '1',
            'assembly_hp_field' => 'I am a spam bot', // Honeypot filled
            '_form_time' => time() - 10,
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('delegate_registrations', [
            'email' => 'bot@spammer.com',
        ]);
    }
}

