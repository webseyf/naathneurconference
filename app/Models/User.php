<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'department',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public const ROLES = [
        'super_admin' => 'Super Administrator',
        'presidents_office' => "President's Office",
        'general_secretary' => 'General Secretary',
        'membership_department' => 'Membership Department',
        'conference_department' => 'Conference Department',
        'media_department' => 'Media & Information Department',
        'finance_department' => 'Finance Department',
    ];

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isPresidentsOffice(): bool
    {
        return $this->role === 'presidents_office' || $this->isSuperAdmin();
    }

    public function isGeneralSecretary(): bool
    {
        return $this->role === 'general_secretary' || $this->isSuperAdmin();
    }

    public function isMembershipDept(): bool
    {
        return $this->role === 'membership_department' || $this->isSuperAdmin() || $this->role === 'general_secretary';
    }

    public function isConferenceDept(): bool
    {
        return $this->role === 'conference_department' || $this->isSuperAdmin() || $this->role === 'general_secretary';
    }

    public function isMediaDept(): bool
    {
        return $this->role === 'media_department' || $this->isSuperAdmin() || $this->role === 'general_secretary';
    }

    public function isFinanceDept(): bool
    {
        return $this->role === 'finance_department' || $this->isSuperAdmin();
    }

    /**
     * Strict check: Finance Department cannot access private membership personal details
     */
    public function canAccessMembership(): bool
    {
        if ($this->role === 'finance_department') {
            return false;
        }
        return in_array($this->role, ['super_admin', 'general_secretary', 'membership_department']);
    }

    public function canApproveContent(): bool
    {
        return in_array($this->role, ['super_admin', 'presidents_office', 'general_secretary']);
    }

    public function canManageUsers(): bool
    {
        return $this->isSuperAdmin();
    }

    public function canManageSettings(): bool
    {
        return $this->isSuperAdmin();
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }
}
