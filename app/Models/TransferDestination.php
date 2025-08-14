<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransferDestination extends Model
{
    protected $fillable = [
        'name',
        'type',
        'address',
        'phone',
        'contact_person',
        'email',
        'specialities',
        'network_id',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'specialities' => 'array',
    ];

    public function network()
    {
        return $this->belongsTo(Network::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function getFullAddressAttribute()
    {
        return $this->address;
    }

    public function getTypeDisplayAttribute()
    {
        return match($this->type) {
            'hospital' => 'Hospital',
            'upa' => 'UPA',
            'clinica' => 'Clínica',
            'posto_saude' => 'Posto de Saúde',
            'centro_especializado' => 'Centro Especializado',
            'home_care' => 'Home Care',
            'outro' => 'Outro',
            default => ucfirst($this->type)
        };
    }
}