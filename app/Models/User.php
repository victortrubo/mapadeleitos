<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'cpf',
        'coren',
        'crm',
        'phone',
        'department',
        'unit_id',
        'active',
        'preferences',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
            'password' => 'hashed',
            'last_login' => 'datetime',
            'active' => 'boolean',
            'preferences' => 'array',
        ];
    }

    /**
     * The roles that belong to the user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole(string $role): bool
    {
        return $this->roles()->where('name', $role)->exists();
    }

    /**
     * Check if user has any of the given roles
     */
    public function hasAnyRole(array $roles): bool
    {
        return $this->roles()->whereIn('name', $roles)->exists();
    }

    /**
     * Check if user has all of the given roles
     */
    public function hasAllRoles(array $roles): bool
    {
        return $this->roles()->whereIn('name', $roles)->count() == count($roles);
    }

    /**
     * Check if user has a specific permission
     */
    public function hasPermission(string $permission): bool
    {
        return $this->roles()->whereHas('permissions', function ($query) use ($permission) {
            $query->where('name', $permission);
        })->exists();
    }

    /**
     * Check if user has any of the given permissions
     */
    public function hasAnyPermission(array $permissions): bool
    {
        return $this->roles()->whereHas('permissions', function ($query) use ($permissions) {
            $query->whereIn('name', $permissions);
        })->exists();
    }

    /**
     * Get all permissions for the user through roles
     */
    public function getAllPermissions()
    {
        $roleIds = $this->roles()->pluck('roles.id')->toArray();
        return \App\Models\Permission::whereHas('roles', function ($query) use ($roleIds) {
            $query->whereIn('roles.id', $roleIds);
        })->get();
    }

    /**
     * Assign a role to the user
     */
    public function assignRole(string|Role $role): self
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->firstOrFail();
        }

        if (!$this->hasRole($role->name)) {
            $this->roles()->attach($role);
        }

        return $this;
    }

    /**
     * Remove a role from the user
     */
    public function removeRole(string|Role $role): self
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->firstOrFail();
        }

        $this->roles()->detach($role);

        return $this;
    }

    /**
     * Sync user roles
     */
    public function syncRoles(array $roles): self
    {
        $roleIds = collect($roles)->map(function ($role) {
            return is_string($role) ? Role::where('name', $role)->firstOrFail()->id : $role->id;
        });

        $this->roles()->sync($roleIds);

        return $this;
    }

    /**
     * Update last login timestamp
     */
    public function updateLastLogin(): self
    {
        $this->last_login = now();
        $this->save();

        return $this;
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->active;
    }

    /**
     * Get user's display name with professional credentials
     */
    public function getDisplayNameAttribute(): string
    {
        $name = $this->name;
        
        if ($this->crm) {
            $name .= " (CRM: {$this->crm})";
        } elseif ($this->coren) {
            $name .= " (COREN: {$this->coren})";
        }

        return $name;
    }

    /**
     * Scope to get only active users
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope to get users by role
     */
    public function scopeWithRole($query, string $role)
    {
        return $query->whereHas('roles', function ($q) use ($role) {
            $q->where('name', $role);
        });
    }

    /**
     * Scope to get users by department
     */
    public function scopeByDepartment($query, string $department)
    {
        return $query->where('department', $department);
    }

    /**
     * Get the unit that owns the user
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Scope to get users by unit
     */
    public function scopeInUnit($query, int $unitId)
    {
        return $query->where('unit_id', $unitId);
    }

    /**
     * Check if user can access a specific unit
     */
    public function canAccessUnit(Unit $unit): bool
    {
        // Super admin can access all units
        if ($this->hasRole('super_admin')) {
            return true;
        }

        // Admin can access all units
        if ($this->hasRole('admin')) {
            return true;
        }

        // Regular users can only access their assigned unit
        return $this->unit_id === $unit->id;
    }

    /**
     * Get accessible units for this user
     */
    public function getAccessibleUnits()
    {
        if ($this->hasRole(['super_admin', 'admin'])) {
            return Unit::active()->get();
        }

        return Unit::where('id', $this->unit_id)->active()->get();
    }

    /**
     * Get the current unit or first accessible unit
     */
    public function getCurrentUnit(): ?Unit
    {
        if ($this->unit_id) {
            return $this->unit;
        }

        return $this->getAccessibleUnits()->first();
    }
}
