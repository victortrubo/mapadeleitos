<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitType extends Model
{
    protected $fillable = [
        'code',
        'name',
        'display_name',
        'description',
        'icon',
        'color',
        'configuration',
        'active'
    ];

    protected $casts = [
        'configuration' => 'array',
        'active' => 'boolean'
    ];

    /**
     * Get all units of this type
     */
    public function units(): HasMany
    {
        return $this->hasMany(Unit::class, 'unit_type', 'code');
    }

    /**
     * Scope to get only active unit types
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Get badge color classes
     */
    public function getBadgeColorAttribute(): string
    {
        $colorMap = [
            'hospital' => 'bg-blue-100 text-blue-800',
            'upa' => 'bg-red-100 text-red-800',
            'policlinica' => 'bg-green-100 text-green-800',
            'clinica' => 'bg-yellow-100 text-yellow-800',
            'posto_saude' => 'bg-purple-100 text-purple-800',
            'pronto_socorro' => 'bg-orange-100 text-orange-800',
        ];

        return $colorMap[$this->code] ?? 'bg-gray-100 text-gray-800';
    }

    /**
     * Get configuration value
     */
    public function getConfig(string $key, $default = null)
    {
        return data_get($this->configuration, $key, $default);
    }

    /**
     * Set configuration value
     */
    public function setConfig(string $key, $value): void
    {
        $config = $this->configuration ?? [];
        data_set($config, $key, $value);
        $this->configuration = $config;
    }
}
