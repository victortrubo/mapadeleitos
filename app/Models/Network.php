<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Network extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'organization_type',
        'cnpj',
        'phone',
        'email',
        'website',
        'address',
        'city',
        'state',
        'zip_code',
        'configuration',
        'active',
    ];

    protected $casts = [
        'configuration' => 'array',
        'active' => 'boolean',
    ];

    /**
     * Scope for active networks
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope for networks by organization type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('organization_type', $type);
    }

    /**
     * Get the units belonging to this network
     */
    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    /**
     * Get active units for this network
     */
    public function activeUnits(): HasMany
    {
        return $this->units()->where('active', true);
    }

    /**
     * Get total statistics for this network
     */
    public function getNetworkStatsAttribute(): array
    {
        // Get all active units with relationships
        $units = $this->activeUnits()->with(['beds', 'patients', 'alerts'])->get();
        
        $totalUnits = $units->count();
        $activeUnits = $totalUnits; // Already filtered above
        
        // Count beds (only active beds)
        $totalBeds = $units->sum(function($unit) {
            return $unit->beds->where('active', true)->count();
        });
        
        $occupiedBeds = $units->sum(function($unit) {
            return $unit->beds->where('active', true)->where('status', 'ocupado')->count();
        });
        
        $availableBeds = $units->sum(function($unit) {
            return $unit->beds->where('active', true)->where('status', 'disponivel')->count();
        });
        
        $maintenanceBeds = $units->sum(function($unit) {
            return $unit->beds->where('active', true)
                ->whereIn('status', ['limpeza', 'manutencao', 'bloqueado'])->count();
        });
        
        // Count patients (only currently active - not discharged)
        $activePatients = $units->sum(function($unit) {
            return $unit->patients->where('status', 'internado')
                ->where(function($patient) {
                    return is_null($patient->discharge_date);
                })->count();
        });
        
        // Count patients on mechanical ventilation
        $mechanicalVentilationPatients = $units->sum(function($unit) {
            return $unit->patients->where('status', 'internado')
                ->where(function($patient) {
                    return is_null($patient->discharge_date);
                })
                ->where('mechanical_ventilation', true)->count();
        });
        
        // Calculate rates
        $occupancyRate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 1) : 0;
        $mechanicalVentilationRate = $activePatients > 0 ? 
            round(($mechanicalVentilationPatients / $activePatients) * 100, 1) : 0;
        
        // Calculate average stay for active patients
        $allActivePatients = collect();
        foreach($units as $unit) {
            $unitActivePatients = $unit->patients->where('status', 'internado')
                ->filter(function($patient) {
                    return is_null($patient->discharge_date) && !is_null($patient->admission_date);
                });
            $allActivePatients = $allActivePatients->merge($unitActivePatients);
        }
        
        $averageStayDays = $allActivePatients->avg(function($patient) {
            return now()->diffInDays($patient->admission_date);
        });
        
        $averageStay = $averageStayDays ? round($averageStayDays, 1) : 0;
        
        // Count critical patients (> 10 days)
        $criticalPatients = $allActivePatients->filter(function($patient) {
            return now()->diffInDays($patient->admission_date) > 10;
        })->count();
        
        // Count alerts (if alert system exists)
        $criticalAlerts = $units->sum(function($unit) {
            return $unit->alerts ? $unit->alerts->where('status', 'active')
                       ->whereIn('priority', ['critical', 'high'])->count() : 0;
        });

        return [
            'total_units' => $totalUnits,
            'active_units' => $activeUnits,
            'total_beds' => $totalBeds,
            'occupied_beds' => $occupiedBeds,
            'available_beds' => $availableBeds,
            'maintenance_beds' => $maintenanceBeds,
            'active_patients' => $activePatients,
            'mechanical_ventilation_patients' => $mechanicalVentilationPatients,
            'mechanical_ventilation_rate' => $mechanicalVentilationRate,
            'critical_patients' => $criticalPatients,
            'critical_alerts' => $criticalAlerts,
            'occupancy_rate' => $occupancyRate,
            'average_stay_days' => $averageStay,
        ];
    }

    /**
     * Get the network's full address
     */
    public function getFullAddressAttribute(): string
    {
        if (!$this->address) return '';
        
        $parts = array_filter([
            $this->address,
            $this->city,
            $this->state,
            $this->zip_code
        ]);
        
        return implode(', ', $parts);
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
        $configuration = $this->configuration ?? [];
        data_set($configuration, $key, $value);
        $this->update(['configuration' => $configuration]);
    }

    /**
     * Get the network's primary color for UI
     */
    public function getPrimaryColorAttribute(): string
    {
        return $this->getConfig('ui.primary_color', '#1F2937');
    }

    /**
     * Get the network's display name with code
     */
    public function getDisplayNameAttribute(): string
    {
        return "{$this->code} - {$this->name}";
    }

    /**
     * Get organization type badge color
     */
    public function getTypeBadgeColorAttribute(): string
    {
        return match($this->organization_type) {
            'public' => 'bg-blue-100 text-blue-800',
            'private' => 'bg-green-100 text-green-800',
            'mixed' => 'bg-purple-100 text-purple-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get organization type display name
     */
    public function getTypeDisplayNameAttribute(): string
    {
        return match($this->organization_type) {
            'public' => 'Pública',
            'private' => 'Privada',
            'mixed' => 'Mista',
            default => 'Não definido',
        };
    }
}