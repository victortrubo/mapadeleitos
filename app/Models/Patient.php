<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Patient extends Model
{
    protected $fillable = [
        // Dados básicos do paciente (cadastro inicial)
        'name',
        'cpf',
        'gender',
        'birth_date',
        'phone',
        'address',
        'emergency_contact',
        'emergency_phone',
        'unit_id',
        'status',
        
        // Dados médicos (preenchidos na internação/admissão)
        'cil',
        'current_bed_id',
        'admission_date',
        'main_diagnosis_cid10',
        'comorbidities',
        'mechanical_ventilation',
        'responsible_doctor',
        'observations',
        'discharge_date',
        'discharge_reason'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'admission_date' => 'datetime',
        'discharge_date' => 'datetime',
        'mechanical_ventilation' => 'boolean',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function unitAssignments()
    {
        return $this->hasMany(PatientUnitAssignment::class);
    }

    public function assignedUnits()
    {
        return $this->belongsToMany(Unit::class, 'patient_unit_assignments')
            ->withPivot(['assigned_at'])
            ->withTimestamps();
    }

    public function currentBed()
    {
        return $this->belongsTo(Bed::class, 'current_bed_id');
    }

    public function movements()
    {
        return $this->hasMany(PatientMovement::class);
    }

    public function pendencies()
    {
        return $this->hasMany(PatientPendency::class);
    }

    public function getAgeAttribute()
    {
        return $this->birth_date->age;
    }

    public function getFormattedCpfAttribute()
    {
        if (!$this->cpf) return '';
        
        $cpf = preg_replace('/\D/', '', $this->cpf);
        if (strlen($cpf) === 11) {
            return substr($cpf, 0, 3) . '.' . substr($cpf, 3, 3) . '.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9, 2);
        }
        
        return $this->cpf;
    }

    public function getDaysOfStayAttribute()
    {
        // Use the existing working stay_duration logic
        return $this->stay_duration;
    }

    public function getDaysOfStayAsNumberAttribute()
    {
        if (!$this->admission_date) return 0;
        
        $startDate = Carbon::parse($this->admission_date);
        $endDate = $this->discharge_date ? Carbon::parse($this->discharge_date) : Carbon::now();
        
        if ($startDate->gt($endDate)) {
            return 0;
        }
        
        return floor($startDate->diffInHours($endDate) / 24);
    }

    public function getHoursOfStayAttribute()
    {
        if (!$this->admission_date) return 0;
        
        $endDate = $this->discharge_date ?? Carbon::now();
        $totalHours = (int) $this->admission_date->diffInHours($endDate);
        return $totalHours % 24; // Remaining hours after full days
    }

    public function getStayDurationAttribute()
    {
        if (!$this->admission_date) {
            return 'Sem data de admissão';
        }
        
        // Always calculate from admission to now (total time in unit)
        $admissionDate = Carbon::parse($this->admission_date);
        $currentDate = Carbon::now();
        
        // If admission is in future, return error message
        if ($admissionDate->gt($currentDate)) {
            return 'Data de admissão no futuro';
        }
        
        $totalHours = intval($admissionDate->diffInHours($currentDate));
        $days = intval(floor($totalHours / 24));
        $hours = $totalHours % 24;
        
        if ($days == 0 && $hours == 0) {
            return '< 1 hora';
        }
        
        $duration = '';
        if ($days > 0) {
            $duration .= $days . ($days == 1 ? ' dia' : ' dias');
        }
        
        if ($hours > 0) {
            if ($days > 0) $duration .= ' e ';
            $duration .= $hours . ($hours == 1 ? ' hora' : ' horas');
        }
        
        return $duration;
    }

    public function getCurrentBedStayDurationAttribute()
    {
        if (!$this->current_bed_id) return 'Sem leito';
        
        // Find the most recent movement to current bed
        $lastMovement = $this->movements()
            ->where('to_bed_id', $this->current_bed_id)
            ->orderBy('movement_date', 'desc')
            ->first();
        
        $startDate = $lastMovement ? $lastMovement->movement_date : $this->admission_date;
        if (!$startDate) return 'Sem data';
        
        $totalHours = (int) $startDate->diffInHours(Carbon::now());
        $days = floor($totalHours / 24);
        $hours = $totalHours % 24;
        
        if ($days == 0 && $hours == 0) {
            return '< 1 hora';
        }
        
        $duration = '';
        if ($days > 0) {
            $duration .= $days . ($days == 1 ? ' dia' : ' dias');
        }
        
        if ($hours > 0) {
            if ($days > 0) $duration .= ' e ';
            $duration .= $hours . ($hours == 1 ? ' hora' : ' horas');
        }
        
        return $duration;
    }

    public function getHasTransfersAttribute()
    {
        // Patient has transfers if there are multiple movements or if current bed movement is not the admission
        $totalMovements = $this->movements()
            ->whereIn('movement_type', ['transferencia_interna', 'admissao'])
            ->count();
            
        // Also check if patient was moved from the original admission bed
        $hasTransferMovements = $this->movements()
            ->where('movement_type', 'transferencia_interna')
            ->exists();
            
        return $totalMovements > 1 || $hasTransferMovements;
    }

    public function getDetailedStayInfoAttribute()
    {
        $info = [
            'total_stay' => $this->stay_duration,
            'current_bed_stay' => $this->current_bed_stay_duration,
            'has_transfers' => $this->has_transfers,
            'admission_date' => $this->admission_date,
        ];
        
        if ($this->has_transfers) {
            $info['bed_history'] = $this->movements()
                ->whereIn('movement_type', ['admissao', 'transferencia_interna'])
                ->with(['toBed.sector'])
                ->orderBy('movement_date')
                ->get()
                ->map(function($movement) {
                    return [
                        'bed' => $movement->toBed ? $movement->toBed->number : 'N/A',
                        'sector' => $movement->toBed && $movement->toBed->sector ? $movement->toBed->sector->name : 'N/A',
                        'date' => $movement->movement_date,
                        'type' => $movement->movement_type
                    ];
                });
        }
        
        return $info;
    }

    public function isActive()
    {
        return $this->status === 'internado';
    }

    public function isRegistered()
    {
        return $this->status === 'cadastrado';
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'cadastrado' => '#6c757d', // Cinza para apenas cadastrado
            'internado' => '#007bff',   // Azul para internado
            'alta' => '#28a745',        // Verde para alta
            'obito' => '#dc3545',       // Vermelho para óbito
            'transferido' => '#ffc107', // Amarelo para transferido
            'evadido' => '#fd7e14',     // Laranja para evadido
            default => '#6c757d'
        };
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'internado');
    }

    public function scopeInSector($query, $sectorId)
    {
        return $query->whereHas('currentBed', function($q) use ($sectorId) {
            $q->where('sector_id', $sectorId);
        });
    }
}
