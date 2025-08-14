<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'network_id',
        'name',
        'unit_type',
        'code',
        'description',
        'address',
        'city',
        'state',
        'zip_code',
        'phone',
        'email',
        'cnes',
        'configuration',
        'active',
    ];

    protected $casts = [
        'configuration' => 'array',
        'active' => 'boolean',
    ];

    /**
     * Scope for active units
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope for units in a specific city
     */
    public function scopeInCity($query, string $city)
    {
        return $query->where('city', $city);
    }

    /**
     * Scope for units in a specific state
     */
    public function scopeInState($query, string $state)
    {
        return $query->where('state', $state);
    }

    /**
     * Get the network that owns this unit
     */
    public function network(): BelongsTo
    {
        return $this->belongsTo(Network::class);
    }

    /**
     * Get the unit type information
     */
    public function unitType(): BelongsTo
    {
        return $this->belongsTo(UnitType::class, 'unit_type', 'code');
    }

    /**
     * Get the users belonging to this unit
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the sectors belonging to this unit
     */
    public function sectors(): HasMany
    {
        return $this->hasMany(Sector::class);
    }

    /**
     * Get the beds belonging to this unit
     */
    public function beds(): HasMany
    {
        return $this->hasMany(Bed::class);
    }

    /**
     * Get the patients belonging to this unit
     */
    public function patients(): HasMany
    {
        return $this->hasMany(Patient::class);
    }

    public function patientAssignments()
    {
        return $this->hasMany(PatientUnitAssignment::class);
    }

    public function assignedPatients()
    {
        return $this->belongsToMany(Patient::class, 'patient_unit_assignments')
            ->withPivot(['assigned_at'])
            ->withTimestamps();
    }

    /**
     * Get the patient movements belonging to this unit
     */
    public function patientMovements(): HasMany
    {
        return $this->hasMany(PatientMovement::class);
    }

    /**
     * Get the alerts belonging to this unit
     */
    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    /**
     * Get the unit's full address
     */
    public function getFullAddressAttribute(): string
    {
        return "{$this->address}, {$this->city} - {$this->state}, {$this->zip_code}";
    }

    /**
     * Get occupancy statistics for this unit
     */
    public function getOccupancyStatsAttribute(): array
    {
        $totalBeds = $this->beds()->count();
        $occupiedBeds = $this->beds()->where('status', 'ocupado')->count();
        $availableBeds = $this->beds()->where('status', 'disponivel')->count();
        $maintenanceBeds = $this->beds()->whereIn('status', ['limpeza', 'manutencao', 'bloqueado'])->count();

        $occupancyRate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 1) : 0;

        $activePatients = $this->patients()
            ->where('status', 'internado')
            ->whereNull('discharge_date')
            ->count();

        return [
            'total_beds' => $totalBeds,
            'occupied_beds' => $occupiedBeds,
            'available_beds' => $availableBeds,
            'maintenance_beds' => $maintenanceBeds,
            'occupancy_rate' => $occupancyRate,
            'active_patients' => $activePatients,
        ];
    }

    /**
     * Get active patients count for this unit
     */
    public function getActivePatientsCountAttribute(): int
    {
        return $this->patients()->where('status', 'internado')->count();
    }

    /**
     * Get critical alerts count for this unit
     */
    public function getCriticalAlertsCountAttribute(): int
    {
        return $this->alerts()
            ->where('status', 'active')
            ->whereIn('priority', ['critical', 'high'])
            ->count();
    }

    /**
     * Check if user has access to this unit
     */
    public function userHasAccess(User $user): bool
    {
        // Super admin can access all units
        if ($user->hasRole('super_admin')) {
            return true;
        }

        // Admin can access all units
        if ($user->hasRole('admin')) {
            return true;
        }

        // Regular users can only access their assigned unit
        return $user->unit_id === $this->id;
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
     * Get the unit's primary color for UI
     */
    public function getPrimaryColorAttribute(): string
    {
        return $this->getConfig('ui.primary_color', '#3B82F6');
    }

    /**
     * Get the unit's display name with code
     */
    public function getDisplayNameAttribute(): string
    {
        return "{$this->code} - {$this->name}";
    }

}