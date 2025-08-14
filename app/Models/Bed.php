<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bed extends Model
{
    protected $fillable = [
        'unit_id',
        'sector_id',
        'number',
        'type',
        'status',
        'observations',
        'equipment',
        'active'
    ];

    protected $casts = [
        'equipment' => 'array',
        'active' => 'boolean',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    public function currentPatient()
    {
        return $this->hasOne(Patient::class, 'current_bed_id');
    }

    public function movements()
    {
        return $this->hasMany(PatientMovement::class, 'to_bed_id');
    }

    public function isAvailable()
    {
        return $this->status === 'disponivel' && $this->active;
    }

    public function isOccupied()
    {
        return $this->status === 'ocupado';
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'disponivel' => '#28a745',
            'ocupado' => '#dc3545',
            'limpeza' => '#ffc107',
            'manutencao' => '#fd7e14',
            'bloqueado' => '#6c757d',
            default => '#6c757d'
        };
    }
}
