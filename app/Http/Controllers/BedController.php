<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bed;
use App\Models\Sector;
use App\Models\Patient;
use App\Models\PatientMovement;

class BedController extends Controller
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
                    ->with('info', 'Selecione uma unidade para ver os leitos.');
            }
        } else {
            $unitId = $user->unit_id;
            if (!$unitId) {
                abort(403, 'Usuário não está associado a nenhuma unidade.');
            }
        }
        
        // Build query based on user permissions - ALWAYS filter by unit_id when user has one
        $sectorsQuery = Sector::with(['beds' => function($query) use ($unitId) {
            $query->where('active', true)->with(['currentPatient.pendencies.pendencyType']);
            // Also filter beds by unit_id to ensure consistency
            if ($unitId) {
                $query->where('unit_id', $unitId);
            }
        }])->where('active', true);
        
        // ALWAYS filter by unit when user has unit_id (even for admins logged into specific unit)
        if ($unitId) {
            $sectorsQuery->where('unit_id', $unitId);
        }
        
        $sectors = $sectorsQuery->get();
        
        // Count beds with separate queries to avoid conflicts
        $baseQuery = Bed::where('active', true);
        if ($unitId) {
            $baseQuery->where('unit_id', $unitId);
        }
        
        $totalBeds = $baseQuery->count();
        $availableBeds = (clone $baseQuery)->where('status', 'disponivel')->count();
        $occupiedBeds = (clone $baseQuery)->where('status', 'ocupado')->count();
        $maintenanceBeds = (clone $baseQuery)->whereIn('status', ['limpeza', 'manutencao', 'bloqueado'])->count();
        
        return view('beds.index', compact('sectors', 'totalBeds', 'availableBeds', 'occupiedBeds', 'maintenanceBeds'));
    }
    
    public function map()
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
                    ->with('info', 'Selecione uma unidade para ver o mapa de leitos.');
            }
        } else {
            $unitId = $user->unit_id;
            if (!$unitId) {
                abort(403, 'Usuário não está associado a nenhuma unidade.');
            }
        }
        
        // Build query based on user permissions - ALWAYS filter by unit_id when user has one
        $sectorsQuery = Sector::with(['beds' => function($query) use ($unitId) {
            $query->where('active', true)->with(['currentPatient.pendencies.pendencyType']);
            // Also filter beds by unit_id to ensure consistency
            if ($unitId) {
                $query->where('unit_id', $unitId);
            }
        }])->where('active', true);
        
        // ALWAYS filter by unit when user has unit_id (even for admins logged into specific unit)
        if ($unitId) {
            $sectorsQuery->where('unit_id', $unitId);
        }
        
        $sectors = $sectorsQuery->get();
        
        return view('beds.map', compact('sectors'));
    }
    
    public function show(Bed $bed)
    {
        $bed->load(['sector', 'currentPatient.pendencies.pendencyType', 'movements.patient']);
        
        return response()->json([
            'id' => $bed->id,
            'number' => $bed->number,
            'type' => $bed->type,
            'status' => $bed->status,
            'sector' => $bed->sector->name,
            'equipment' => $bed->equipment,
            'observations' => $bed->observations,
            'patient' => $bed->currentPatient ? [
                'id' => $bed->currentPatient->id,
                'name' => $bed->currentPatient->name,
                'age' => $bed->currentPatient->age,
                'admission_date' => $bed->currentPatient->admission_date?->format('d/m/Y H:i'),
                'days_of_stay' => $bed->currentPatient->days_of_stay,
                'days_of_stay_as_number' => $bed->currentPatient->days_of_stay_as_number,
                'stay_duration' => $bed->currentPatient->stay_duration,
                'diagnosis' => $bed->currentPatient->main_diagnosis_cid10,
                'doctor' => $bed->currentPatient->responsible_doctor,
                'mechanical_ventilation' => $bed->currentPatient->mechanical_ventilation,
                'pendencies' => $bed->currentPatient->pendencies->whereIn('status', ['pendente', 'em_andamento'])->map(function($pendency) {
                    return [
                        'id' => $pendency->id,
                        'description' => $pendency->description,
                        'type_name' => $pendency->pendencyType?->name,
                        'priority' => $pendency->priority,
                        'status' => $pendency->status,
                        'priority_color' => $pendency->priority_color,
                        'status_color' => $pendency->status_color
                    ];
                })->values()
            ] : null,
            'recent_movements' => $bed->movements()->with('patient')
                ->orderBy('movement_date', 'desc')
                ->limit(5)
                ->get()
                ->map(function($movement) {
                    return [
                        'type' => $movement->movement_type,
                        'patient' => $movement->patient->name,
                        'date' => $movement->movement_date->format('d/m/Y H:i'),
                        'reason' => $movement->reason
                    ];
                })
        ]);
    }
    
    public function updateStatus(Request $request, Bed $bed)
    {
        $validated = $request->validate([
            'status' => 'required|in:disponivel,ocupado,limpeza,manutencao,bloqueado',
            'observations' => 'nullable|string'
        ]);
        
        // If changing to occupied, need a patient
        if ($validated['status'] === 'ocupado' && !$bed->currentPatient) {
            return response()->json([
                'success' => false,
                'message' => 'Não é possível marcar leito como ocupado sem paciente designado.'
            ], 400);
        }
        
        // If changing from occupied to available, need to handle patient
        if ($bed->status === 'ocupado' && $validated['status'] !== 'ocupado' && $bed->currentPatient) {
            return response()->json([
                'success' => false,
                'message' => 'Leito possui paciente. Realize a alta ou transferência antes de alterar o status.'
            ], 400);
        }
        
        $bed->update([
            'status' => $validated['status'],
            'observations' => $validated['observations']
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Status do leito atualizado com sucesso!',
            'bed' => [
                'id' => $bed->id,
                'status' => $bed->status,
                'status_color' => $bed->status_color,
                'observations' => $bed->observations
            ]
        ]);
    }
    
    public function getAvailableBeds(Request $request)
    {
        $sectorId = $request->get('sector_id');
        $bedType = $request->get('bed_type');
        $unitId = $request->get('unit_id');
        
        // Get user's unit if not specified - always force unit filtering
        $user = auth()->user();
        if (!$unitId) {
            $unitId = $user->unit_id;
        }
        
        $query = Bed::where('status', 'disponivel')
                    ->where('active', true)
                    ->with(['sector', 'unit']);
        
        // Filter by unit - ALWAYS apply for transfers
        if ($unitId) {
            $query->where('unit_id', $unitId);
        } else {
            // If no unit ID, don't show any beds (safety measure)
            $query->where('unit_id', -1);
        }
        
        if ($sectorId) {
            $query->where('sector_id', $sectorId);
        }
        
        if ($bedType) {
            $query->where('type', $bedType);
        }
        
        $beds = $query->get()->map(function($bed) {
            return [
                'id' => $bed->id,
                'number' => $bed->number,
                'type' => $bed->type,
                'sector' => $bed->sector->name,
                'sector_color' => $bed->sector->color,
                'equipment' => $bed->equipment
            ];
        });
        
        return response()->json($beds);
    }
    
    public function getBedDetails($id)
    {
        $user = auth()->user();
        
        // Get unit context
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
        } else {
            $unitId = $user->unit_id;
        }
        
        $bed = Bed::with(['sector', 'unit'])
            ->where('id', $id)
            ->where('unit_id', $unitId) // Security: only beds from user's unit
            ->first();
            
        if (!$bed) {
            return response()->json(['error' => 'Leito não encontrado'], 404);
        }
        
        // Format bed type for display
        $typeMap = [
            'standard' => 'Padrão',
            'icu' => 'UTI',
            'isolation' => 'Isolamento',
            'clinico' => 'Clínico',
            'cirurgico' => 'Cirúrgico',
            'uti_adulto' => 'UTI Adulto',
            'uti_pediatrico' => 'UTI Pediátrico',
        ];
        
        // Format equipment list
        $equipmentList = '';
        if ($bed->equipment) {
            $equipmentMap = [
                'ventilator' => 'Ventilador',
                'monitor' => 'Monitor',
                'oxygen' => 'Oxigênio',
                'suction' => 'Aspiração',
                'defibrillator' => 'Desfibrilador',
                'infusion_pump' => 'Bomba Infusão',
            ];
            
            $availableEquipment = [];
            foreach ($bed->equipment as $equipment => $available) {
                if ($available && isset($equipmentMap[$equipment])) {
                    $availableEquipment[] = $equipmentMap[$equipment];
                }
            }
            $equipmentList = implode(', ', $availableEquipment);
        }
        
        return response()->json([
            'id' => $bed->id,
            'number' => $bed->number,
            'type' => $bed->type,
            'type_display' => $typeMap[$bed->type] ?? ucfirst(str_replace('_', ' ', $bed->type)),
            'status' => $bed->status,
            'status_color' => $bed->status_color,
            'sector_name' => $bed->sector->name,
            'unit_name' => $bed->unit->name,
            'equipment' => $bed->equipment,
            'equipment_list' => $equipmentList,
        ]);
    }
    
    public function assignPatient(Request $request, Bed $bed)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'reason' => 'nullable|string'
        ]);
        
        $patient = Patient::find($validated['patient_id']);
        
        if (!$bed->isAvailable()) {
            return response()->json([
                'success' => false,
                'message' => 'Leito não está disponível.'
            ], 400);
        }
        
        if ($patient->current_bed_id) {
            return response()->json([
                'success' => false,
                'message' => 'Paciente já está internado em outro leito.'
            ], 400);
        }
        
        // Update bed status
        $bed->update(['status' => 'ocupado']);
        
        // Update patient
        $patient->update([
            'current_bed_id' => $bed->id,
            'admission_date' => now(),
            'status' => 'internado'
        ]);
        
        // Create movement record
        PatientMovement::create([
            'patient_id' => $patient->id,
            'movement_type' => 'admissao',
            'from_bed_id' => null,
            'to_bed_id' => $bed->id,
            'movement_date' => now(),
            'reason' => $validated['reason'] ?? 'Admissão hospitalar',
            'responsible_user' => 'Sistema',
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Paciente internado com sucesso!',
            'bed' => [
                'id' => $bed->id,
                'status' => 'ocupado',
                'status_color' => $bed->status_color,
                'patient' => [
                    'name' => $patient->name,
                    'age' => $patient->age
                ]
            ]
        ]);
    }
}
