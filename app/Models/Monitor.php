<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\HasMonitorPermissions;

class Monitor extends Authenticatable
{
    use HasFactory, Notifiable, HasMonitorPermissions;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'monitors';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the roles for the monitor.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'monitor_roles');
    }

    /**
     * Check if monitor has a specific role.
     *
     * @param string $roleName
     * @return bool
     */
    public function hasRole(string $roleName): bool
    {
        return $this->roles()->where('name', $roleName)->exists();
    }

    /**
     * Check if monitor has any of the given roles.
     *
     * @param array $roleNames
     * @return bool
     */
    public function hasAnyRole(array $roleNames): bool
    {
        return $this->roles()->whereIn('name', $roleNames)->exists();
    }

    /**
     * Assign a role to the monitor.
     *
     * @param string|Role $role
     * @return void
     */
    public function assignRole($role): void
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->firstOrFail();
        }

        $this->roles()->syncWithoutDetaching([$role->id]);
    }

    /**
     * Remove a role from the monitor.
     *
     * @param string|Role $role
     * @return void
     */
    public function removeRole($role): void
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->first();
        }

        if ($role) {
            $this->roles()->detach($role->id);
        }
    }

    /**
     * Check if the monitor is active.
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * Update last login timestamp.
     *
     * @return void
     */
    public function updateLastLogin(): void
    {
        $this->update(['last_login_at' => now()]);
    }

    // Additional permissions for monitor operations

    /**
     * Check if monitor can manage guest messages.
     */
    public function canManageGuests(): bool
    {
        return $this->hasRole('monitor') || $this->hasRole('supervisor');
    }

    /**
     * Check if monitor can delete guest messages.
     */
    public function canDeleteGuests(): bool
    {
        return $this->hasRole('monitor') || $this->hasRole('supervisor');
    }

    /**
     * Check if monitor can publish/unpublish guest messages.
     */
    public function canPublishGuests(): bool
    {
        return $this->hasRole('monitor') || $this->hasRole('supervisor');
    }

    /**
     * Check if monitor can mark messages as read/unread.
     */
    public function canMarkMessages(): bool
    {
        return $this->hasRole('monitor') || $this->hasRole('supervisor');
    }

    /**
     * Check if monitor can perform bulk operations.
     */
    public function canBulkOperations(): bool
    {
        return $this->hasRole('monitor') || $this->hasRole('supervisor');
    }
}
