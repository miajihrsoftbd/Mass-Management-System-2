<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'username', 'role', 'permissions', 'password', 'member_id', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function isSuperAdmin(): bool { return $this->role === 'super_admin'; }
    public function isManager(): bool { return $this->role === 'manager'; }
    public function isMember(): bool { return $this->role === 'member'; }

    public static function availablePermissions(): array
    {
        return [
            'dashboard' => 'Dashboard',
            'monthly_reports' => 'Monthly Report',
            'daily_meals' => 'Daily Meal Management',
            'bazars' => 'Bazar Management',
            'financial' => 'Financial Management',
            'members' => 'Member Management',
            'messages' => 'Messages',
            'notices' => 'Notice & Events',
            'user_management' => 'User Management',
            'activity_logs' => 'Activity Logs',
            'settings' => 'Settings',
        ];
    }

    public static function defaultPermissionsForRole(string $role): array
    {
        return match ($role) {
            'super_admin' => array_keys(static::availablePermissions()),
            'manager' => ['dashboard', 'monthly_reports', 'daily_meals', 'bazars', 'financial', 'members', 'messages', 'notices'],
            default => ['dashboard', 'messages', 'notices'],
        };
    }

    public function hasPermission(string $permission): bool
    {
        $assigned = is_array($this->permissions)
            ? $this->permissions
            : static::defaultPermissionsForRole($this->role ?? 'member');

        return in_array($permission, $assigned, true);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'permissions' => 'array',
        ];
    }
}
