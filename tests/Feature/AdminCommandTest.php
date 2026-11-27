<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_artisan_make_admin_command_creates_super_admin(): void
    {
        $this->artisan('assembly:make-admin', [
            'email' => 'officer@naathnuerassembly.com',
            '--name' => 'Secretariat Officer',
            '--password' => 'SecurePass2026!#',
            '--role' => 'super_admin',
        ])->assertSuccessful();

        $this->assertDatabaseHas('users', [
            'email' => 'officer@naathnuerassembly.com',
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $user = User::where('email', 'officer@naathnuerassembly.com')->first();
        $this->assertTrue(Hash::check('SecurePass2026!#', $user->password));
    }
}
