<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Conference;
use App\Models\DelegateRegistration;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\MembershipCategory;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSecurityAndWorkflowTest extends TestCase
{
    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $user = User::where('email', 'admin@naathnuerassembly.com')->first();

        $response = $this->post('/admin/login', [
            'email' => 'admin@naathnuerassembly.com',
            'password' => 'AdminNaath2026!',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
    }

    public function test_finance_department_is_strictly_restricted_from_accessing_membership_records(): void
    {
        $financeUser = User::create([
            'name' => 'Finance Officer',
            'email' => 'finance.officer@naathnuerassembly.com',
            'password' => Hash::make('SecretPass123!'),
            'role' => 'finance_department',
            'is_active' => true,
        ]);

        $response = $this->actingAs($financeUser)->get('/admin/membership');

        // Strictly forbidden!
        $response->assertStatus(403);
    }

    public function test_membership_department_can_access_membership_and_approve_applicant(): void
    {
        $membershipUser = User::create([
            'name' => 'Membership Officer',
            'email' => 'membership.officer@naathnuerassembly.com',
            'password' => Hash::make('SecretPass123!'),
            'role' => 'membership_department',
            'is_active' => true,
        ]);

        $category = MembershipCategory::first();
        $application = MembershipApplication::create([
            'reference_no' => 'MEM-TEST-0001',
            'category_id' => $category->id,
            'full_name' => 'Koang Malual',
            'email' => 'koang.m@example.com',
            'telephone' => '+251 900 111 222',
            'country' => 'Ethiopia',
            'statement_of_intent' => 'Committed to youth empowerment.',
            'status' => 'pending',
            'privacy_consent' => true,
        ]);

        $response = $this->actingAs($membershipUser)->get('/admin/membership');
        $response->assertStatus(200);

        // Approve application
        $approvalResponse = $this->actingAs($membershipUser)->patch("/admin/membership/{$application->id}/status", [
            'status' => 'approved',
            'admin_notes' => 'Verified by Membership Department.',
        ]);

        $approvalResponse->assertStatus(302);
        
        $this->assertDatabaseHas('membership_applications', [
            'id' => $application->id,
            'status' => 'approved',
        ]);

        // Formally generates member ID
        $this->assertDatabaseHas('members', [
            'application_id' => $application->id,
            'full_name' => 'Koang Malual',
            'status' => 'active',
        ]);

        $member = Member::where('application_id', $application->id)->first();
        $this->assertNotNull($member);
        $this->assertStringStartsWith('NGA-MBR-', $member->membership_no);
    }

    public function test_super_admin_can_access_settings_and_update(): void
    {
        $superAdmin = User::where('role', 'super_admin')->first();

        $response = $this->actingAs($superAdmin)->get('/admin/settings');
        $response->assertStatus(200);

        $updateResponse = $this->actingAs($superAdmin)->post('/admin/settings', [
            'tagline' => 'United in Leadership. Connected Through Heritage. Working for a Stronger Future.',
            'indexing_enabled' => '0',
        ]);

        $updateResponse->assertStatus(302);
    }

    public function test_super_admin_can_purge_system_cache(): void
    {
        $superAdmin = User::where('role', 'super_admin')->first();

        $response = $this->actingAs($superAdmin)->post('/admin/settings/clear-cache');
        $response->assertStatus(302);
        $response->assertSessionHas('success');
    }
}

