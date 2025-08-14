<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'category',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean'
    ];

    /**
     * The roles that belong to the permission.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    /**
     * Scope to get only active permissions
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope to get permissions by category
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Get permission badge color based on category
     */
    public function getBadgeColorAttribute(): string
    {
        return match($this->category) {
            'system' => 'bg-red-100 text-red-800',
            'user_management' => 'bg-purple-100 text-purple-800',
            'patient_management' => 'bg-blue-100 text-blue-800',
            'bed_management' => 'bg-green-100 text-green-800',
            'reports' => 'bg-yellow-100 text-yellow-800',
            'alerts' => 'bg-orange-100 text-orange-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * Get permission icon based on category
     */
    public function getIconAttribute(): string
    {
        return match($this->category) {
            'system' => '⚙️',
            'user_management' => '👥',
            'patient_management' => '🏥',
            'bed_management' => '🛏️',
            'reports' => '📊',
            'alerts' => '🚨',
            default => '🔒'
        };
    }

    /**
     * Get grouped permissions by category
     */
    public static function getGrouped()
    {
        return static::active()->get()->groupBy('category');
    }
}