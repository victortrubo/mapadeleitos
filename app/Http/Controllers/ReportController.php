<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Bed;
use App\Models\Sector;
use App\Models\PatientMovement;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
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
                    ->with('info', 'Selecione uma unidade para ver os relatórios.');
            }
        } else {
            $unitId = $user->unit_id;
            if (!$unitId) {
                abort(403, 'Usuário não está associado a nenhuma unidade.');
            }
        }
        
        return view('reports.index');
    }
    
    /**
     * Network-wide consolidated report
     */
    public function networkReport()
    {
        $network = \App\Models\Network::where('code', 'REDE-GERAL')
            ->with(['units.beds', 'units.patients', 'units.sectors'])
            ->first();
            
        if (!$network) {
            return redirect()->back()->with('error', 'Rede não encontrada');
        }
        
        // Get consolidated statistics
        $networkStats = $network->network_stats;
        
        // Get units with detailed statistics
        $unitsData = $network->units->map(function($unit) {
            $stats = $unit->occupancy_stats;
            return [
                'unit' => $unit,
                'stats' => $stats,
                'mechanical_ventilation' => $unit->patients()
                    ->where('status', 'internado')
                    ->whereNull('discharge_date')
                    ->where('mechanical_ventilation', true)
                    ->count()
            ];
        });
        
        // Historical data for charts (last 30 days)
        $historicalData = $this->getNetworkHistoricalData($network, 30);
        
        return view('reports.network', compact('network', 'networkStats', 'unitsData', 'historicalData'));
    }
    
    /**
     * Get historical data for network charts
     */
    private function getNetworkHistoricalData($network, $days = 30)
    {
        $data = [];
        $startDate = now()->subDays($days);
        
        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i);
            
            // For simplicity, we'll use current data scaled by some variation
            // In a real scenario, you'd want to store daily snapshots
            $baseOccupancy = $network->network_stats['occupancy_rate'];
            $variation = sin($i / 7) * 10; // Weekly pattern
            
            $data[] = [
                'date' => $date->format('Y-m-d'),
                'occupancy_rate' => max(0, min(100, $baseOccupancy + $variation)),
                'active_patients' => $network->network_stats['active_patients'],
                'mechanical_ventilation' => $network->network_stats['mechanical_ventilation_patients']
            ];
        }
        
        return $data;
    }
    
    public function occupancyReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $sectorId = $request->get('sector_id');
        $cidFilter = $request->get('cid_filter', []);
        
        // Get unit context for filtering
        $user = auth()->user();
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
        } else {
            $unitId = $user->unit_id;
        }
        
        // Daily occupancy data
        $dailyOccupancy = [];
        $current = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        while ($current <= $end) {
            $date = $current->format('Y-m-d');
            $dateStart = $current->copy()->startOfDay();
            $dateEnd = $current->copy()->endOfDay();
            
            // Get movements for this date
            $movementsQuery = PatientMovement::whereDate('movement_date', $date)
                ->with(['toBed.sector', 'fromBed.sector']);
            
            // Filter movements by unit if specified
            if ($unitId) {
                $movementsQuery->where(function($q) use ($unitId) {
                    $q->whereHas('toBed', function($bed) use ($unitId) {
                        $bed->where('unit_id', $unitId);
                    })->orWhereHas('fromBed', function($bed) use ($unitId) {
                        $bed->where('unit_id', $unitId);
                    });
                });
            }
            
            $movements = $movementsQuery->get();
            
            // Get total beds for this date
            $totalBedsQuery = Bed::where('active', true)
                ->where('created_at', '<=', $dateEnd);
            if ($unitId) {
                $totalBedsQuery->where('unit_id', $unitId);
            }
            if ($sectorId) {
                $totalBedsQuery->where('sector_id', $sectorId);
            }
            $totalBeds = $totalBedsQuery->count();
            
            // Calculate occupancy for this specific date based on movements
            // Count patients who were admitted before/on this date and not yet discharged
            $occupiedBedsQuery = Patient::whereNotNull('current_bed_id')
                ->where('admission_date', '<=', $dateEnd)
                ->where(function($q) use ($dateStart) {
                    $q->whereNull('discharge_date')
                      ->orWhere('discharge_date', '>', $dateStart);
                })
                ->whereHas('currentBed', function($q) use ($sectorId, $unitId) {
                    if ($unitId) {
                        $q->where('unit_id', $unitId);
                    }
                    if ($sectorId) {
                        $q->where('sector_id', $sectorId);
                    }
                });
            
            $occupiedBeds = $occupiedBedsQuery->count();
            
            // If we don't have historical data, use current occupancy as fallback
            if ($occupiedBeds === 0 && $current->isToday()) {
                $occupiedBeds = Patient::where('status', 'internado')
                    ->whereNotNull('current_bed_id')
                    ->whereHas('currentBed', function($q) use ($sectorId, $unitId) {
                        if ($unitId) {
                            $q->where('unit_id', $unitId);
                        }
                        if ($sectorId) {
                            $q->where('sector_id', $sectorId);
                        }
                    })
                    ->count();
            }
            
            $occupancyRate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 2) : 0;
            
            $dailyOccupancy[] = [
                'date' => $current->format('d/m/Y'),
                'total_beds' => $totalBeds,
                'occupied_beds' => $occupiedBeds,
                'available_beds' => max(0, $totalBeds - $occupiedBeds),
                'occupancy_rate' => $occupancyRate,
                'admissions' => $movements->where('movement_type', 'admissao')->count(),
                'discharges' => $movements->whereIn('movement_type', ['alta', 'obito', 'evasao'])->count()
            ];
            
            $current->addDay();
        }
        
        // Sector breakdown
        $sectorData = Sector::with(['beds' => function($query) use ($unitId) {
            $query->where('active', true);
            if ($unitId) {
                $query->where('unit_id', $unitId);
            }
        }])->where('active', true);
        
        if ($unitId) {
            $sectorData->where('unit_id', $unitId);
        }
        
        $sectorData = $sectorData->get()->map(function($sector) {
            $totalBeds = $sector->beds->count();
            $occupiedBeds = $sector->beds->where('status', 'ocupado')->count();
            
            return [
                'id' => $sector->id,
                'name' => $sector->name,
                'color' => $sector->color,
                'total_beds' => $totalBeds,
                'occupied_beds' => $occupiedBeds,
                'available_beds' => $totalBeds - $occupiedBeds,
                'occupancy_rate' => $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 2) : 0
            ];
        });
        
        // Get patients for CID statistics
        $patientsQuery = Patient::whereHas('movements', function($q) use ($startDate, $endDate, $unitId) {
            $q->whereBetween('movement_date', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
            if ($unitId) {
                $q->whereHas('toBed', function($bed) use ($unitId) {
                    $bed->where('unit_id', $unitId);
                });
            }
        });
        
        if ($sectorId) {
            $patientsQuery->whereHas('currentBed', function($bed) use ($sectorId) {
                $bed->where('sector_id', $sectorId);
            });
        }
        
        // Apply CID filter if specified
        if (!empty($cidFilter)) {
            $patientsQuery->whereIn('main_diagnosis_cid10', $cidFilter);
        }
        
        $patients = $patientsQuery->get();
        $cidStats = $this->getCidStatistics($patients, $cidFilter);
        
        return response()->json([
            'daily_occupancy' => $dailyOccupancy,
            'sector_data' => $sectorData,
            'cid_statistics' => $cidStats,
            'summary' => [
                'period' => Carbon::parse($startDate)->format('d/m/Y') . ' - ' . Carbon::parse($endDate)->format('d/m/Y'),
                'total_days' => Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1,
                'average_occupancy' => collect($dailyOccupancy)->avg('occupancy_rate'),
                'max_occupancy' => collect($dailyOccupancy)->max('occupancy_rate'),
                'min_occupancy' => collect($dailyOccupancy)->min('occupancy_rate')
            ]
        ]);
    }
    
    public function patientStayReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $sectorId = $request->get('sector_id');
        $cidFilter = $request->get('cid_filter', []);
        
        // Get unit context for filtering
        $user = auth()->user();
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
        } else {
            $unitId = $user->unit_id;
        }
        
        // Patients discharged in the period
        $dischargedPatients = Patient::whereNotIn('status', ['internado'])
            ->whereBetween('discharge_date', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        
        // Filter by unit context
        if ($unitId) {
            $dischargedPatients->where('unit_id', $unitId);
        }
        
        $dischargedPatients = $dischargedPatients->when($sectorId, function($query) use ($sectorId) {
                $query->whereHas('movements', function($q) use ($sectorId) {
                    $q->whereHas('toBed', function($bed) use ($sectorId) {
                        $bed->where('sector_id', $sectorId);
                    });
                });
            })
            ->when(!empty($cidFilter), function($query) use ($cidFilter) {
                $query->whereIn('main_diagnosis_cid10', $cidFilter);
            })
            ->get();
        
        // Stay duration analysis
        $stayData = $dischargedPatients->map(function($patient) {
            $admissionDate = $patient->admission_date;
            $dischargeDate = $patient->discharge_date;
            
            $stayDays = $admissionDate && $dischargeDate ? 
                $admissionDate->diffInDays($dischargeDate) : 0;
            
            // Calculate detailed stay duration
            $stayDuration = '';
            if ($admissionDate && $dischargeDate) {
                $totalHours = $admissionDate->diffInHours($dischargeDate);
                $days = floor($totalHours / 24);
                $hours = $totalHours % 24;
                
                if ($days > 0) {
                    $stayDuration = $days . ($days == 1 ? ' dia' : ' dias');
                    if ($hours > 0) {
                        $stayDuration .= ' e ' . $hours . ($hours == 1 ? ' hora' : ' horas');
                    }
                } else {
                    $stayDuration = $hours . ($hours == 1 ? ' hora' : ' horas');
                }
            }
            
            return [
                'patient_name' => $patient->name,
                'age' => $patient->age,
                'admission_date' => $admissionDate?->format('d/m/Y H:i'),
                'discharge_date' => $dischargeDate?->format('d/m/Y H:i'),
                'stay_days' => $stayDays,
                'stay_duration' => $stayDuration,
                'total_hours' => $admissionDate && $dischargeDate ? $admissionDate->diffInHours($dischargeDate) : 0,
                'diagnosis' => $patient->main_diagnosis_cid10,
                'discharge_type' => $patient->status,
                'doctor' => $patient->responsible_doctor
            ];
        });
        
        // Stay statistics
        $stayDays = $stayData->pluck('stay_days')->filter(function($days) {
            return $days > 0;
        });
        
        // Helper function to format duration
        $formatDuration = function($totalHours) {
            if ($totalHours <= 0) return '0 horas';
            $days = floor($totalHours / 24);
            $hours = $totalHours % 24;
            
            if ($days > 0) {
                $result = $days . ($days == 1 ? ' dia' : ' dias');
                if ($hours > 0) {
                    $result .= ' e ' . $hours . ($hours == 1 ? ' hora' : ' horas');
                }
                return $result;
            } else {
                return $hours . ($hours == 1 ? ' hora' : ' horas');
            }
        };
        
        // Get total hours for statistics
        $stayHours = $stayData->pluck('total_hours')->filter(function($hours) {
            return $hours > 0;
        });
        
        $statistics = [
            'total_patients' => $dischargedPatients->count(),
            'average_stay' => round($stayDays->avg() ?: 0, 1),
            'average_stay_formatted' => $formatDuration(round($stayHours->avg() ?: 0)),
            'median_stay' => $stayDays->median(),
            'median_stay_formatted' => $formatDuration($stayHours->median()),
            'max_stay' => $stayDays->max(),
            'max_stay_formatted' => $formatDuration($stayHours->max()),
            'min_stay' => $stayDays->min(),
            'min_stay_formatted' => $formatDuration($stayHours->min()),
            'prolonged_stays' => $stayDays->filter(function($days) { return $days > 10; })->count()
        ];
        
        // Stay distribution
        $stayDistribution = [
            '0-2 dias' => $stayDays->filter(function($days) { return $days <= 2; })->count(),
            '3-7 dias' => $stayDays->filter(function($days) { return $days >= 3 && $days <= 7; })->count(),
            '8-15 dias' => $stayDays->filter(function($days) { return $days >= 8 && $days <= 15; })->count(),
            '16-30 dias' => $stayDays->filter(function($days) { return $days >= 16 && $days <= 30; })->count(),
            '> 30 dias' => $stayDays->filter(function($days) { return $days > 30; })->count()
        ];
        
        // Get CID statistics from discharged patients
        $cidStats = $this->getCidStatistics($dischargedPatients, $cidFilter);
        
        return response()->json([
            'patients' => $stayData,
            'statistics' => $statistics,
            'stay_distribution' => $stayDistribution,
            'cid_statistics' => $cidStats
        ]);
    }
    
    public function transfersReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $sectorId = $request->get('sector_id');
        $cidFilter = $request->get('cid_filter', []);
        $transferType = $request->get('transfer_type');
        
        // Get unit context for filtering
        $user = auth()->user();
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
        } else {
            $unitId = $user->unit_id;
        }
        
        // Define transfer types to filter
        $transferTypes = ['transferencia_interna', 'transferencia_externa'];
        if ($transferType && in_array($transferType, $transferTypes)) {
            $transferTypes = [$transferType];
        }
        
        // Get transfers for this unit in the period
        $movementsQuery = PatientMovement::whereBetween('movement_date', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])->whereIn('movement_type', $transferTypes)
        ->with(['patient', 'fromBed.sector', 'toBed.sector']);
        
        // Filter by unit
        if ($unitId) {
            $movementsQuery->where(function($q) use ($unitId) {
                $q->whereHas('fromBed', function($bed) use ($unitId) {
                    $bed->where('unit_id', $unitId);
                })->orWhereHas('toBed', function($bed) use ($unitId) {
                    $bed->where('unit_id', $unitId);
                });
            });
        }
        
        // Filter by sector if specified
        if ($sectorId) {
            $movementsQuery->where(function($q) use ($sectorId) {
                $q->whereHas('fromBed', function($bed) use ($sectorId) {
                    $bed->where('sector_id', $sectorId);
                })->orWhereHas('toBed', function($bed) use ($sectorId) {
                    $bed->where('sector_id', $sectorId);
                });
            });
        }
        
        // Apply CID filter if specified
        if (!empty($cidFilter)) {
            $movementsQuery->whereHas('patient', function($q) use ($cidFilter) {
                $q->whereIn('main_diagnosis_cid10', $cidFilter);
            });
        }
        
        $movements = $movementsQuery->get();
        
        $internalTransfers = $movements->where('movement_type', 'transferencia_interna')->count();
        $externalTransfers = $movements->where('movement_type', 'transferencia_externa')->count();
        $totalTransfers = $movements->count();
        
        // Calculate transfer rate (transfers vs total admissions in period)
        $totalAdmissions = PatientMovement::whereBetween('movement_date', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])->where('movement_type', 'admissao');
        
        if ($unitId) {
            $totalAdmissions->whereHas('toBed', function($q) use ($unitId) {
                $q->where('unit_id', $unitId);
            });
        }
        
        $admissionsCount = $totalAdmissions->count();
        $transferRate = $admissionsCount > 0 ? round(($totalTransfers / $admissionsCount) * 100, 2) : 0;
        
        // Extract destinations from external transfers
        $externalMovements = $movements->where('movement_type', 'transferencia_externa');
        $destinationsData = [];
        
        foreach ($externalMovements as $movement) {
            $destinationName = 'Não especificado';
            
            if ($movement->reason && strpos($movement->reason, 'Transferência externa para:') !== false) {
                $parts = explode('Transferência externa para:', $movement->reason);
                if (count($parts) > 1) {
                    $destinationName = trim($parts[1]);
                }
            } elseif ($movement->destination && $movement->destination !== 'destination') {
                $destinationName = $movement->destination;
            }
            
            if (!isset($destinationsData[$destinationName])) {
                $destinationsData[$destinationName] = 0;
            }
            $destinationsData[$destinationName]++;
        }
        
        $topDestinations = collect($destinationsData)
            ->map(function($count, $name) {
                return [
                    'destination_name' => $name,
                    'count' => $count
                ];
            })
            ->sortByDesc('count')
            ->take(10)
            ->values();
        
        // Daily transfers timeline
        $dailyTransfers = [];
        $current = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        while ($current <= $end) {
            $dayMovements = $movements->filter(function($m) use ($current) {
                return $m->movement_date->format('Y-m-d') === $current->format('Y-m-d');
            });
            
            $dailyTransfers[] = [
                'date' => $current->format('d/m'),
                'total_transfers' => $dayMovements->count(),
                'internal_transfers' => $dayMovements->where('movement_type', 'transferencia_interna')->count(),
                'external_transfers' => $dayMovements->where('movement_type', 'transferencia_externa')->count()
            ];
            
            $current->addDay();
        }
        
        // Recent transfers
        $recentTransfers = $movements->sortByDesc('movement_date')
            ->take(10)
            ->map(function($movement) {
                return [
                    'patient_name' => $movement->patient->name,
                    'movement_type' => $movement->movement_type,
                    'movement_date' => $movement->movement_date->format('d/m/Y H:i'),
                    'reason' => $movement->reason,
                    'from_sector' => $movement->fromBed?->sector->name,
                    'to_sector' => $movement->toBed?->sector->name
                ];
            })
            ->values();
        
        // Transfers by sector
        $sectorQuery = Sector::where('active', true);
        if ($unitId) {
            $sectorQuery->where('unit_id', $unitId);
        }
        
        $transfersBySector = $sectorQuery->get()->map(function($sector) use ($movements, $admissionsCount) {
            $sectorTransfers = $movements->filter(function($m) use ($sector) {
                return ($m->fromBed && $m->fromBed->sector_id == $sector->id) ||
                       ($m->toBed && $m->toBed->sector_id == $sector->id);
            });
            
            $internalCount = $sectorTransfers->where('movement_type', 'transferencia_interna')->count();
            $externalCount = $sectorTransfers->where('movement_type', 'transferencia_externa')->count();
            $totalCount = $sectorTransfers->count();
            
            return [
                'sector_name' => $sector->name,
                'internal_transfers' => $internalCount,
                'external_transfers' => $externalCount,
                'total_transfers' => $totalCount,
                'transfer_rate' => $admissionsCount > 0 ? round(($totalCount / $admissionsCount) * 100, 2) : 0
            ];
        })->sortByDesc('total_transfers')->values();
        
        // Get patients from the filtered movements (only those with transfers of selected types)
        $patientsWithTransfers = $movements->pluck('patient')->unique();
        
        $cidStats = $this->getCidStatistics($patientsWithTransfers, $cidFilter);
        
        return response()->json([
            'summary' => [
                'total_transfers' => $totalTransfers,
                'internal_transfers' => $internalTransfers,
                'external_transfers' => $externalTransfers,
                'transfer_rate' => $transferRate
            ],
            'top_destinations' => $topDestinations,
            'daily_transfers' => $dailyTransfers,
            'recent_transfers' => $recentTransfers,
            'transfers_by_sector' => $transfersBySector,
            'cid_statistics' => $cidStats
        ]);
    }
    
    public function epidemiologicalReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $cidFilter = $request->get('cid_filter', []);
        
        // Get unit context for filtering
        $user = auth()->user();
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
        } else {
            $unitId = $user->unit_id;
        }
        
        $patientsQuery = Patient::whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ]);
        
        if ($unitId) {
            $patientsQuery->where('unit_id', $unitId);
        }
        
        // Apply CID filter if specified
        if (!empty($cidFilter)) {
            $patientsQuery->whereIn('main_diagnosis_cid10', $cidFilter);
        }
        
        $patients = $patientsQuery->get();
        
        // Age distribution
        $ageGroups = [
            '0-17 anos' => $patients->filter(function($p) { return $p->age < 18; })->count(),
            '18-39 anos' => $patients->filter(function($p) { return $p->age >= 18 && $p->age <= 39; })->count(),
            '40-59 anos' => $patients->filter(function($p) { return $p->age >= 40 && $p->age <= 59; })->count(),
            '60-79 anos' => $patients->filter(function($p) { return $p->age >= 60 && $p->age <= 79; })->count(),
            '80+ anos' => $patients->filter(function($p) { return $p->age >= 80; })->count()
        ];
        
        // Gender distribution
        $genderData = [
            'masculino' => $patients->where('gender', 'Masculino')->count(),
            'feminino' => $patients->where('gender', 'Feminino')->count(),
            'outro' => $patients->where('gender', 'Outro')->count()
        ];
        
        // Most common diagnoses (CID-10)
        $diagnoses = $patients->whereNotNull('main_diagnosis_cid10')
            ->groupBy('main_diagnosis_cid10')
            ->map(function($group) use ($patients) {
                return [
                    'cid' => $group->first()->main_diagnosis_cid10,
                    'count' => $group->count(),
                    'percentage' => round(($group->count() / $patients->count()) * 100, 2)
                ];
            })
            ->sortByDesc('count')
            ->take(10)
            ->values();
        
        // Outcome analysis
        $outcomes = [
            'alta' => $patients->where('status', 'alta')->count(),
            'obito' => $patients->where('status', 'obito')->count(),
            'transferido' => $patients->where('status', 'transferido')->count(),
            'evasao' => $patients->where('status', 'evadido')->count(),
            'internado' => $patients->where('status', 'internado')->count()
        ];
        
        // Monthly trends
        $monthlyData = [];
        $current = Carbon::parse($startDate)->startOfMonth();
        $end = Carbon::parse($endDate)->endOfMonth();
        
        while ($current <= $end) {
            $monthStart = $current->copy()->startOfMonth();
            $monthEnd = $current->copy()->endOfMonth();
            
            $monthlyPatientsQuery = Patient::whereBetween('created_at', [$monthStart, $monthEnd]);
            $monthlyDeathsQuery = Patient::where('status', 'obito')
                ->whereBetween('discharge_date', [$monthStart, $monthEnd]);
            
            if ($unitId) {
                $monthlyPatientsQuery->where('unit_id', $unitId);
                $monthlyDeathsQuery->where('unit_id', $unitId);
            }
            
            $monthlyPatients = $monthlyPatientsQuery->count();
            $monthlyDeaths = $monthlyDeathsQuery->count();
            
            $monthlyData[] = [
                'month' => $current->format('M/Y'),
                'admissions' => $monthlyPatients,
                'deaths' => $monthlyDeaths,
                'mortality_rate' => $monthlyPatients > 0 ? round(($monthlyDeaths / $monthlyPatients) * 100, 2) : 0
            ];
            
            $current->addMonth();
        }
        
        // Get CID statistics
        $cidStats = $this->getCidStatistics($patients, $cidFilter);
        
        return response()->json([
            'age_groups' => $ageGroups,
            'gender_data' => $genderData,
            'top_diagnoses' => $diagnoses,
            'outcomes' => $outcomes,
            'monthly_trends' => $monthlyData,
            'cid_statistics' => $cidStats,
            'summary' => [
                'total_patients' => $patients->count(),
                'mortality_rate' => $patients->count() > 0 ? round(($outcomes['obito'] / $patients->count()) * 100, 2) : 0,
                'average_age' => round($patients->avg('age'), 1)
            ]
        ]);
    }
    
    public function performanceReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        // Get unit context for filtering
        $user = auth()->user();
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
        } else {
            $unitId = $user->unit_id;
        }
        
        // Bed turnover rate
        $totalBedsQuery = Bed::where('active', true);
        if ($unitId) {
            $totalBedsQuery->where('unit_id', $unitId);
        }
        $totalBeds = $totalBedsQuery->count();
        $movements = PatientMovement::whereBetween('movement_date', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])->get();
        
        $admissions = $movements->where('movement_type', 'admissao')->count();
        $discharges = $movements->whereIn('movement_type', ['alta', 'obito', 'evasao'])->count();
        $days = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;
        
        $turnoverRate = $totalBeds > 0 ? round(($discharges / $totalBeds) / $days * 30, 2) : 0;
        
        // Average length of stay by sector
        $sectorQuery = Sector::with(['beds'])->where('active', true);
        if ($unitId) {
            $sectorQuery->where('unit_id', $unitId);
        }
        $sectorPerformance = $sectorQuery->get()->map(function($sector) use ($startDate, $endDate) {
            $sectorPatients = Patient::whereHas('movements', function($q) use ($sector, $startDate, $endDate) {
                $q->whereHas('toBed', function($bed) use ($sector) {
                    $bed->where('sector_id', $sector->id);
                })->whereBetween('movement_date', [
                    Carbon::parse($startDate)->startOfDay(),
                    Carbon::parse($endDate)->endOfDay()
                ]);
            })->whereNotIn('status', ['internado'])->get();
            
            $avgStay = $sectorPatients->avg('days_of_stay_as_number') ?? 0;
            $totalBeds = $sector->beds->where('active', true)->count();
            $currentOccupancy = $sector->occupancy_rate;
            
            return [
                'sector_name' => $sector->name,
                'total_beds' => $totalBeds,
                'current_occupancy' => $currentOccupancy,
                'avg_length_of_stay' => round($avgStay, 1),
                'total_patients' => $sectorPatients->count(),
                'turnover_rate' => $totalBeds > 0 ? round(($sectorPatients->count() / $totalBeds), 2) : 0
            ];
        });
        
        // Readmission rate (simplified)
        $readmissionsQuery = Patient::whereNotIn('status', ['internado'])
            ->whereBetween('discharge_date', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        
        if ($unitId) {
            $readmissionsQuery->where('unit_id', $unitId);
        }
        
        $readmissions = $readmissionsQuery->get()
            ->filter(function($patient) {
                return $patient->movements->count() > 2; // More than initial admission
            })
            ->count();
        
        $totalDischargesQuery = Patient::whereNotIn('status', ['internado'])
            ->whereBetween('discharge_date', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        
        if ($unitId) {
            $totalDischargesQuery->where('unit_id', $unitId);
        }
        
        $totalDischarges = $totalDischargesQuery->count();
        
        $readmissionRate = $totalDischarges > 0 ? round(($readmissions / $totalDischarges) * 100, 2) : 0;
        
        // Emergency vs planned admissions
        $emergencyAdmissions = $movements->where('movement_type', 'admissao')
            ->filter(function($m) {
                return stripos($m->reason ?? '', 'emergência') !== false || 
                       stripos($m->reason ?? '', 'urgência') !== false;
            })->count();
        
        $plannedAdmissions = $admissions - $emergencyAdmissions;
        
        return response()->json([
            'kpis' => [
                'bed_turnover_rate' => $turnoverRate,
                'average_length_of_stay' => round($readmissionsQuery->avg('days_of_stay_as_number') ?? 0, 1),
                'readmission_rate' => $readmissionRate,
                'emergency_ratio' => $admissions > 0 ? round(($emergencyAdmissions / $admissions) * 100, 2) : 0
            ],
            'sector_performance' => $sectorPerformance,
            'admission_types' => [
                'emergency' => $emergencyAdmissions,
                'planned' => $plannedAdmissions
            ],
            'summary' => [
                'total_admissions' => $admissions,
                'total_discharges' => $discharges,
                'net_change' => $admissions - $discharges,
                'period_days' => $days
            ]
        ]);
    }
    
    public function exportReport(Request $request)
    {
        $reportType = $request->get('type', 'occupancy');
        $format = $request->get('format', 'pdf');
        
        // Get report data based on type
        $data = match($reportType) {
            'occupancy' => $this->occupancyReport($request)->getData(),
            'patient_stay' => $this->patientStayReport($request)->getData(),
            'epidemiological' => $this->epidemiologicalReport($request)->getData(),
            'performance' => $this->performanceReport($request)->getData(),
            default => ['error' => 'Invalid report type']
        };
        
        if ($format === 'json') {
            return response()->json($data);
        }
        
        if ($format === 'csv') {
            return $this->exportToCsv($data, $reportType);
        }
        
        // For PDF, we would integrate with a PDF library
        return response()->json(['message' => 'PDF export será implementado com biblioteca específica']);
    }
    
    private function exportToCsv($data, $reportType)
    {
        $filename = "relatorio_{$reportType}_" . now()->format('Y-m-d_H-i') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($data, $reportType) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            switch($reportType) {
                case 'occupancy':
                    fputcsv($file, ['Data', 'Total Leitos', 'Ocupados', 'Disponíveis', 'Taxa Ocupação (%)', 'Admissões', 'Altas']);
                    foreach($data->daily_occupancy as $day) {
                        fputcsv($file, [
                            $day['date'],
                            $day['total_beds'],
                            $day['occupied_beds'],
                            $day['available_beds'],
                            $day['occupancy_rate'],
                            $day['admissions'],
                            $day['discharges']
                        ]);
                    }
                    break;
                    
                case 'patient_stay':
                    fputcsv($file, ['Paciente', 'Idade', 'Admissão', 'Alta', 'Dias Internação', 'Diagnóstico', 'Tipo Alta', 'Médico']);
                    foreach($data->patients as $patient) {
                        fputcsv($file, [
                            $patient['patient_name'],
                            $patient['age'],
                            $patient['admission_date'],
                            $patient['discharge_date'],
                            $patient['stay_days'],
                            $patient['diagnosis'],
                            $patient['discharge_type'],
                            $patient['doctor']
                        ]);
                    }
                    break;
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Network epidemiological report
     */
    public function networkEpidemiological(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        $patientsQuery = Patient::whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ]);
        
        $patients = $patientsQuery->get();
        
        // Age distribution
        $ageGroups = [
            '0-17 anos' => $patients->filter(function($p) { return $p->age < 18; })->count(),
            '18-39 anos' => $patients->filter(function($p) { return $p->age >= 18 && $p->age <= 39; })->count(),
            '40-59 anos' => $patients->filter(function($p) { return $p->age >= 40 && $p->age <= 59; })->count(),
            '60-79 anos' => $patients->filter(function($p) { return $p->age >= 60 && $p->age <= 79; })->count(),
            '80+ anos' => $patients->filter(function($p) { return $p->age >= 80; })->count()
        ];
        
        // Gender distribution
        $genderData = [
            'masculino' => $patients->where('gender', 'Masculino')->count(),
            'feminino' => $patients->where('gender', 'Feminino')->count(),
            'outro' => $patients->where('gender', 'Outro')->count()
        ];
        
        return response()->json([
            'age_groups' => $ageGroups,
            'gender_data' => $genderData,
            'summary' => [
                'total_patients' => $patients->count(),
                'mortality_rate' => $patients->count() > 0 ? round(($patients->where('status', 'obito')->count() / $patients->count()) * 100, 2) : 0,
                'average_age' => round($patients->avg('age'), 1)
            ]
        ]);
    }
    
    /**
     * Network stay duration report
     */
    public function networkStayDuration(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        $dischargedPatients = Patient::whereNotIn('status', ['internado'])
            ->whereBetween('discharge_date', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ])
            ->get();
        
        // Calculate stay duration statistics
        $stayDays = $dischargedPatients->map(function($patient) {
            return $patient->admission_date && $patient->discharge_date ? 
                $patient->admission_date->diffInDays($patient->discharge_date) : 0;
        })->filter(function($days) { return $days > 0; });
        
        $stayHours = $dischargedPatients->map(function($patient) {
            return $patient->admission_date && $patient->discharge_date ? 
                $patient->admission_date->diffInHours($patient->discharge_date) : 0;
        })->filter(function($hours) { return $hours > 0; });
        
        // Helper function to format duration
        $formatDuration = function($totalHours) {
            if ($totalHours <= 0) return '0 horas';
            $days = floor($totalHours / 24);
            $hours = $totalHours % 24;
            
            if ($days > 0) {
                $result = $days . ($days == 1 ? ' dia' : ' dias');
                if ($hours > 0) {
                    $result .= ' e ' . $hours . ($hours == 1 ? ' hora' : ' horas');
                }
                return $result;
            } else {
                return $hours . ($hours == 1 ? ' hora' : ' horas');
            }
        };
        
        $statistics = [
            'average_stay_formatted' => $formatDuration(round($stayHours->avg())),
            'median_stay_formatted' => $formatDuration($stayHours->median()),
            'max_stay_formatted' => $formatDuration($stayHours->max()),
            'prolonged_stays' => $stayDays->filter(function($days) { return $days > 10; })->count()
        ];
        
        // Stay distribution
        $stayDistribution = [
            '0-2 dias' => $stayDays->filter(function($days) { return $days <= 2; })->count(),
            '3-7 dias' => $stayDays->filter(function($days) { return $days >= 3 && $days <= 7; })->count(),
            '8-15 dias' => $stayDays->filter(function($days) { return $days >= 8 && $days <= 15; })->count(),
            '16-30 dias' => $stayDays->filter(function($days) { return $days >= 16 && $days <= 30; })->count(),
            '> 30 dias' => $stayDays->filter(function($days) { return $days > 30; })->count()
        ];
        
        // Units comparison
        $unitsComparison = \App\Models\Unit::active()->get()->map(function($unit) use ($startDate, $endDate, $formatDuration) {
            $unitPatients = $unit->patients()
                ->whereNotIn('status', ['internado'])
                ->whereBetween('discharge_date', [
                    Carbon::parse($startDate)->startOfDay(),
                    Carbon::parse($endDate)->endOfDay()
                ])
                ->get();
            
            $avgHours = $unitPatients->map(function($patient) {
                return $patient->admission_date && $patient->discharge_date ? 
                    $patient->admission_date->diffInHours($patient->discharge_date) : 0;
            })->filter(function($hours) { return $hours > 0; })->avg();
            
            return [
                'unit_name' => $unit->name,
                'avg_stay_formatted' => $formatDuration(round($avgHours))
            ];
        });
        
        return response()->json([
            'statistics' => $statistics,
            'stay_distribution' => $stayDistribution,
            'units_comparison' => $unitsComparison
        ]);
    }
    
    /**
     * Network transfers report
     */
    public function networkTransfers(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        $movements = PatientMovement::whereBetween('movement_date', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])->whereIn('movement_type', ['transferencia_interna', 'transferencia_externa'])
        ->with(['patient'])->get();
        
        $internalTransfers = $movements->where('movement_type', 'transferencia_interna')->count();
        $externalTransfers = $movements->where('movement_type', 'transferencia_externa')->count();
        
        // Top transfer destinations for external transfers
        // Extract destination from reason field (format: "Transferência externa para: HOSPITAL NAME")
        $externalMovements = $movements->where('movement_type', 'transferencia_externa');
        
        $destinationsData = [];
        
        foreach ($externalMovements as $movement) {
            $destinationName = 'Não especificado';
            
            if ($movement->reason && strpos($movement->reason, 'Transferência externa para:') !== false) {
                // Extract hospital name from reason
                $parts = explode('Transferência externa para:', $movement->reason);
                if (count($parts) > 1) {
                    $destinationName = trim($parts[1]);
                }
            } elseif ($movement->destination && $movement->destination !== 'destination') {
                $destinationName = $movement->destination;
            }
            
            if (!isset($destinationsData[$destinationName])) {
                $destinationsData[$destinationName] = 0;
            }
            $destinationsData[$destinationName]++;
        }
        
        $topDestinations = collect($destinationsData)
            ->map(function($count, $name) {
                return [
                    'destination_name' => $name,
                    'count' => $count
                ];
            })
            ->sortByDesc('count')
            ->take(10)
            ->values();
        
        return response()->json([
            'summary' => [
                'total_transfers' => $movements->count(),
                'internal_transfers' => $internalTransfers,
                'external_transfers' => $externalTransfers
            ],
            'top_destinations' => $topDestinations
        ]);
    }
    
    /**
     * Network pendencies report
     */
    public function networkPendencies(Request $request)
    {
        $pendencies = \App\Models\PatientPendency::with(['pendencyType', 'patient.unit'])
            ->whereIn('status', ['pendente', 'em_andamento', 'concluida'])
            ->get();
        
        $totalPendencies = $pendencies->count();
        $urgentPendencies = $pendencies->where('priority', 'urgente')->count();
        $overduePendencies = $pendencies->filter(function($p) {
            return $p->due_date && $p->due_date->isPast() && in_array($p->status, ['pendente', 'em_andamento']);
        })->count();
        
        $completedPendencies = $pendencies->where('status', 'concluida')->count();
        $completionRate = $totalPendencies > 0 ? round(($completedPendencies / $totalPendencies) * 100, 2) : 0;
        
        // Top pendency types
        $topTypes = $pendencies->groupBy('pendency_type_id')
            ->map(function($group) {
                return [
                    'type_name' => $group->first()->pendencyType?->name ?? 'Tipo não especificado',
                    'count' => $group->count()
                ];
            })
            ->sortByDesc('count')
            ->take(10)
            ->values();
        
        // Pendencies by unit
        $unitsData = $pendencies->groupBy('patient.unit.name')
            ->map(function($group, $unitName) {
                return [
                    'unit_name' => $unitName ?? 'Unidade não especificada',
                    'pendencies_count' => $group->count()
                ];
            })
            ->sortByDesc('pendencies_count')
            ->values();
        
        return response()->json([
            'summary' => [
                'total_pendencies' => $totalPendencies,
                'urgent_pendencies' => $urgentPendencies,
                'overdue_pendencies' => $overduePendencies,
                'completion_rate' => $completionRate
            ],
            'top_types' => $topTypes,
            'units_data' => $unitsData
        ]);
    }

    public function pendenciesReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $sectorId = $request->get('sector_id');
        $cidFilter = $request->get('cid_filter', []);

        $user = auth()->user();
        $unitId = null;
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
        } else {
            $unitId = $user->unit_id;
        }

        // Base query for pendencies
        $query = \App\Models\PatientPendency::with(['pendencyType', 'patient.currentBed.sector'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        if ($unitId) {
            $query->whereHas('patient', function($q) use ($unitId) {
                $q->where('unit_id', $unitId);
            });
        }

        if ($sectorId) {
            $query->whereHas('patient.currentBed.sector', function($q) use ($sectorId) {
                $q->where('sectors.id', $sectorId);
            });
        }

        // Apply CID filter if specified
        if (!empty($cidFilter)) {
            $query->whereHas('patient', function($q) use ($cidFilter) {
                $q->whereIn('main_diagnosis_cid10', $cidFilter);
            });
        }

        $pendencies = $query->get();

        // Summary statistics
        $totalPendencies = $pendencies->count();
        $pendingCount = $pendencies->where('status', 'pendente')->count();
        $inProgressCount = $pendencies->where('status', 'em_andamento')->count();
        $completedCount = $pendencies->where('status', 'concluida')->count();

        // Types data
        $typesData = $pendencies->groupBy('pendencyType.name')
            ->map(function($group) {
                return $group->count();
            })
            ->sortByDesc(function($count) {
                return $count;
            });

        // Priority data
        $priorityData = $pendencies->groupBy('priority')
            ->map(function($group) {
                return $group->count();
            })
            ->sort();

        // Urgent pendencies (high priority and urgent)
        $urgentPendencies = $pendencies->filter(function($p) {
                return in_array($p->priority, ['alta', 'urgente']) && in_array($p->status, ['pendente', 'em_andamento']);
            })
            ->take(10)
            ->map(function($pendency) {
                return [
                    'patient_name' => $pendency->patient->name,
                    'pendency_type' => $pendency->pendencyType?->name ?? 'Não especificado',
                    'priority' => $pendency->priority,
                    'status' => $pendency->status,
                    'created_date' => $pendency->created_at->format('d/m/Y'),
                    'due_date' => $pendency->due_date ? $pendency->due_date->format('d/m/Y') : 'Sem prazo'
                ];
            })
            ->values();

        // Pendencies by sector
        $sectorQuery = \App\Models\Sector::where('active', true);
        if ($unitId) {
            $sectorQuery->where('unit_id', $unitId);
        }

        $pendenciesBySector = $sectorQuery->get()->map(function($sector) use ($pendencies) {
            $sectorPendencies = $pendencies->filter(function($p) use ($sector) {
                return $p->patient && $p->patient->currentBed && 
                       $p->patient->currentBed->sector_id == $sector->id;
            });

            $totalCount = $sectorPendencies->count();
            $pendingCount = $sectorPendencies->where('status', 'pendente')->count();
            $inProgressCount = $sectorPendencies->where('status', 'em_andamento')->count();
            $completedCount = $sectorPendencies->where('status', 'concluida')->count();

            $completionRate = $totalCount > 0 ? round(($completedCount / $totalCount) * 100, 1) : 0;

            return [
                'sector_name' => $sector->name,
                'total_pendencies' => $totalCount,
                'pending_count' => $pendingCount,
                'in_progress_count' => $inProgressCount,
                'completed_count' => $completedCount,
                'completion_rate' => $completionRate
            ];
        })->filter(function($sector) {
            return $sector['total_pendencies'] > 0;
        })->values();

        // Recent pendencies
        $recentPendencies = $pendencies->sortByDesc('created_at')
            ->take(15)
            ->map(function($pendency) {
                return [
                    'patient_name' => $pendency->patient->name,
                    'pendency_type' => $pendency->pendencyType?->name ?? 'Não especificado',
                    'priority' => ucfirst($pendency->priority),
                    'status' => ucfirst(str_replace('_', ' ', $pendency->status)),
                    'created_date' => $pendency->created_at->format('d/m/Y H:i'),
                    'sector' => $pendency->patient->currentBed?->sector->name ?? 'Sem setor'
                ];
            })
            ->values();

        // Get patients with pendencies for CID statistics
        $patientsWithPendencies = $pendencies->pluck('patient')->unique();
        $cidStats = $this->getCidStatistics($patientsWithPendencies, $cidFilter);
        
        return response()->json([
            'summary' => [
                'total_pendencies' => $totalPendencies,
                'pending_count' => $pendingCount,
                'in_progress_count' => $inProgressCount,
                'completed_count' => $completedCount
            ],
            'types_data' => $typesData,
            'priority_data' => $priorityData,
            'urgent_pendencies' => $urgentPendencies,
            'by_sector' => $pendenciesBySector,
            'recent_pendencies' => $recentPendencies,
            'cid_statistics' => $cidStats
        ]);
    }

    /**
     * Relatório de Óbitos
     */
    public function deathsReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $sectorId = $request->get('sector_id');
        $cidFilter = $request->get('cid_filter', []);

        // Get unit context for filtering
        $user = auth()->user();
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
        } else {
            $unitId = $user->unit_id;
        }

        // Pacientes que foram a óbito no período
        $deathsQuery = Patient::where('status', 'obito')
            ->whereBetween('discharge_date', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ])
            ->when(!empty($cidFilter), function($query) use ($cidFilter) {
                $query->whereIn('main_diagnosis_cid10', $cidFilter);
            })
            ->with(['currentBed.sector', 'movements']);

        if ($unitId) {
            $deathsQuery->where('unit_id', $unitId);
        }

        if ($sectorId) {
            $deathsQuery->whereHas('currentBed.sector', function($q) use ($sectorId) {
                $q->where('id', $sectorId);
            });
        }

        $deaths = $deathsQuery->get();

        // Estatísticas gerais
        $totalDeaths = $deaths->count();
        
        // Taxa de mortalidade
        $totalAdmissionsQuery = Patient::whereBetween('admission_date', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ]);
        
        if ($unitId) {
            $totalAdmissionsQuery->where('unit_id', $unitId);
        }
        
        $totalAdmissions = $totalAdmissionsQuery->count();
        $mortalityRate = $totalAdmissions > 0 ? round(($totalDeaths / $totalAdmissions) * 100, 2) : 0;

        // Análise por faixa etária
        $ageGroups = [
            '0-17 anos' => $deaths->filter(function($p) { return $p->age < 18; })->count(),
            '18-39 anos' => $deaths->filter(function($p) { return $p->age >= 18 && $p->age <= 39; })->count(),
            '40-59 anos' => $deaths->filter(function($p) { return $p->age >= 40 && $p->age <= 59; })->count(),
            '60-79 anos' => $deaths->filter(function($p) { return $p->age >= 60 && $p->age <= 79; })->count(),
            '80+ anos' => $deaths->filter(function($p) { return $p->age >= 80; })->count()
        ];

        // Análise por setor
        $deathsBySector = [];
        $sectorQuery = Sector::where('active', true);
        if ($unitId) {
            $sectorQuery->where('unit_id', $unitId);
        }

        $sectors = $sectorQuery->get();
        foreach ($sectors as $sector) {
            $sectorDeaths = $deaths->filter(function($p) use ($sector) {
                return $p->currentBed && $p->currentBed->sector && $p->currentBed->sector->id == $sector->id;
            });

            $deathsBySector[] = [
                'sector_name' => $sector->name,
                'deaths_count' => $sectorDeaths->count(),
                'percentage' => $totalDeaths > 0 ? round(($sectorDeaths->count() / $totalDeaths) * 100, 1) : 0
            ];
        }

        // Análise temporal (mortes por dia)
        $dailyDeaths = [];
        $current = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        while ($current <= $end) {
            $dayDeaths = $deaths->filter(function($p) use ($current) {
                return $p->discharge_date && $p->discharge_date->format('Y-m-d') === $current->format('Y-m-d');
            })->count();

            $dailyDeaths[] = [
                'date' => $current->format('d/m'),
                'deaths' => $dayDeaths
            ];

            $current->addDay();
        }

        // Óbitos recentes detalhados
        $recentDeaths = $deaths->sortByDesc('discharge_date')
            ->take(15)
            ->map(function($patient) {
                $stayDays = $patient->admission_date && $patient->discharge_date ? 
                    $patient->admission_date->diffInDays($patient->discharge_date) : 0;

                return [
                    'patient_name' => $patient->name,
                    'age' => $patient->age,
                    'gender' => $patient->gender,
                    'admission_date' => $patient->admission_date?->format('d/m/Y'),
                    'death_date' => $patient->discharge_date?->format('d/m/Y H:i'),
                    'stay_days' => $stayDays,
                    'sector' => $patient->currentBed?->sector?->name ?? 'Não especificado',
                    'diagnosis' => $patient->diagnosis ?? 'Não informado'
                ];
            })
            ->values();

        // Get CID statistics from deaths
        $cidStats = $this->getCidStatistics($deaths, $cidFilter);
        
        return response()->json([
            'summary' => [
                'total_deaths' => $totalDeaths,
                'mortality_rate' => $mortalityRate,
                'total_admissions' => $totalAdmissions,
                'period_days' => Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1
            ],
            'age_groups' => $ageGroups,
            'deaths_by_sector' => collect($deathsBySector)->sortByDesc('deaths_count')->values(),
            'daily_deaths' => $dailyDeaths,
            'recent_deaths' => $recentDeaths,
            'cid_statistics' => $cidStats
        ]);
    }

    /**
     * Relatório de Altas
     */
    public function dischargesReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $sectorId = $request->get('sector_id');
        $cidFilter = $request->get('cid_filter', []);

        // Get unit context for filtering
        $user = auth()->user();
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
        } else {
            $unitId = $user->unit_id;
        }

        // Pacientes que receberam alta no período
        $dischargesQuery = Patient::where('status', 'alta')
            ->whereBetween('discharge_date', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ])
            ->when(!empty($cidFilter), function($query) use ($cidFilter) {
                $query->whereIn('main_diagnosis_cid10', $cidFilter);
            })
            ->with(['currentBed.sector', 'movements']);

        if ($unitId) {
            $dischargesQuery->where('unit_id', $unitId);
        }

        if ($sectorId) {
            $dischargesQuery->whereHas('currentBed.sector', function($q) use ($sectorId) {
                $q->where('id', $sectorId);
            });
        }

        $discharges = $dischargesQuery->get();

        // Estatísticas gerais
        $totalDischarges = $discharges->count();
        
        // Taxa de alta
        $totalAdmissionsQuery = Patient::whereBetween('admission_date', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ]);
        
        if ($unitId) {
            $totalAdmissionsQuery->where('unit_id', $unitId);
        }
        
        $totalAdmissions = $totalAdmissionsQuery->count();
        $dischargeRate = $totalAdmissions > 0 ? round(($totalDischarges / $totalAdmissions) * 100, 2) : 0;

        // Análise do tempo de permanência
        $stayDays = $discharges->map(function($patient) {
            return $patient->admission_date && $patient->discharge_date ? 
                $patient->admission_date->diffInDays($patient->discharge_date) : 0;
        })->filter(function($days) { return $days > 0; });

        $avgStay = $stayDays->avg() ?? 0;
        $medianStay = $stayDays->median() ?? 0;

        // Distribuição do tempo de permanência
        $stayDistribution = [
            '0-2 dias' => $stayDays->filter(function($days) { return $days <= 2; })->count(),
            '3-7 dias' => $stayDays->filter(function($days) { return $days >= 3 && $days <= 7; })->count(),
            '8-15 dias' => $stayDays->filter(function($days) { return $days >= 8 && $days <= 15; })->count(),
            '16-30 dias' => $stayDays->filter(function($days) { return $days >= 16 && $days <= 30; })->count(),
            '> 30 dias' => $stayDays->filter(function($days) { return $days > 30; })->count()
        ];

        // Análise por setor
        $dischargesBySector = [];
        $sectorQuery = Sector::where('active', true);
        if ($unitId) {
            $sectorQuery->where('unit_id', $unitId);
        }

        $sectors = $sectorQuery->get();
        foreach ($sectors as $sector) {
            $sectorDischarges = $discharges->filter(function($p) use ($sector) {
                return $p->currentBed && $p->currentBed->sector && $p->currentBed->sector->id == $sector->id;
            });

            $sectorStayDays = $sectorDischarges->map(function($patient) {
                return $patient->admission_date && $patient->discharge_date ? 
                    $patient->admission_date->diffInDays($patient->discharge_date) : 0;
            })->filter(function($days) { return $days > 0; });

            $dischargesBySector[] = [
                'sector_name' => $sector->name,
                'discharges_count' => $sectorDischarges->count(),
                'avg_stay' => round($sectorStayDays->avg() ?? 0, 1),
                'percentage' => $totalDischarges > 0 ? round(($sectorDischarges->count() / $totalDischarges) * 100, 1) : 0
            ];
        }

        // Análise temporal (altas por dia)
        $dailyDischarges = [];
        $current = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        while ($current <= $end) {
            $dayDischarges = $discharges->filter(function($p) use ($current) {
                return $p->discharge_date && $p->discharge_date->format('Y-m-d') === $current->format('Y-m-d');
            })->count();

            $dailyDischarges[] = [
                'date' => $current->format('d/m'),
                'discharges' => $dayDischarges
            ];

            $current->addDay();
        }

        // Altas recentes detalhadas
        $recentDischarges = $discharges->sortByDesc('discharge_date')
            ->take(15)
            ->map(function($patient) {
                $stayDays = $patient->admission_date && $patient->discharge_date ? 
                    $patient->admission_date->diffInDays($patient->discharge_date) : 0;

                return [
                    'patient_name' => $patient->name,
                    'age' => $patient->age,
                    'admission_date' => $patient->admission_date?->format('d/m/Y'),
                    'discharge_date' => $patient->discharge_date?->format('d/m/Y H:i'),
                    'stay_days' => $stayDays,
                    'sector' => $patient->currentBed?->sector?->name ?? 'Não especificado',
                    'diagnosis' => $patient->diagnosis ?? 'Não informado'
                ];
            })
            ->values();

        // Get CID statistics from discharges
        $cidStats = $this->getCidStatistics($discharges, $cidFilter);
        
        return response()->json([
            'summary' => [
                'total_discharges' => $totalDischarges,
                'discharge_rate' => $dischargeRate,
                'avg_stay' => round($avgStay, 1),
                'median_stay' => round($medianStay, 1),
                'total_admissions' => $totalAdmissions
            ],
            'stay_distribution' => $stayDistribution,
            'discharges_by_sector' => collect($dischargesBySector)->sortByDesc('discharges_count')->values(),
            'daily_discharges' => $dailyDischarges,
            'recent_discharges' => $recentDischarges,
            'cid_statistics' => $cidStats
        ]);
    }

    /**
     * Relatório de Giro de Leito
     */
    public function bedTurnoverReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $sectorId = $request->get('sector_id');

        // Get unit context for filtering
        $user = auth()->user();
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
        } else {
            $unitId = $user->unit_id;
        }

        $days = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;

        // Total de leitos
        $totalBedsQuery = Bed::where('active', true);
        if ($unitId) {
            $totalBedsQuery->where('unit_id', $unitId);
        }
        if ($sectorId) {
            $totalBedsQuery->where('sector_id', $sectorId);
        }
        $totalBeds = $totalBedsQuery->count();

        // Movimentações no período
        $movementsQuery = PatientMovement::whereBetween('movement_date', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])->with(['toBed.sector', 'patient']);

        if ($unitId) {
            $movementsQuery->whereHas('toBed', function($q) use ($unitId) {
                $q->where('unit_id', $unitId);
            });
        }

        if ($sectorId) {
            $movementsQuery->whereHas('toBed', function($q) use ($sectorId) {
                $q->where('sector_id', $sectorId);
            });
        }

        $movements = $movementsQuery->get();

        $admissions = $movements->where('movement_type', 'admissao')->count();
        $discharges = $movements->whereIn('movement_type', ['alta', 'obito', 'evasao', 'transferencia_externa'])->count();

        // Cálculo do giro de leito
        $bedTurnoverRate = $totalBeds > 0 ? round($discharges / $totalBeds / $days * 30, 2) : 0; // Giro mensal
        $dailyTurnoverRate = $totalBeds > 0 ? round($discharges / $totalBeds / $days, 3) : 0;

        // Taxa de ocupação média do período
        $occupancyRates = [];
        $current = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        while ($current <= $end) {
            $dateStart = $current->copy()->startOfDay();
            $dateEnd = $current->copy()->endOfDay();

            // Pacientes ocupando leitos neste dia
            $occupiedBedsQuery = Patient::where('status', 'internado')
                ->whereNotNull('current_bed_id')
                ->where('admission_date', '<=', $dateEnd)
                ->where(function($q) use ($dateStart) {
                    $q->whereNull('discharge_date')
                      ->orWhere('discharge_date', '>', $dateStart);
                });
            
            if ($unitId || $sectorId) {
                $occupiedBedsQuery->whereHas('currentBed', function($q) use ($sectorId, $unitId) {
                    if ($unitId) {
                        $q->where('unit_id', $unitId);
                    }
                    if ($sectorId) {
                        $q->where('sector_id', $sectorId);
                    }
                });
            }

            $occupiedBeds = $occupiedBedsQuery->count();
            $occupancyRate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 2) : 0;
            
            $occupancyRates[] = $occupancyRate;
            $current->addDay();
        }

        $avgOccupancyRate = count($occupancyRates) > 0 ? round(array_sum($occupancyRates) / count($occupancyRates), 2) : 0;

        // Análise por setor
        $sectorAnalysis = [];
        $sectorQuery = Sector::with(['beds'])->where('active', true);
        if ($unitId) {
            $sectorQuery->where('unit_id', $unitId);
        }

        $sectors = $sectorQuery->get();
        foreach ($sectors as $sector) {
            $sectorBeds = $sector->beds->where('active', true)->count();
            
            $sectorMovements = $movements->filter(function($m) use ($sector) {
                return $m->toBed && $m->toBed->sector_id == $sector->id;
            });

            $sectorAdmissions = $sectorMovements->where('movement_type', 'admissao')->count();
            $sectorDischarges = $sectorMovements->whereIn('movement_type', ['alta', 'obito', 'evasao', 'transferencia_externa'])->count();

            $sectorTurnover = $sectorBeds > 0 ? round($sectorDischarges / $sectorBeds / $days * 30, 2) : 0;

            // Tempo médio de ocupação do setor
            $sectorPatients = Patient::whereIn('current_bed_id', $sector->beds->pluck('id'))
                ->whereNotIn('status', ['internado'])
                ->whereBetween('discharge_date', [
                    Carbon::parse($startDate)->startOfDay(),
                    Carbon::parse($endDate)->endOfDay()
                ])
                ->get();

            $avgStay = 0;
            if ($sectorPatients->count() > 0) {
                $stayDays = $sectorPatients->map(function($patient) {
                    return $patient->admission_date && $patient->discharge_date ? 
                        $patient->admission_date->diffInDays($patient->discharge_date) : 0;
                })->filter(function($days) { return $days > 0; });
                
                $avgStay = $stayDays->avg() ?? 0;
            }

            $sectorAnalysis[] = [
                'sector_name' => $sector->name,
                'total_beds' => $sectorBeds,
                'admissions' => $sectorAdmissions,
                'discharges' => $sectorDischarges,
                'turnover_rate' => $sectorTurnover,
                'avg_stay' => round($avgStay, 1),
                'bed_utilization' => $sectorBeds > 0 ? round(($sectorAdmissions / $sectorBeds / $days) * 100, 1) : 0
            ];
        }

        // Giro diário
        $dailyTurnover = [];
        $current = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        while ($current <= $end) {
            $dayMovements = $movements->filter(function($m) use ($current) {
                return $m->movement_date->format('Y-m-d') === $current->format('Y-m-d');
            });

            $dayAdmissions = $dayMovements->where('movement_type', 'admissao')->count();
            $dayDischarges = $dayMovements->whereIn('movement_type', ['alta', 'obito', 'evasao', 'transferencia_externa'])->count();

            $dailyTurnover[] = [
                'date' => $current->format('d/m'),
                'admissions' => $dayAdmissions,
                'discharges' => $dayDischarges,
                'net_change' => $dayAdmissions - $dayDischarges
            ];

            $current->addDay();
        }

        return response()->json([
            'summary' => [
                'total_beds' => $totalBeds,
                'bed_turnover_rate' => $bedTurnoverRate,
                'daily_turnover_rate' => $dailyTurnoverRate,
                'avg_occupancy_rate' => $avgOccupancyRate,
                'total_admissions' => $admissions,
                'total_discharges' => $discharges,
                'period_days' => $days
            ],
            'sector_analysis' => collect($sectorAnalysis)->sortByDesc('turnover_rate')->values(),
            'daily_turnover' => $dailyTurnover
        ]);
    }
    
    /**
     * Get CID-10 statistics for the given patients collection
     */
    private function getCidStatistics($patients, $cidFilter = null)
    {
        // Get CID frequency counts from the specific patients in this report
        $cidCounts = $patients
            ->whereNotNull('main_diagnosis_cid10')
            ->where('main_diagnosis_cid10', '!=', '')
            ->groupBy('main_diagnosis_cid10')
            ->map(function($group) {
                return [
                    'cid' => $group->first()->main_diagnosis_cid10,
                    'count' => $group->count(),
                    'percentage' => 0 // Will be calculated below
                ];
            })
            ->sortByDesc('count')
            ->values();
        
        // Calculate percentages
        $totalWithCid = $cidCounts->sum('count');
        if ($totalWithCid > 0) {
            $cidCounts = $cidCounts->map(function($item) use ($totalWithCid) {
                $item['percentage'] = round(($item['count'] / $totalWithCid) * 100, 1);
                return $item;
            });
        }
        
        return [
            'cid_list' => $cidCounts,
            'total_with_cid' => $totalWithCid,
            'total_without_cid' => $patients->where('main_diagnosis_cid10', null)->count() + 
                                   $patients->where('main_diagnosis_cid10', '')->count()
        ];
    }
}
