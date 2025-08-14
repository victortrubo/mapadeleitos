<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sector extends Model
{
    protected $fillable = [
        'unit_id',
        'name',
        'code',
        'description',
        'color',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function beds()
    {
        return $this->hasMany(Bed::class);
    }

    public function availableBeds()
    {
        return $this->beds()->where('status', 'disponivel')->where('active', true);
    }

    public function occupiedBeds()
    {
        return $this->beds()->where('status', 'ocupado')->where('active', true);
    }

    public function getOccupancyRateAttribute()
    {
        $totalBeds = $this->beds()->where('active', true)->count();
        if ($totalBeds === 0) return 0;
        
        $occupiedBeds = $this->occupiedBeds()->count();
        return round(($occupiedBeds / $totalBeds) * 100, 2);
    }

    /**
     * Get occupancy statistics for this sector
     */
    public function getOccupancyStatsAttribute(): array
    {
        $totalBeds = $this->beds()->where('active', true)->count();
        $occupiedBeds = $this->beds()->where('status', 'ocupado')->where('active', true)->count();
        $availableBeds = $this->beds()->where('status', 'disponivel')->where('active', true)->count();
        $maintenanceBeds = $this->beds()->whereIn('status', ['limpeza', 'manutencao', 'bloqueado'])->where('active', true)->count();

        $occupancyRate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 1) : 0;

        return [
            'total_beds' => $totalBeds,
            'occupied_beds' => $occupiedBeds,
            'available_beds' => $availableBeds,
            'maintenance_beds' => $maintenanceBeds,
            'occupancy_rate' => $occupancyRate,
        ];
    }
}
