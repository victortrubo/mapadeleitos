<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Alert extends Model
{
    protected $fillable = [
        'type',
        'priority',
        'status',
        'title',
        'message',
        'data',
        'patient_id',
        'bed_id',
        'sector_id',
        'triggered_by',
        'triggered_at',
        'acknowledged_at',
        'acknowledged_by',
        'resolved_at',
        'resolved_by',
        'resolution_notes'
    ];

    protected $casts = [
        'data' => 'array',
        'triggered_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function bed()
    {
        return $this->belongsTo(Bed::class);
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCritical($query)
    {
        return $query->where('priority', 'critical');
    }

    public function scopeHigh($query)
    {
        return $query->where('priority', 'high');
    }

    public function scopeProlongedStay($query)
    {
        return $query->where('type', 'prolonged_stay');
    }

    public function scopeCriticalCondition($query)
    {
        return $query->where('type', 'critical_condition');
    }

    public function getAgeAttribute()
    {
        return $this->triggered_at->diffForHumans();
    }

    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'critical' => '#dc2626',
            'high' => '#ea580c',
            'medium' => '#d97706',
            'low' => '#65a30d',
            default => '#6b7280'
        };
    }

    public function getTypeIconAttribute()
    {
        return match($this->type) {
            'prolonged_stay' => '⏱️',
            'critical_condition' => '🚨',
            'bed_shortage' => '🛏️',
            'high_occupancy' => '📊',
            'pending_discharge' => '📤',
            'missing_info' => '📋',
            'high_priority_pendencies' => '📌',
            'mechanical_ventilation' => '🫁',
            'overdue_pendencies' => '⚠️',
            'custom' => '⚠️',
            default => '⚠️'
        };
    }

    public function acknowledge($userId = 'Sistema')
    {
        $this->update([
            'status' => 'acknowledged',
            'acknowledged_at' => now(),
            'acknowledged_by' => $userId
        ]);
    }

    public function resolve($userId = 'Sistema', $notes = null)
    {
        $this->update([
            'status' => 'resolved',
            'resolved_at' => now(),
            'resolved_by' => $userId,
            'resolution_notes' => $notes
        ]);
    }

    public function dismiss($userId = 'Sistema')
    {
        $this->update([
            'status' => 'dismissed',
            'resolved_at' => now(),
            'resolved_by' => $userId
        ]);
    }

    public static function createAlert($type, $priority, $title, $message, $options = [])
    {
        return self::create([
            'type' => $type,
            'priority' => $priority,
            'title' => $title,
            'message' => $message,
            'data' => $options['data'] ?? null,
            'patient_id' => $options['patient_id'] ?? null,
            'bed_id' => $options['bed_id'] ?? null,
            'sector_id' => $options['sector_id'] ?? null,
            'triggered_by' => $options['triggered_by'] ?? 'Sistema',
            'triggered_at' => now()
        ]);
    }
}
