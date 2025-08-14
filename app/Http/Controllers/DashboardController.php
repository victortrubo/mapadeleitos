<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sector;
use App\Models\Bed;
use App\Models\Patient;
use App\Models\PatientMovement;
use App\Models\Network;
use App\Models\Unit;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Show Network Dashboard - Overview of all units
     */
    public function networkDashboard()
    {
        // Get the main network (Rede Geral de Saúde)
        $network = Network::active()
            ->with(['units.beds', 'units.patients', 'units.alerts'])
            ->where('code', 'REDE-GERAL')
            ->first();
        
        if (!$network) {
            // Create default network if none exists
            $network = Network::create([
                'name' => 'Rede Geral de Saúde',
                'code' => 'REDE-GERAL',
                'description' => 'Rede principal que agrupa todas as unidades de saúde',
                'organization_type' => 'public',
                'active' => true,
                'configuration' => [
                    'ui' => ['primary_color' => '#1F2937'],
                    'max_units' => 100,
                    'operating_hours' => '24/7'
                ]
            ]);
        }

        // Calculate network statistics
        $networkStats = [
            'network' => $network,
            'stats' => $network->network_stats
        ];

        return view('dashboard.network-single', compact('networkStats'));
    }

    /**
     * Show Unit Dashboard - Detail view of specific unit
     */
    public function unitDashboard(Unit $unit = null)
    {
        $user = auth()->user();
        
        // If no unit specified, determine which unit to show
        if (!$unit) {
            // For admins, check if they have a unit context in session
            if ($user->hasAnyRole(['super_admin', 'admin'])) {
                $sessionUnitId = session('current_unit_context');
                if ($sessionUnitId) {
                    $unit = Unit::find($sessionUnitId);
                }
                
                // If no session context, redirect to network dashboard to select unit
                if (!$unit) {
                    return redirect()->route('dashboard.network')
                        ->with('info', 'Selecione uma unidade para acessar seu dashboard.');
                }
            } else {
                // For regular users, use their assigned unit
                $unit = $user->getCurrentUnit();
                if (!$unit) {
                    return redirect()->route('dashboard.network')
                        ->with('error', 'Nenhuma unidade encontrada para este usuário.');
                }
            }
        } else {
            // Unit was specified in URL - set it as current context for admins
            if ($user->hasAnyRole(['super_admin', 'admin'])) {
                session(['current_unit_context' => $unit->id]);
            }
        }

        // Check access permission
        if (!$user->canAccessUnit($unit)) {
            abort(403, 'Acesso negado a esta unidade.');
        }

        return $this->index($unit);
    }
    
    /**
     * Switch unit context for administrators
     */
    public function switchUnit(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->hasAnyRole(['super_admin', 'admin'])) {
            abort(403, 'Apenas administradores podem trocar de unidade.');
        }
        
        $unitId = $request->input('unit_id');
        $unit = Unit::find($unitId);
        
        if (!$unit) {
            return redirect()->back()->with('error', 'Unidade não encontrada.');
        }
        
        // Set unit context in session
        session(['current_unit_context' => $unit->id]);
        
        return redirect()->route('dashboard.unit', $unit->id)
            ->with('success', "Contexto alterado para: {$unit->name}");
    }

    /**
     * Original dashboard method - now for specific unit
     */
    public function index(Unit $unit = null)
    {
        $user = auth()->user();
        
        // Get current unit
        if (!$unit) {
            $unit = $user->getCurrentUnit();
            if (!$unit) {
                return redirect()->route('dashboard.network');
            }
        }

        // Filter data by unit
        $sectors = Sector::with(['beds' => function($query) {
            $query->where('active', true);
        }])
        ->where('unit_id', $unit->id)
        ->where('active', true)
        ->get();

        $totalBeds = Bed::where('unit_id', $unit->id)->where('active', true)->count();
        $occupiedBeds = Bed::where('unit_id', $unit->id)->where('status', 'ocupado')->where('active', true)->count();
        $availableBeds = Bed::where('unit_id', $unit->id)->where('status', 'disponivel')->where('active', true)->count();
        $maintenanceBeds = Bed::where('unit_id', $unit->id)->whereIn('status', ['limpeza', 'manutencao', 'bloqueado'])->where('active', true)->count();
        
        $occupancyRate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 2) : 0;
        
        // Count patients currently in this unit (via unit assignments and internado status)
        $activePatients = Patient::whereHas('unitAssignments', function($q) use ($unit) {
                $q->where('unit_id', $unit->id);
            })
            ->where('status', 'internado')
            ->whereNull('discharge_date')
            ->count();
            
        $averageStayDays = Patient::whereHas('unitAssignments', function($q) use ($unit) {
                $q->where('unit_id', $unit->id);
            })
            ->where('status', 'internado')
            ->whereNull('discharge_date')
            ->whereNotNull('admission_date')
            ->get()
            ->avg(function($patient) {
                return $patient->admission_date ? now()->diffInDays($patient->admission_date) : 0;
            });
        
        $averageStay = $averageStayDays ? round($averageStayDays, 1) . ' dias' : 'N/A';
        
        $criticalPatients = Patient::whereHas('unitAssignments', function($q) use ($unit) {
                $q->where('unit_id', $unit->id);
            })
            ->where('status', 'internado')
            ->whereNull('discharge_date')
            ->whereNotNull('admission_date')
            ->get()
            ->filter(function($patient) {
                return $patient->admission_date && now()->diffInDays($patient->admission_date) > 10;
            })
            ->count();

        // Add mechanical ventilation and total patients statistics
        $mechanicalVentilation = Patient::whereHas('unitAssignments', function($q) use ($unit) {
                $q->where('unit_id', $unit->id);
            })
            ->where('status', 'internado')
            ->whereNull('discharge_date')
            ->where('mechanical_ventilation', true)
            ->count();
            
        // Total patients currently linked to this unit (all patients that have assignment)
        $totalPatientsEverAdmitted = Patient::whereHas('unitAssignments', function($q) use ($unit) {
                $q->where('unit_id', $unit->id);
            })->count();

        // Recent movements - last 10 days (all movement types)
        $recentMovements = PatientMovement::with(['patient', 'fromBed.sector', 'toBed.sector'])
            ->whereHas('patient.unitAssignments', function($q) use ($unit) {
                $q->where('unit_id', $unit->id);
            })
            ->where('movement_date', '>=', now()->subDays(10))
            ->orderBy('movement_date', 'desc')
            ->limit(10)
            ->get();
            
        // Count today's transfers for quick stats
        $todayTransfers = PatientMovement::whereHas('patient.unitAssignments', function($q) use ($unit) {
                $q->where('unit_id', $unit->id);
            })
            ->whereIn('movement_type', ['transferencia_interna', 'transferencia_externa'])
            ->whereDate('movement_date', today())
            ->count();

        $sectorsData = $sectors->map(function($sector) {
            return [
                'id' => $sector->id,
                'name' => $sector->name,
                'color' => $sector->color,
                'total_beds' => $sector->beds->count(),
                'occupied_beds' => $sector->beds->where('status', 'ocupado')->count(),
                'available_beds' => $sector->beds->where('status', 'disponivel')->count(),
                'occupancy_rate' => $sector->beds->count() > 0 ? 
                    round(($sector->beds->where('status', 'ocupado')->count() / $sector->beds->count()) * 100, 1) : 0
            ];
        });

        return view('dashboard', compact(
            'unit',
            'sectors',
            'sectorsData',
            'totalBeds',
            'occupiedBeds',
            'availableBeds',
            'maintenanceBeds',
            'occupancyRate',
            'activePatients',
            'averageStay',
            'criticalPatients',
            'recentMovements',
            'mechanicalVentilation',
            'totalPatientsEverAdmitted',
            'todayTransfers'
        ));
    }

    public function getRealtimeData()
    {
        $user = auth()->user();
        
        // Get unit context - same logic as other methods
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
            if (!$unitId) {
                return response()->json([
                    'error' => 'No unit context set'
                ], 400);
            }
        } else {
            $unitId = $user->unit_id;
            if (!$unitId) {
                return response()->json([
                    'error' => 'User not associated with any unit'
                ], 400);
            }
        }

        // Filter sectors and beds by unit
        $sectorsQuery = Sector::with(['beds' => function($query) use ($unitId) {
            $query->where('active', true);
            if ($unitId) {
                $query->where('unit_id', $unitId);
            }
        }])->where('active', true);

        if ($unitId) {
            $sectorsQuery->where('unit_id', $unitId);
        }

        $sectors = $sectorsQuery->get();

        // Calculate unit-specific statistics
        $totalBeds = Bed::where('unit_id', $unitId)->where('active', true)->count();
        $occupiedBeds = Bed::where('unit_id', $unitId)->where('status', 'ocupado')->where('active', true)->count();
        $availableBeds = Bed::where('unit_id', $unitId)->where('status', 'disponivel')->where('active', true)->count();
        $occupancyRate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 2) : 0;

        $sectorsData = $sectors->map(function($sector) {
            return [
                'id' => $sector->id,
                'name' => $sector->name,
                'color' => $sector->color,
                'total_beds' => $sector->beds->count(),
                'occupied_beds' => $sector->beds->where('status', 'ocupado')->count(),
                'available_beds' => $sector->beds->where('status', 'disponivel')->count(),
                'occupancy_rate' => $sector->beds->count() > 0 ? 
                    round(($sector->beds->where('status', 'ocupado')->count() / $sector->beds->count()) * 100, 1) : 0
            ];
        });

        return response()->json([
            'sectors' => $sectorsData,
            'summary' => [
                'total_beds' => $totalBeds,
                'occupied_beds' => $occupiedBeds,
                'available_beds' => $availableBeds,
                'occupancy_rate' => $occupancyRate
            ],
            'timestamp' => now()->toISOString()
        ]);
    }
}
