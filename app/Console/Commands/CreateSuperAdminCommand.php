<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateSuperAdminCommand extends Command
{
    protected $signature = 'assembly:make-admin 
                            {email? : The email address of the administrator} 
                            {--name= : The full name} 
                            {--password= : The password (omit for secure prompt)} 
                            {--role=super_admin : The administrative role}';

    protected $description = 'Securely create or promote an administrator for the Naath Nuer Leadership Global Assembly';

    public function handle(): int
    {
        $this->info('===========================================================');
        $this->info('Naath Nuer Leadership Global Assembly — Admin Provisioning');
        $this->info('===========================================================');

        $email = $this->argument('email') ?: $this->ask('Enter administrator email address:');

        $emailValidator = Validator::make(['email' => $email], [
            'email' => 'required|email',
        ]);

        if ($emailValidator->fails()) {
            $this->error('Invalid email address provided.');
            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        $name = $this->option('name');
        if (!$name) {
            $name = $user ? $user->name : $this->ask('Enter administrator full name:', 'Assembly Administrator');
        }

        $role = $this->option('role');
        $validRoles = array_keys(User::ROLES);
        if (!in_array($role, $validRoles)) {
            $this->error('Invalid role. Valid roles: ' . implode(', ', $validRoles));
            return self::FAILURE;
        }

        $password = $this->option('password');
        if (!$password) {
            $password = $this->secret('Enter a strong password (min 8 characters):');
            $confirmPassword = $this->secret('Confirm password:');

            if ($password !== $confirmPassword) {
                $this->error('Passwords do not match.');
                return self::FAILURE;
            }
        }

        if (strlen($password) < 8) {
            $this->error('Password must be at least 8 characters long.');
            return self::FAILURE;
        }

        if ($user) {
            $user->update([
                'name' => $name,
                'password' => Hash::make($password),
                'role' => $role,
                'is_active' => true,
            ]);
            $this->info("✓ Successfully updated existing user [{$email}] with role [{$role}].");
        } else {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => $role,
                'is_active' => true,
                'department' => 'Executive Administration',
            ]);
            $this->info("✓ Successfully created new administrator [{$email}] with role [{$role}].");
        }

        $this->line('');
        $this->info('You may now log in at /admin/login using these credentials.');
        return self::SUCCESS;
    }
}
