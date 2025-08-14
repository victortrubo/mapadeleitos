<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PatientMovement;
use App\Models\Patient;
use App\Models\Bed;
use App\Models\Sector;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class MovementController extends Controller
{
    public function index()
    {
        return view('movements.index');
    }
    
    public function getMovements(Request $request)
    {
        $startDate = $request->get('start_date', now()->subWeeks(2)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $movementType = $request->get('movement_type');
        
        $query = PatientMovement::with(['patient', 'fromBed.sector', 'toBed.sector'])
            ->whereBetween('movement_date', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        
        if ($movementType) {
            $query->where('movement_type', $movementType);
        }
        
        $movements = $query->orderBy('movement_date', 'desc')
            ->limit(100)
            ->get()
            ->map(function($movement) {
                return [
                    'id' => $movement->id,
                    'movement_type' => $movement->movement_type,
                    'movement_date' => $movement->movement_date->toISOString(),
                    'patient_name' => $movement->patient->name,
                    'patient_id' => $movement->patient->id,
                    'from_bed_number' => $movement->fromBed?->number,
                    'from_bed_sector' => $movement->fromBed?->sector->name,
                    'to_bed_number' => $movement->toBed?->number,
                    'to_bed_sector' => $movement->toBed?->sector->name,
                    'reason' => $movement->reason,
                    'responsible_user' => $movement->responsible_user,
                    'observations' => $movement->observations
                ];
            });
        
        // Calculate statistics
        $allMovements = PatientMovement::whereBetween('movement_date', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])->get();
        
        $statistics = [
            'total' => $allMovements->count(),
            'admissions' => $allMovements->where('movement_type', 'admissao')->count(),
            'transfers' => $allMovements->whereIn('movement_type', ['transferencia_interna', 'transferencia_externa'])->count(),
            'discharges' => $allMovements->whereIn('movement_type', ['alta', 'obito', 'evasao'])->count()
        ];
        
        return response()->json([
            'movements' => $movements,
            'statistics' => $statistics
        ]);
    }
    
    public function exportMovements(Request $request)
    {
        $startDate = $request->get('start_date', now()->subWeeks(2)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $movementType = $request->get('movement_type');
        
        $query = PatientMovement::with(['patient', 'fromBed.sector', 'toBed.sector'])
            ->whereBetween('movement_date', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        
        if ($movementType) {
            $query->where('movement_type', $movementType);
        }
        
        $movements = $query->orderBy('movement_date', 'desc')->get();
        
        // Generate CSV content
        $csvContent = "Data/Hora,Tipo,Paciente,CPF,De (Setor),De (Leito),Para (Setor),Para (Leito),Motivo,Responsável\n";
        
        foreach ($movements as $movement) {
            $csvContent .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s,%s,%s,%s\n",
                $movement->movement_date->format('d/m/Y H:i'),
                $this->formatMovementType($movement->movement_type),
                $movement->patient->name,
                $movement->patient->cpf,
                $movement->fromBed?->sector->name ?? '',
                $movement->fromBed?->number ?? '',
                $movement->toBed?->sector->name ?? '',
                $movement->toBed?->number ?? '',
                str_replace([";", ",", "\n"], [" ", " ", " "], $movement->reason ?? ''),
                $movement->responsible_user ?? ''
            );
        }
        
        $filename = 'movimentacoes_' . $startDate . '_' . $endDate . '.csv';
        
        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
    
    public function getPatientMovements(Patient $patient)
    {
        $movements = $patient->movements()
            ->with(['fromBed.sector', 'toBed.sector'])
            ->orderBy('movement_date', 'desc')
            ->get()
            ->map(function($movement) {
                return [
                    'id' => $movement->id,
                    'movement_type' => $movement->movement_type,
                    'movement_date' => $movement->movement_date->format('d/m/Y H:i'),
                    'from_bed' => $movement->fromBed ? [
                        'number' => $movement->fromBed->number,
                        'sector' => $movement->fromBed->sector->name
                    ] : null,
                    'to_bed' => $movement->toBed ? [
                        'number' => $movement->toBed->number,
                        'sector' => $movement->toBed->sector->name
                    ] : null,
                    'reason' => $movement->reason,
                    'responsible_user' => $movement->responsible_user,
                    'observations' => $movement->observations
                ];
            });
        
        return response()->json($movements);
    }
    
    public function getBedMovements(Bed $bed)
    {
        $movements = PatientMovement::with(['patient'])
            ->where(function($query) use ($bed) {
                $query->where('from_bed_id', $bed->id)
                      ->orWhere('to_bed_id', $bed->id);
            })
            ->orderBy('movement_date', 'desc')
            ->limit(20)
            ->get()
            ->map(function($movement) use ($bed) {
                $isIncoming = $movement->to_bed_id == $bed->id;
                
                return [
                    'id' => $movement->id,
                    'movement_type' => $movement->movement_type,
                    'movement_date' => $movement->movement_date->format('d/m/Y H:i'),
                    'patient_name' => $movement->patient->name,
                    'direction' => $isIncoming ? 'incoming' : 'outgoing',
                    'reason' => $movement->reason,
                    'responsible_user' => $movement->responsible_user
                ];
            });
        
        return response()->json($movements);
    }
    
    public function getSectorStatistics(Sector $sector, Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        $movements = PatientMovement::with(['fromBed', 'toBed'])
            ->whereBetween('movement_date', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ])
            ->where(function($query) use ($sector) {
                $query->whereHas('fromBed', function($q) use ($sector) {
                    $q->where('sector_id', $sector->id);
                })->orWhereHas('toBed', function($q) use ($sector) {
                    $q->where('sector_id', $sector->id);
                });
            })
            ->get();
        
        $statistics = [
            'total_movements' => $movements->count(),
            'admissions' => $movements->where('movement_type', 'admissao')
                ->filter(function($m) use ($sector) {
                    return $m->toBed && $m->toBed->sector_id == $sector->id;
                })->count(),
            'discharges' => $movements->whereIn('movement_type', ['alta', 'obito', 'evasao'])
                ->filter(function($m) use ($sector) {
                    return $m->fromBed && $m->fromBed->sector_id == $sector->id;
                })->count(),
            'internal_transfers_in' => $movements->where('movement_type', 'transferencia_interna')
                ->filter(function($m) use ($sector) {
                    return $m->toBed && $m->toBed->sector_id == $sector->id;
                })->count(),
            'internal_transfers_out' => $movements->where('movement_type', 'transferencia_interna')
                ->filter(function($m) use ($sector) {
                    return $m->fromBed && $m->fromBed->sector_id == $sector->id;
                })->count()
        ];
        
        return response()->json($statistics);
    }
    
    private function formatMovementType($type)
    {
        $types = [
            'admissao' => 'Admissão',
            'transferencia_interna' => 'Transferência Interna',
            'transferencia_externa' => 'Transferência Externa',
            'alta' => 'Alta Médica',
            'obito' => 'Óbito',
            'evasao' => 'Evasão'
        ];
        
        return $types[$type] ?? $type;
    }
}
