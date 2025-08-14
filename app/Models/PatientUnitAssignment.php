<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientUnitAssignment extends Model
{
    protected $fillable = [
        'patient_id',
        'unit_id',
        'assigned_at'
    ];

    protected $casts = [
        'assigned_at' => 'datetime'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
