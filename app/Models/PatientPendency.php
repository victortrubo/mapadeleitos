<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PatientPendency extends Model
{
    protected $fillable = [
        'patient_id',
        'pendency_type_id',
        'description',
        'priority',
        'status',
        'notes',
        'due_date',
        'completed_at',
        'created_by',
        'assigned_to',
        'transfer_destination_id'
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function pendencyType()
    {
        return $this->belongsTo(PendencyType::class);
    }

    public function transferDestination()
    {
        return $this->belongsTo(TransferDestination::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pendente');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'em_andamento');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'concluida');
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
                    ->whereIn('status', ['pendente', 'em_andamento']);
    }

    public function getIsOverdueAttribute()
    {
        return $this->due_date && $this->due_date->isPast() && !in_array($this->status, ['concluida', 'cancelada']);
    }

    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'baixa' => '#6B7280',
            'media' => '#3B82F6',
            'alta' => '#F59E0B',
            'urgente' => '#EF4444',
            default => '#6B7280'
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pendente' => '#F59E0B',
            'em_andamento' => '#3B82F6',
            'concluida' => '#10B981',
            'cancelada' => '#6B7280',
            default => '#6B7280'
        };
    }
}
