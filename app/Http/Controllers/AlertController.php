<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alert;
use App\Models\Patient;
use App\Models\Bed;
use App\Models\Sector;
use App\Models\PatientPendency;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AlertController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Get unit context - for admins use session, for regular users use their assigned unit
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
            if (!$unitId) {
                // Try to get the first available unit if no context is set
                $firstUnit = \App\Models\Unit::active()->first();
                if ($firstUnit) {
                    session(['current_unit_context' => $firstUnit->id]);
                    return redirect()->route('dashboard.unit', $firstUnit->id)
                        ->with('info', 'Contexto definido para: ' . $firstUnit->name);
                }
                return redirect()->route('dashboard.network')
                    ->with('info', 'Selecione uma unidade para ver os alertas.');
            }
        } else {
            $unitId = $user->unit_id;
            if (!$unitId) {
                abort(403, 'Usuário não está associado a nenhuma unidade.');
            }
        }

        // Filter alerts by unit through relationships
        $alertsQuery = Alert::with(['patient.unit', 'bed.sector.unit', 'sector.unit'])
            ->where(function($query) use ($unitId) {
                $query->whereHas('patient', function($q) use ($unitId) {
                    $q->where('unit_id', $unitId);
                })
                ->orWhereHas('bed.sector', function($q) use ($unitId) {
                    $q->where('unit_id', $unitId);
                })
                ->orWhereHas('sector', function($q) use ($unitId) {
                    $q->where('unit_id', $unitId);
                });
            })
            ->orderByRaw("CASE priority 
                WHEN 'critical' THEN 1 
                WHEN 'high' THEN 2 
                WHEN 'medium' THEN 3 
                WHEN 'low' THEN 4 
                ELSE 5 END")
            ->orderBy('triggered_at', 'desc');

        $alerts = $alertsQuery->paginate(50);
            
        // Filter summary by unit as well
        $summaryQuery = Alert::active()
            ->where(function($query) use ($unitId) {
                $query->whereHas('patient', function($q) use ($unitId) {
                    $q->where('unit_id', $unitId);
                })
                ->orWhereHas('bed.sector', function($q) use ($unitId) {
                    $q->where('unit_id', $unitId);
                })
                ->orWhereHas('sector', function($q) use ($unitId) {
                    $q->where('unit_id', $unitId);
                });
            });

        $summary = [
            'active' => (clone $summaryQuery)->count(),
            'critical' => (clone $summaryQuery)->critical()->count(),
            'high' => (clone $summaryQuery)->high()->count(),
            'prolonged_stay' => (clone $summaryQuery)->prolongedStay()->count(),
            'critical_condition' => (clone $summaryQuery)->criticalCondition()->count(),
            'pending_discharges' => (clone $summaryQuery)->where('type', 'pending_discharge')->count(),
            'high_priority_pendencies' => (clone $summaryQuery)->where('type', 'high_priority_pendencies')->count(),
            'mechanical_ventilation' => (clone $summaryQuery)->where('type', 'mechanical_ventilation')->count(),
        ];
        
        return view('alerts.index', compact('alerts', 'summary'));
    }
    
    public function dashboard()
    {
        $user = auth()->user();
        
        // Get unit context - similar logic to other methods
        $unitId = null;
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
            // For network dashboard, show all alerts if no unit context
        } else {
            $unitId = $user->unit_id;
        }

        // Build query with optional unit filtering
        $alertsQuery = Alert::active()
            ->with(['patient.unit', 'bed.sector.unit', 'sector.unit'])
            ->orderByRaw("CASE priority 
                WHEN 'critical' THEN 1 
                WHEN 'high' THEN 2 
                WHEN 'medium' THEN 3 
                WHEN 'low' THEN 4 
                ELSE 5 END")
            ->orderBy('triggered_at', 'desc')
            ->limit(10);

        // Apply unit filter if specified
        if ($unitId) {
            $alertsQuery->where(function($query) use ($unitId) {
                $query->whereHas('patient', function($q) use ($unitId) {
                    $q->where('unit_id', $unitId);
                })
                ->orWhereHas('bed.sector', function($q) use ($unitId) {
                    $q->where('unit_id', $unitId);
                })
                ->orWhereHas('sector', function($q) use ($unitId) {
                    $q->where('unit_id', $unitId);
                });
            });
        }

        $activeAlerts = $alertsQuery->get();
            
        return response()->json([
            'alerts' => $activeAlerts->map(function($alert) {
                return [
                    'id' => $alert->id,
                    'type' => $alert->type,
                    'priority' => $alert->priority,
                    'priority_color' => $alert->priority_color,
                    'title' => $alert->title,
                    'message' => $alert->message,
                    'age' => $alert->age,
                    'icon' => $alert->type_icon,
                    'patient' => $alert->patient ? [
                        'id' => $alert->patient->id,
                        'name' => $alert->patient->name,
                        'bed' => $alert->patient->currentBed ? [
                            'number' => $alert->patient->currentBed->number,
                            'sector' => $alert->patient->currentBed->sector->name
                        ] : null
                    ] : null
                ];
            }),
            'summary' => [
                'total_active' => $activeAlerts->count(),
                'critical' => $activeAlerts->where('priority', 'critical')->count(),
                'high' => $activeAlerts->where('priority', 'high')->count()
            ]
        ]);
    }
    
    public function acknowledge(Alert $alert)
    {
        $alert->acknowledge('Usuario'); // In real app, use auth()->user()->name
        
        return response()->json([
            'success' => true,
            'message' => 'Alerta reconhecido com sucesso'
        ]);
    }
    
    public function resolve(Request $request, Alert $alert)
    {
        $validated = $request->validate([
            'resolution_notes' => 'nullable|string|max:1000'
        ]);
        
        $alert->resolve('Usuario', $validated['resolution_notes']);
        
        return response()->json([
            'success' => true,
            'message' => 'Alerta resolvido com sucesso'
        ]);
    }
    
    public function dismiss(Alert $alert)
    {
        $alert->dismiss('Usuario');
        
        return response()->json([
            'success' => true,
            'message' => 'Alerta dispensado'
        ]);
    }
    
    public function checkAndCreateAlerts()
    {
        try {
            $checkedCount = 0;
            
            $this->checkProlongedStays();
            $checkedCount++;
            
            $this->checkCriticalOccupancy();
            $checkedCount++;
            
            $this->checkBedShortage();
            $checkedCount++;
            
            $this->checkPendingDischarges();
            $checkedCount++;
            
            $this->checkMissingInformation();
            $checkedCount++;
            
            // Only check new methods if PatientPendency model is available
            if (class_exists('App\Models\PatientPendency')) {
                $this->checkHighPriorityPendencies();
                $checkedCount++;
                
                $this->checkOverduePendencies();
                $checkedCount++;
            }
            
            $this->checkMechanicalVentilation();
            $checkedCount++;
            
            return response()->json([
                'success' => true,
                'message' => "Verificação de alertas concluída com sucesso! {$checkedCount} verificações realizadas."
            ]);
        } catch (\Exception $e) {
            \Log::error('Erro ao verificar alertas: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao verificar alertas: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function checkProlongedStays()
    {
        try {
            $prolongedPatients = Patient::where('status', 'internado')
                ->whereNotNull('admission_date')
                ->whereNotNull('current_bed_id')
                ->get()
                ->filter(function($patient) {
                    return $patient->days_of_stay > 10;
                });
        } catch (\Exception $e) {
            \Log::error('Error checking prolonged stays: ' . $e->getMessage());
            return; // Skip this check if there's an error
        }
            
        foreach ($prolongedPatients as $patient) {
            // Check if alert already exists
            $existingAlert = Alert::where('type', 'prolonged_stay')
                ->where('patient_id', $patient->id)
                ->where('status', 'active')
                ->first();
                
            if (!$existingAlert) {
                $priority = $patient->days_of_stay > 20 ? 'critical' : 
                           ($patient->days_of_stay > 15 ? 'high' : 'medium');
                           
                Alert::createAlert(
                    'prolonged_stay',
                    $priority,
                    'Internação Prolongada',
                    "Paciente {$patient->name} está internado há {$patient->days_of_stay} dias",
                    [
                        'patient_id' => $patient->id,
                        'bed_id' => $patient->current_bed_id,
                        'data' => [
                            'days_of_stay' => $patient->days_of_stay,
                            'admission_date' => $patient->admission_date->format('d/m/Y'),
                            'diagnosis' => $patient->main_diagnosis_cid10
                        ]
                    ]
                );
            }
        }
    }
    
    private function checkCriticalOccupancy()
    {
        $sectors = Sector::with(['beds' => function($query) {
            $query->where('active', true);
        }])->where('active', true)->get();
        
        foreach ($sectors as $sector) {
            $occupancyRate = $sector->occupancy_rate;
            
            if ($occupancyRate >= 95) {
                $existingAlert = Alert::where('type', 'high_occupancy')
                    ->where('sector_id', $sector->id)
                    ->where('status', 'active')
                    ->first();
                    
                if (!$existingAlert) {
                    Alert::createAlert(
                        'high_occupancy',
                        'critical',
                        'Ocupação Crítica',
                        "Setor {$sector->name} está com {$occupancyRate}% de ocupação",
                        [
                            'sector_id' => $sector->id,
                            'data' => [
                                'occupancy_rate' => $occupancyRate,
                                'total_beds' => $sector->beds->count(),
                                'occupied_beds' => $sector->beds->where('status', 'ocupado')->count()
                            ]
                        ]
                    );
                }
            }
        }
    }
    
    private function checkBedShortage()
    {
        $availableBeds = Bed::where('status', 'disponivel')
            ->where('active', true)
            ->count();
            
        $totalBeds = Bed::where('active', true)->count();
        $availabilityRate = $totalBeds > 0 ? ($availableBeds / $totalBeds) * 100 : 0;
        
        if ($availabilityRate < 5) { // Less than 5% available
            $existingAlert = Alert::where('type', 'bed_shortage')
                ->where('status', 'active')
                ->whereDate('triggered_at', today())
                ->first();
                
            if (!$existingAlert) {
                Alert::createAlert(
                    'bed_shortage',
                    'critical',
                    'Escassez de Leitos',
                    "Apenas {$availableBeds} leitos disponíveis ({$availabilityRate}% da capacidade)",
                    [
                        'data' => [
                            'available_beds' => $availableBeds,
                            'total_beds' => $totalBeds,
                            'availability_rate' => round($availabilityRate, 1)
                        ]
                    ]
                );
            }
        }
    }
    
    private function checkPendingDischarges()
    {
        $pendingDischarges = Patient::where('status', 'internado')
            ->whereNotNull('admission_date')
            ->whereNotNull('current_bed_id')
            ->get()
            ->filter(function($patient) {
                // Check if patient has been cleared for discharge but still in bed
                // This would require additional field in database, for now check long stays
                return $patient->days_of_stay > 7 && 
                       stripos($patient->observations ?? '', 'alta') !== false;
            });
            
        foreach ($pendingDischarges as $patient) {
            $existingAlert = Alert::where('type', 'pending_discharge')
                ->where('patient_id', $patient->id)
                ->where('status', 'active')
                ->first();
                
            if (!$existingAlert) {
                Alert::createAlert(
                    'pending_discharge',
                    'medium',
                    'Alta Pendente',
                    "Paciente {$patient->name} pode ter alta pendente",
                    [
                        'patient_id' => $patient->id,
                        'bed_id' => $patient->current_bed_id,
                        'data' => [
                            'days_of_stay' => $patient->days_of_stay,
                            'observations' => $patient->observations
                        ]
                    ]
                );
            }
        }
    }
    
    private function checkMissingInformation()
    {
        $patientsWithMissingInfo = Patient::where('status', 'internado')
            ->where(function($query) {
                $query->whereNull('main_diagnosis_cid10')
                      ->orWhereNull('responsible_doctor')
                      ->orWhere('main_diagnosis_cid10', '')
                      ->orWhere('responsible_doctor', '');
            })
            ->get();
            
        foreach ($patientsWithMissingInfo as $patient) {
            $existingAlert = Alert::where('type', 'missing_info')
                ->where('patient_id', $patient->id)
                ->where('status', 'active')
                ->first();
                
            if (!$existingAlert) {
                $missingFields = [];
                if (!$patient->main_diagnosis_cid10) $missingFields[] = 'diagnóstico';
                if (!$patient->responsible_doctor) $missingFields[] = 'médico responsável';
                
                Alert::createAlert(
                    'missing_info',
                    'low',
                    'Informações Incompletas',
                    "Paciente {$patient->name} está sem: " . implode(', ', $missingFields),
                    [
                        'patient_id' => $patient->id,
                        'data' => [
                            'missing_fields' => $missingFields
                        ]
                    ]
                );
            }
        }
    }
    
    public function getStats()
    {
        $stats = [
            'total_active' => Alert::active()->count(),
            'by_priority' => [
                'critical' => Alert::active()->where('priority', 'critical')->count(),
                'high' => Alert::active()->where('priority', 'high')->count(),
                'medium' => Alert::active()->where('priority', 'medium')->count(),
                'low' => Alert::active()->where('priority', 'low')->count(),
            ],
            'by_type' => [
                'prolonged_stay' => Alert::active()->where('type', 'prolonged_stay')->count(),
                'critical_condition' => Alert::active()->where('type', 'critical_condition')->count(),
                'high_occupancy' => Alert::active()->where('type', 'high_occupancy')->count(),
                'bed_shortage' => Alert::active()->where('type', 'bed_shortage')->count(),
                'pending_discharge' => Alert::active()->where('type', 'pending_discharge')->count(),
                'missing_info' => Alert::active()->where('type', 'missing_info')->count(),
            ],
            'resolution_rate' => $this->calculateResolutionRate(),
            'average_resolution_time' => $this->calculateAverageResolutionTime()
        ];
        
        return response()->json($stats);
    }
    
    private function calculateResolutionRate()
    {
        $totalAlerts = Alert::whereDate('created_at', '>=', now()->subDays(30))->count();
        $resolvedAlerts = Alert::where('status', 'resolved')
            ->whereDate('created_at', '>=', now()->subDays(30))
            ->count();
            
        return $totalAlerts > 0 ? round(($resolvedAlerts / $totalAlerts) * 100, 1) : 0;
    }
    
    private function calculateAverageResolutionTime()
    {
        $resolvedAlerts = Alert::where('status', 'resolved')
            ->whereNotNull('resolved_at')
            ->whereDate('created_at', '>=', now()->subDays(30))
            ->get();
            
        if ($resolvedAlerts->isEmpty()) {
            return 0;
        }
        
        $totalMinutes = $resolvedAlerts->sum(function($alert) {
            return $alert->triggered_at->diffInMinutes($alert->resolved_at);
        });
        
        return round($totalMinutes / $resolvedAlerts->count() / 60, 1); // Return in hours
    }
    
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'alert_ids' => 'required|array',
            'alert_ids.*' => 'exists:alerts,id',
            'action' => 'required|in:acknowledge,resolve,dismiss',
            'resolution_notes' => 'nullable|string|max:1000'
        ]);
        
        $alerts = Alert::whereIn('id', $validated['alert_ids'])->get();
        $count = 0;
        
        foreach ($alerts as $alert) {
            if ($alert->status === 'active') {
                switch ($validated['action']) {
                    case 'acknowledge':
                        $alert->acknowledge('Usuario');
                        $count++;
                        break;
                    case 'resolve':
                        $alert->resolve('Usuario', $validated['resolution_notes'] ?? null);
                        $count++;
                        break;
                    case 'dismiss':
                        $alert->dismiss('Usuario');
                        $count++;
                        break;
                }
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => "{$count} alertas processados com sucesso"
        ]);
    }

    private function checkHighPriorityPendencies()
    {
        $highPriorityPendencies = PatientPendency::with(['patient'])
            ->whereIn('status', ['pendente', 'em_andamento'])
            ->whereIn('priority', ['alta', 'urgente'])
            ->get();

        foreach ($highPriorityPendencies as $pendency) {
            // Check if alert already exists for this pendency (simplified check)
            $existingAlert = Alert::where('type', 'high_priority_pendencies')
                ->where('patient_id', $pendency->patient_id)
                ->where('status', 'active')
                ->whereDate('triggered_at', today()) // Only check for today's alerts
                ->first();

            if (!$existingAlert && $pendency->patient) {
                $priority = $pendency->priority === 'urgente' ? 'critical' : 'high';
                
                Alert::createAlert(
                    'high_priority_pendencies',
                    $priority,
                    'Pendência de Alta Prioridade',
                    "Paciente {$pendency->patient->name} possui pendência {$pendency->priority}: {$pendency->description}",
                    [
                        'patient_id' => $pendency->patient_id,
                        'bed_id' => $pendency->patient->current_bed_id,
                        'data' => [
                            'pendency_id' => $pendency->id,
                            'pendency_description' => $pendency->description,
                            'pendency_priority' => $pendency->priority,
                            'created_days_ago' => $pendency->created_at->diffInDays(now())
                        ]
                    ]
                );
            }
        }
    }

    private function checkMechanicalVentilation()
    {
        $ventilationPatients = Patient::where('status', 'internado')
            ->where('mechanical_ventilation', true)
            ->whereNotNull('current_bed_id')
            ->with(['currentBed.sector'])
            ->get();

        foreach ($ventilationPatients as $patient) {
            $existingAlert = Alert::where('type', 'mechanical_ventilation')
                ->where('patient_id', $patient->id)
                ->where('status', 'active')
                ->first();

            if (!$existingAlert) {
                $priority = $patient->days_of_stay > 15 ? 'high' : 'medium';
                
                Alert::createAlert(
                    'mechanical_ventilation',
                    $priority,
                    'Paciente em Ventilação Mecânica',
                    "Paciente {$patient->name} está em ventilação mecânica há {$patient->days_of_stay} dias",
                    [
                        'patient_id' => $patient->id,
                        'bed_id' => $patient->current_bed_id,
                        'data' => [
                            'days_of_stay' => $patient->days_of_stay,
                            'admission_date' => $patient->admission_date->format('d/m/Y'),
                            'bed_number' => $patient->currentBed->number,
                            'sector_name' => $patient->currentBed->sector->name
                        ]
                    ]
                );
            }
        }
    }

    private function checkOverduePendencies()
    {
        // Skip if no due dates are set (since we made this field optional)
        $overduePendencies = PatientPendency::with(['patient'])
            ->whereIn('status', ['pendente', 'em_andamento'])
            ->whereNotNull('due_date')
            ->where('due_date', '<', now())
            ->get();

        if ($overduePendencies->isEmpty()) {
            return; // No overdue pendencies to check
        }

        foreach ($overduePendencies as $pendency) {
            $existingAlert = Alert::where('type', 'overdue_pendencies')
                ->where('patient_id', $pendency->patient_id)
                ->where('status', 'active')
                ->whereDate('triggered_at', today()) // Only check for today's alerts
                ->first();

            if (!$existingAlert && $pendency->patient && $pendency->due_date) {
                $daysOverdue = $pendency->due_date->diffInDays(now());
                $priority = $daysOverdue > 3 ? 'critical' : ($daysOverdue > 1 ? 'high' : 'medium');
                
                Alert::createAlert(
                    'overdue_pendencies',
                    $priority,
                    'Pendência Vencida',
                    "Paciente {$pendency->patient->name} possui pendência vencida há {$daysOverdue} dias: {$pendency->description}",
                    [
                        'patient_id' => $pendency->patient_id,
                        'bed_id' => $pendency->patient->current_bed_id,
                        'data' => [
                            'pendency_id' => $pendency->id,
                            'pendency_description' => $pendency->description,
                            'due_date' => $pendency->due_date->format('d/m/Y H:i'),
                            'days_overdue' => $daysOverdue
                        ]
                    ]
                );
            }
        }
    }
}
