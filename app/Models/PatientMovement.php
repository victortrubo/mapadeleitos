<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientMovement extends Model
{
    protected $fillable = [
        'patient_id',
        'movement_type',
        'from_bed_id',
        'to_bed_id',
        'movement_date',
        'reason',
        'responsible_user',
        'observations',
        'additional_data'
    ];

    protected $casts = [
        'movement_date' => 'datetime',
        'additional_data' => 'array',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function fromBed()
    {
        return $this->belongsTo(Bed::class, 'from_bed_id');
    }

    public function toBed()
    {
        return $this->belongsTo(Bed::class, 'to_bed_id');
    }

    public function getMovementTypeColorAttribute()
    {
        return match($this->movement_type) {
            'admissao' => '#28a745',
            'transferencia_interna' => '#007bff',
            'transferencia_externa' => '#ffc107',
            'alta' => '#28a745',
            'obito' => '#dc3545',
            'evasao' => '#fd7e14',
            default => '#6c757d'
        };
    }
}
