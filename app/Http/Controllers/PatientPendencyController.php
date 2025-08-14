<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientPendency;
use App\Models\PendencyType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PatientPendencyController extends Controller
{
    /**
     * Display all pendencies in the system
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Get unit context - for admins use session, for regular users use their assigned unit
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
            if (!$unitId) {
                return redirect()->route('dashboard.network')
                    ->with('info', 'Selecione uma unidade para ver as pendências.');
            }
        } else {
            $unitId = $user->unit_id;
            if (!$unitId) {
                abort(403, 'Usuário não está associado a nenhuma unidade.');
            }
        }

        // Build query for pendencies from patients in the current unit
        $pendenciesQuery = PatientPendency::with(['patient.currentBed.sector'])
            ->whereHas('patient', function($q) use ($unitId) {
                $q->where('unit_id', $unitId);
            })
            ->orderByRaw("CASE priority 
                WHEN 'urgente' THEN 1 
                WHEN 'alta' THEN 2 
                WHEN 'media' THEN 3 
                WHEN 'baixa' THEN 4 
                ELSE 5 END")
            ->orderByRaw("CASE status 
                WHEN 'pendente' THEN 1 
                WHEN 'em_andamento' THEN 2 
                WHEN 'concluida' THEN 3 
                ELSE 4 END")
            ->orderBy('created_at', 'asc');

        // Apply filters
        if ($request->filled('status')) {
            $pendenciesQuery->where('status', $request->get('status'));
        }

        if ($request->filled('priority')) {
            $pendenciesQuery->where('priority', $request->get('priority'));
        }

        if ($request->filled('search')) {
            $search = $request->get('search');
            $pendenciesQuery->where(function($q) use ($search) {
                $q->where('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('patient', function($pq) use ($search) {
                      $pq->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        $pendencies = $pendenciesQuery->paginate(30)->appends($request->query());

        // Get summary statistics
        $summaryQuery = PatientPendency::whereHas('patient', function($q) use ($unitId) {
            $q->where('unit_id', $unitId);
        });

        $summary = [
            'total' => (clone $summaryQuery)->count(),
            'pending' => (clone $summaryQuery)->where('status', 'pendente')->count(),
            'in_progress' => (clone $summaryQuery)->where('status', 'em_andamento')->count(),
            'completed' => (clone $summaryQuery)->where('status', 'concluida')->count(),
            'urgent' => (clone $summaryQuery)->where('priority', 'urgente')->count(),
            'high' => (clone $summaryQuery)->where('priority', 'alta')->count(),
        ];

        return view('pendencies.index', compact('pendencies', 'summary'));
    }

    /**
     * Get all pendencies for a specific patient
     */
    public function getPatientPendencies(Request $request, Patient $patient)
    {
        $pendencies = $patient->pendencies()
            ->with('pendencyType', 'transferDestination')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $pendencies
        ]);
    }

    /**
     * Search pendency types with autocomplete
     */
    public function searchPendencyTypes(Request $request)
    {
        $query = $request->get('query', '');
        
        \Log::info('=== DEBUG: Searching pendency types', [
            'query' => $query,
            'user_id' => auth()->id(),
            'is_authenticated' => auth()->check()
        ]);
        
        $types = PendencyType::active()
            ->where('name', 'LIKE', "%{$query}%")
            ->select('id', 'name', 'category', 'priority_default')
            ->limit(20)
            ->get();

        \Log::info('=== DEBUG: Pendency types found', [
            'count' => $types->count(),
            'types' => $types->toArray()
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $types
        ]);
    }

    /**
     * Create a new pendency type
     */
    public function createPendencyType(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:pendency_types,name',
            'category' => 'required|in:exame,liberacao,procedimento,documentacao,outros',
            'priority_default' => 'required|in:baixa,media,alta,urgente'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $pendencyType = PendencyType::create([
            'name' => $request->name,
            'category' => $request->category,
            'priority_default' => $request->priority_default,
            'active' => true
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Tipo de pendência criado com sucesso',
            'data' => $pendencyType
        ]);
    }

    /**
     * Create a new pendency for a patient
     */
    public function store(Request $request, Patient $patient)
    {
        \Log::info('=== PENDENCY STORE DEBUG ===', [
            'patient_id' => $patient->id,
            'request_all' => $request->all(),
            'request_headers' => [
                'content-type' => $request->header('Content-Type'),
                'accept' => $request->header('Accept')
            ]
        ]);
        
        // Convert transfer_destination_id if it has prefix (dest_X -> X)
        $requestData = $request->all();
        if (!empty($requestData['transfer_destination_id']) && str_starts_with($requestData['transfer_destination_id'], 'dest_')) {
            $requestData['transfer_destination_id'] = str_replace('dest_', '', $requestData['transfer_destination_id']);
        }
        
        $validator = Validator::make($requestData, [
            'pendency_type_id' => 'required|exists:pendency_types,id',
            'description' => 'required|string|max:255',
            'priority' => 'required|in:baixa,media,alta,urgente',
            'assigned_to' => 'nullable|string|max:255',
            'transfer_destination_id' => 'nullable|exists:transfer_destinations,id'
        ]);

        if ($validator->fails()) {
            \Log::error('=== PENDENCY VALIDATION FAILED ===', [
                'errors' => $validator->errors()->toArray(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'status' => 'error',
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        // Additional validation: Check if pendency type exists and is active
        $pendencyType = PendencyType::where('id', $requestData['pendency_type_id'])
                                   ->where('active', true)
                                   ->first();
        
        if (!$pendencyType) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tipo de pendência inválido ou inativo',
                'errors' => ['pendency_type_id' => ['O tipo de pendência selecionado não é válido']]
            ], 422);
        }

        $pendency = PatientPendency::create([
            'patient_id' => $patient->id,
            'pendency_type_id' => $requestData['pendency_type_id'],
            'description' => $requestData['description'],
            'priority' => $requestData['priority'],
            'assigned_to' => $requestData['assigned_to'] ?? null,
            'transfer_destination_id' => $requestData['transfer_destination_id'] ?? null,
            'created_by' => auth()->user()->name ?? 'Sistema',
            'status' => 'pendente'
        ]);

        $pendency->load('pendencyType', 'transferDestination');

        return response()->json([
            'status' => 'success',
            'message' => 'Pendência criada com sucesso',
            'data' => $pendency
        ]);
    }

    /**
     * Update an existing pendency
     */
    public function update(Request $request, PatientPendency $pendency)
    {
        $validator = Validator::make($request->all(), [
            'description' => 'sometimes|required|string|max:255',
            'priority' => 'sometimes|required|in:baixa,media,alta,urgente',
            'status' => 'sometimes|required|in:pendente,em_andamento,concluida,cancelada',
            'notes' => 'nullable|string|max:1000',
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $updateData = $request->only([
            'description', 'priority', 'status', 'notes', 'due_date', 'assigned_to'
        ]);

        // If status is being changed to completed, set completed_at
        if (isset($updateData['status']) && $updateData['status'] === 'concluida') {
            $updateData['completed_at'] = now();
        }

        $pendency->update($updateData);
        $pendency->load('pendencyType');

        return response()->json([
            'status' => 'success',
            'message' => 'Pendência atualizada com sucesso',
            'data' => $pendency
        ]);
    }

    /**
     * Delete a pendency
     */
    public function destroy(PatientPendency $pendency)
    {
        $pendency->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Pendência removida com sucesso'
        ]);
    }

    /**
     * Get statistics about pendencies for a patient
     */
    public function getPatientPendencyStats(Patient $patient)
    {
        $stats = [
            'total' => $patient->pendencies()->count(),
            'pending' => $patient->pendencies()->where('status', 'pendente')->count(),
            'in_progress' => $patient->pendencies()->where('status', 'em_andamento')->count(),
            'completed' => $patient->pendencies()->where('status', 'concluida')->count(),
        ];

        return response()->json([
            'status' => 'success',
            'data' => $stats
        ]);
    }
}