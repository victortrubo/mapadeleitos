<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'active',
        'restrictions'
    ];

    protected $casts = [
        'active' => 'boolean',
        'restrictions' => 'array'
    ];

    /**
     * The users that belong to the role.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /**
     * The permissions that belong to the role.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class)->withTimestamps();
    }

    /**
     * Check if role has a specific permission
     */
    public function hasPermission(string $permission): bool
    {
        return $this->permissions()->where('name', $permission)->exists();
    }

    /**
     * Check if role has any of the given permissions
     */
    public function hasAnyPermission(array $permissions): bool
    {
        return $this->permissions()->whereIn('name', $permissions)->exists();
    }

    /**
     * Give permission to role
     */
    public function givePermissionTo(string|Permission $permission): self
    {
        if (is_string($permission)) {
            $permission = Permission::where('name', $permission)->firstOrFail();
        }

        if (!$this->hasPermission($permission->name)) {
            $this->permissions()->attach($permission);
        }

        return $this;
    }

    /**
     * Revoke permission from role
     */
    public function revokePermissionTo(string|Permission $permission): self
    {
        if (is_string($permission)) {
            $permission = Permission::where('name', $permission)->firstOrFail();
        }

        $this->permissions()->detach($permission);

        return $this;
    }

    /**
     * Sync role permissions
     */
    public function syncPermissions(array $permissions): self
    {
        $permissionIds = collect($permissions)->map(function ($permission) {
            return is_string($permission) ? Permission::where('name', $permission)->firstOrFail()->id : $permission->id;
        });

        $this->permissions()->sync($permissionIds);

        return $this;
    }

    /**
     * Scope to get only active roles
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Get role badge color based on name
     */
    public function getBadgeColorAttribute(): string
    {
        return match($this->name) {
            'super_admin' => 'bg-red-100 text-red-800',
            'admin' => 'bg-purple-100 text-purple-800',
            'doctor' => 'bg-blue-100 text-blue-800',
            'nurse' => 'bg-green-100 text-green-800',
            'receptionist' => 'bg-yellow-100 text-yellow-800',
            'viewer' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * Get role icon based on name
     */
    public function getIconAttribute(): string
    {
        return match($this->name) {
            'super_admin' => '👑',
            'admin' => '🔧',
            'doctor' => '👨‍⚕️',
            'nurse' => '👩‍⚕️',
            'receptionist' => '📋',
            'viewer' => '👁️',
            default => '👤'
        };
    }
}