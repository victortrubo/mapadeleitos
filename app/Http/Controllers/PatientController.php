<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Bed;
use App\Models\Sector;
use App\Models\PatientMovement;
use App\Models\PatientPendency;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Get unit context - for admins use session, for regular users use their assigned unit
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
            if (!$unitId) {
                return redirect()->route('dashboard.network')
                    ->with('info', 'Selecione uma unidade para ver os pacientes.');
            }
        } else {
            $unitId = $user->unit_id;
            if (!$unitId) {
                abort(403, 'Usuário não está associado a nenhuma unidade.');
            }
        }
        
        // Build query based on unit assignments (vínculos)
        $patientsQuery = Patient::with(['currentBed.sector'])
            ->whereHas('unitAssignments', function($q) use ($unitId) {
                $q->where('unit_id', $unitId);
            });
        
        // Apply filters
        if ($request->filled('search')) {
            $search = $request->get('search');
            $cleanSearch = preg_replace('/\D/', '', $search); // Clean CPF
            
            $patientsQuery->where(function($q) use ($search, $cleanSearch) {
                $q->where('name', 'LIKE', "%{$search}%");
                
                if (strlen($cleanSearch) >= 3) {
                    $q->orWhere('cpf', 'LIKE', "%{$cleanSearch}%");
                }
            });
        }
        
        if ($request->filled('status')) {
            $patientsQuery->where('status', $request->get('status'));
        }
        
        $patientsQuery->orderBy('created_at', 'desc');
        
        $patients = $patientsQuery->paginate(20)->appends($request->query());
            
        return view('patients.index', compact('patients'));
    }
    
    public function create()
    {
        $user = auth()->user();
        
        // Get unit context - for admins use session, for regular users use their assigned unit
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $unitId = session('current_unit_context');
            if (!$unitId) {
                return redirect()->route('dashboard.network')
                    ->with('info', 'Selecione uma unidade para cadastrar pacientes.');
            }
        } else {
            $unitId = $user->unit_id;
            if (!$unitId) {
                abort(403, 'Usuário não está associado a nenhuma unidade.');
            }
        }
        
        // Build beds query based on user permissions
        $bedsQuery = Bed::with('sector')
            ->where('status', 'disponivel')
            ->where('active', true)
            ->where('unit_id', $unitId);
        
        $availableBeds = $bedsQuery->get()->groupBy('sector.name');
            
        return view('patients.create', compact('availableBeds'));
    }
    
    public function store(Request $request)
    {
        // Validação inicial
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'required|string|max:14|unique:patients,cpf',
            'gender' => 'required|in:masculino,feminino,outro',
            'birth_date' => 'required|date|before:today',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
        ], [
            'cpf.unique' => 'Paciente já cadastrado no sistema. Use o botão "Vincular à unidade" se deseja disponibilizá-lo nesta unidade.',
            'cpf.required' => 'O CPF é obrigatório.',
            'name.required' => 'O nome é obrigatório.',
            'gender.required' => 'O sexo é obrigatório.',
            'birth_date.required' => 'A data de nascimento é obrigatória.',
            'birth_date.before' => 'A data de nascimento deve ser anterior a hoje.',
        ]);
        
        // Limpar CPF (remover máscara)
        $validated['cpf'] = preg_replace('/\D/', '', $validated['cpf']);
        
        $user = auth()->user();
        $currentUnitId = $user->hasAnyRole(['super_admin', 'admin']) 
            ? session('current_unit_context') 
            : $user->unit_id;
        
        // Criar paciente único no sistema
        $patient = Patient::create([
            'name' => $validated['name'],
            'cpf' => $validated['cpf'],
            'gender' => $validated['gender'],
            'birth_date' => $validated['birth_date'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'emergency_contact' => $validated['emergency_contact'],
            'emergency_phone' => $validated['emergency_phone'],
            'status' => 'cadastrado',
            'unit_id' => $currentUnitId, // Unidade principal/origem
        ]);
        
        // Criar vínculo inicial com a unidade atual
        \App\Models\PatientUnitAssignment::create([
            'patient_id' => $patient->id,
            'unit_id' => $currentUnitId,
            'assigned_at' => now(),
        ]);
        
        return redirect()->route('patients.index')
            ->with('success', "Paciente {$patient->name} cadastrado com sucesso! Para internar, acesse um leito disponível.");
    }
    
    /**
     * Link existing patient to current unit
     */
    public function linkToUnit(Request $request, Patient $patient)
    {
        $user = auth()->user();
        $currentUnitId = $user->hasAnyRole(['super_admin', 'admin']) 
            ? session('current_unit_context') 
            : $user->unit_id;
        
        // Verificar se já está vinculado
        $existingAssignment = \App\Models\PatientUnitAssignment::where('patient_id', $patient->id)
            ->where('unit_id', $currentUnitId)
            ->first();
            
        if ($existingAssignment) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Paciente já estava vinculado a esta unidade.'
                ]);
            }
            return redirect()->route('patients.index')
                ->with('info', 'Paciente já estava vinculado a esta unidade.');
        }
        
        // Criar vínculo
        \App\Models\PatientUnitAssignment::create([
            'patient_id' => $patient->id,
            'unit_id' => $currentUnitId,
            'assigned_at' => now(),
        ]);
        
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Paciente {$patient->name} vinculado com sucesso a esta unidade!"
            ]);
        }
        
        return redirect()->route('patients.index')
            ->with('success', "Paciente {$patient->name} vinculado com sucesso a esta unidade!");
    }
    
    public function show(Request $request, Patient $patient)
    {
        $patient->load(['currentBed.sector']);
        
        // Load initial movements (first 8)
        $movements = $patient->movements()
            ->with(['fromBed.sector', 'toBed.sector'])
            ->orderBy('movement_date', 'desc')
            ->paginate(8);
        
        // Return JSON for AJAX requests
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'id' => $patient->id,
                'name' => $patient->name,
                'cpf' => $patient->formatted_cpf,
                'age' => $patient->age,
                'gender' => $patient->gender,
                'birth_date' => $patient->birth_date->format('d/m/Y'),
                'phone' => $patient->phone,
                'address' => $patient->address,
                'emergency_contact' => $patient->emergency_contact,
                'emergency_phone' => $patient->emergency_phone,
                'admission_date' => $patient->admission_date?->format('d/m/Y H:i'),
                'days_of_stay' => $patient->days_of_stay,
                'status' => $patient->status,
                'current_bed_id' => $patient->current_bed_id,
                'current_bed' => $patient->currentBed ? [
                    'id' => $patient->currentBed->id,
                    'number' => $patient->currentBed->number,
                    'sector' => $patient->currentBed->sector->name
                ] : null,
                'cil' => $patient->cil,
                'main_diagnosis_cid10' => $patient->main_diagnosis_cid10,
                'responsible_doctor' => $patient->responsible_doctor,
                'mechanical_ventilation' => $patient->mechanical_ventilation,
                'comorbidities' => $patient->comorbidities,
                'observations' => $patient->observations,
            ]);
        }
        
        return view('patients.show', compact('patient', 'movements'));
    }
    
    public function getMovements(Request $request, Patient $patient)
    {
        $movements = $patient->movements()
            ->with(['fromBed.sector', 'toBed.sector'])
            ->orderBy('movement_date', 'desc')
            ->paginate(8);
            
        // Format movements data for JSON response
        $formattedMovements = $movements->map(function($movement) {
            return [
                'id' => $movement->id,
                'movement_type' => $movement->movement_type,
                'movement_date' => $movement->movement_date->toISOString(),
                'reason' => $movement->reason,
                'observations' => $movement->observations,
                'from_bed' => $movement->fromBed ? [
                    'id' => $movement->fromBed->id,
                    'number' => $movement->fromBed->number,
                    'sector' => [
                        'name' => $movement->fromBed->sector->name
                    ]
                ] : null,
                'to_bed' => $movement->toBed ? [
                    'id' => $movement->toBed->id,
                    'number' => $movement->toBed->number,
                    'sector' => [
                        'name' => $movement->toBed->sector->name
                    ]
                ] : null,
            ];
        });
        
        return response()->json([
            'movements' => $formattedMovements,
            'current_page' => $movements->currentPage(),
            'last_page' => $movements->lastPage(),
            'total' => $movements->total(),
            'per_page' => $movements->perPage(),
            'has_more' => $movements->hasMorePages()
        ]);
    }
    
    public function edit(Patient $patient)
    {
        $availableBeds = Bed::with('sector')
            ->where('status', 'disponivel')
            ->where('active', true)
            ->get()
            ->groupBy('sector.name');
            
        return view('patients.edit', compact('patient', 'availableBeds'));
    }
    
    public function update(Request $request, Patient $patient)
    {
        // Prevent updates if patient has died
        if ($patient->status === 'obito') {
            return redirect()->route('patients.index')
                ->with('error', 'Não é possível alterar dados de pacientes com óbito.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => [
                'required', 
                'string',
                Rule::unique('patients', 'cpf')
                    ->ignore($patient->id)
                    ->where('unit_id', $patient->unit_id)
            ],
            'gender' => 'required|in:masculino,feminino,outro',
            'birth_date' => 'required|date',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
        ], [
            'cpf.unique' => 'Este CPF já está cadastrado nesta unidade.',
            'cpf.required' => 'O CPF é obrigatório.',
            'name.required' => 'O nome é obrigatório.',
            'gender.required' => 'O sexo é obrigatório.',
            'birth_date.required' => 'A data de nascimento é obrigatória.',
        ]);
        
        // Limpar CPF (remover máscara)
        $validated['cpf'] = preg_replace('/\D/', '', $validated['cpf']);
        
        // Update only personal data - medical data is updated only through admission process
        $patient->update($validated);
        
        return redirect()->route('patients.index')
            ->with('success', 'Dados pessoais do paciente atualizados com sucesso!');
    }
    
    public function admit(Request $request, Patient $patient)
    {
        // Prevent admission if patient has died
        if ($patient->status === 'obito') {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Não é possível internar pacientes com óbito.'
                ], 422);
            }
            return redirect()->route('patients.index')
                ->with('error', 'Não é possível internar pacientes com óbito.');
        }
        
        try {
            $validated = $request->validate([
                'bed_id' => 'required|exists:beds,id',
                'cil' => 'nullable|string|max:50',
                'main_diagnosis_cid10' => 'required|string|max:10',
                'responsible_doctor' => 'required|string|max:255',
                'comorbidities' => 'nullable|string',
                'mechanical_ventilation' => 'required|boolean',
                'reason' => 'nullable|string',
                'observations' => 'nullable|string',
            ], [
                'main_diagnosis_cid10.required' => 'O diagnóstico principal é obrigatório para internação.',
                'responsible_doctor.required' => 'O médico responsável é obrigatório para internação.',
                'mechanical_ventilation.required' => 'É obrigatório informar se o paciente faz uso de ventilação mecânica.',
                'bed_id.required' => 'É obrigatório selecionar um leito.',
                'bed_id.exists' => 'O leito selecionado não existe.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados inválidos para internação.',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }
        
        try {
            // Update patient with medical data and admit
            $patient->update([
                'cil' => $validated['cil'],
                'main_diagnosis_cid10' => $validated['main_diagnosis_cid10'],
                'responsible_doctor' => $validated['responsible_doctor'],
                'comorbidities' => $validated['comorbidities'],
                'mechanical_ventilation' => $validated['mechanical_ventilation'],
                'observations' => $validated['observations'],
            ]);
            
            $this->admitPatient($patient, $validated['bed_id'], $validated['reason'] ?? 'Admissão hospitalar', $validated['observations']);
            
            // Check if it's an AJAX request
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Paciente internado com sucesso! Dados médicos foram registrados.',
                    'patient' => [
                        'id' => $patient->id,
                        'name' => $patient->name,
                        'bed_id' => $validated['bed_id']
                    ]
                ]);
            }
            
            return redirect()->route('patients.show', $patient)
                ->with('success', 'Paciente internado com sucesso! Dados médicos foram registrados.');
        } catch (\Exception $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao internar paciente: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Erro ao internar paciente: ' . $e->getMessage()]);
        }
    }
    
    public function transfer(Request $request, Patient $patient)
    {
        // Prevent transfers if patient has died
        if ($patient->status === 'obito') {
            return back()->withErrors(['error' => 'Não é possível transferir pacientes com óbito.']);
        }
        
        $validated = $request->validate([
            'transfer_type' => 'required|in:interna,externa',
            'bed_id' => 'nullable|exists:beds,id',
            'destination' => 'nullable|string',
            'observations' => 'nullable|string',
        ]);
        
        if (!$patient->current_bed_id) {
            return back()->withErrors(['transfer_type' => 'Paciente não está internado em nenhum leito.']);
        }
        
        $fromBedId = $patient->current_bed_id;
        
        if ($validated['transfer_type'] === 'interna') {
            // Internal transfer - requires new bed
            if (!$validated['bed_id']) {
                return back()->withErrors(['bed_id' => 'Selecione o novo leito para transferência interna.']);
            }
            
            // Update bed statuses
            Bed::find($fromBedId)->update(['status' => 'limpeza']);
            Bed::find($validated['bed_id'])->update(['status' => 'ocupado']);
            
            // Update patient
            $patient->update([
                'current_bed_id' => $validated['bed_id']
            ]);
            
            // Create movement record
            PatientMovement::create([
                'patient_id' => $patient->id,
                'movement_type' => 'transferencia_interna',
                'from_bed_id' => $fromBedId,
                'to_bed_id' => $validated['bed_id'],
                'movement_date' => now(),
                'reason' => 'Transferência interna de leito',
                'responsible_user' => 'Sistema',
                'observations' => $validated['observations'] ?? '',
            ]);
            
            $message = 'Paciente transferido para novo leito com sucesso!';
            
        } else {
            // External transfer - patient leaves the hospital
            if (!$validated['destination']) {
                return back()->withErrors(['destination' => 'Informe o destino da transferência externa.']);
            }
            
            // Free up the bed
            Bed::find($fromBedId)->update(['status' => 'limpeza']);
            
            // Update patient
            $patient->update([
                'status' => 'transferido',
                'discharge_date' => now(),
                'discharge_reason' => 'Transferência externa para: ' . $validated['destination'],
                'current_bed_id' => null,
            ]);
            
            // Create movement record
            PatientMovement::create([
                'patient_id' => $patient->id,
                'movement_type' => 'transferencia_externa',
                'from_bed_id' => $fromBedId,
                'to_bed_id' => null,
                'movement_date' => now(),
                'reason' => 'Transferência externa para: ' . $validated['destination'],
                'responsible_user' => 'Sistema',
                'observations' => $validated['observations'] ?? '',
            ]);
            
            // Auto-complete all active pendencies since patient is being transferred externally
            $this->completePendencies($patient, 'Transferência externa - pendências resolvidas automaticamente');
            
            $message = 'Paciente transferido externamente com sucesso!';
        }
        
        return redirect()->route('patients.index')
            ->with('success', $message);
    }
    
    public function discharge(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'discharge_type' => 'required|in:alta,obito,evasao',
            'discharge_datetime' => 'required|date',
            'reason' => 'nullable|string', // Optional for medical discharge
            'observations' => 'nullable|string',
            'medical_condition' => 'nullable|string',
            'destination' => 'nullable|string',
            'death_cause' => 'nullable|string',
        ]);
        
        // Determine reason based on discharge type
        $reason = $validated['reason'] ?? '';
        if ($validated['discharge_type'] === 'alta' && empty($reason)) {
            $condition = $validated['medical_condition'] ?? 'melhorado';
            $reason = "Alta médica - condição: " . ucfirst($condition);
        }
        
        // Free up the bed
        if ($patient->current_bed_id) {
            Bed::find($patient->current_bed_id)->update(['status' => 'limpeza']);
            
            // Create movement record
            PatientMovement::create([
                'patient_id' => $patient->id,
                'movement_type' => $validated['discharge_type'],
                'from_bed_id' => $patient->current_bed_id,
                'to_bed_id' => null,
                'movement_date' => $validated['discharge_datetime'],
                'reason' => $reason,
                'responsible_user' => 'Sistema',
                'observations' => $validated['observations'] ?? '',
            ]);
        }
        
        // Update patient
        $patient->update([
            'status' => $validated['discharge_type'],
            'discharge_date' => $validated['discharge_datetime'],
            'discharge_reason' => $reason,
            'current_bed_id' => null,
        ]);
        
        // Auto-complete all active pendencies since patient is being discharged
        $this->completePendencies($patient, 'Alta médica - pendências resolvidas automaticamente');

        return redirect()->route('patients.index')
            ->with('success', 'Paciente teve alta com sucesso!');
    }
    
    private function admitPatient(Patient $patient, $bedId, $reason = 'Admissão hospitalar', $observations = null)
    {
        // Update bed status
        Bed::find($bedId)->update(['status' => 'ocupado']);
        
        // Update patient
        $patient->update([
            'current_bed_id' => $bedId,
            'admission_date' => now(),
            'status' => 'internado'
        ]);
        
        // Create movement record
        PatientMovement::create([
            'patient_id' => $patient->id,
            'movement_type' => 'admissao',
            'from_bed_id' => null,
            'to_bed_id' => $bedId,
            'movement_date' => now(),
            'reason' => $reason,
            'responsible_user' => 'Sistema',
            'observations' => $observations ?? '',
        ]);
    }
    
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        // Clean CPF for search (remove mask if present)
        $cleanQuery = preg_replace('/\D/', '', $query);
        
        $patients = Patient::with(['currentBed.sector', 'unit'])
            ->where(function($q) use ($query, $cleanQuery) {
                $q->where('name', 'LIKE', "%{$query}%");
                
                // Search by CPF (both formatted and clean)
                if (strlen($cleanQuery) >= 3) {
                    $q->orWhere('cpf', 'LIKE', "%{$cleanQuery}%");
                }
                
                // Also search by CIL if provided
                if (strlen($query) >= 3) {
                    $q->orWhere('cil', 'LIKE', "%{$query}%");
                }
            })
            ->limit(10)
            ->get()
            ->map(function($patient) {
                $result = [
                    'id' => $patient->id,
                    'name' => $patient->name,
                    'cpf' => $patient->cpf,
                    'age' => $patient->age,
                    'gender' => $patient->gender,
                    'birth_date' => $patient->birth_date->format('d/m/Y'),
                    'phone' => $patient->phone,
                    'address' => $patient->address,
                    'emergency_contact' => $patient->emergency_contact,
                    'status' => $patient->status
                ];
                
                // Add internment info if patient is already admitted
                if ($patient->status === 'internado' && $patient->currentBed) {
                    $result['already_admitted'] = true;
                    $result['bed_number'] = $patient->currentBed->number;
                    $result['sector_name'] = $patient->currentBed->sector->name;
                    $result['unit_name'] = $patient->unit->name;
                } else {
                    $result['already_admitted'] = false;
                }
                
                return $result;
            });
        
        return response()->json($patients);
    }
    
    /**
     * Check if patient exists by CPF
     */
    public function checkByCpf(Request $request)
    {
        $cpf = preg_replace('/\D/', '', $request->get('cpf'));
        
        if (strlen($cpf) !== 11) {
            return response()->json(['exists' => false]);
        }
        
        $user = auth()->user();
        $currentUnitId = $user->hasAnyRole(['super_admin', 'admin']) 
            ? session('current_unit_context') 
            : $user->unit_id;
        
        $existingPatient = Patient::with(['unit', 'assignedUnits'])
            ->where('cpf', $cpf)
            ->first();
            
        if (!$existingPatient) {
            return response()->json(['exists' => false]);
        }
        
        // Check if already linked to current unit
        $linkedToCurrentUnit = $existingPatient->assignedUnits()
            ->where('unit_id', $currentUnitId)
            ->exists();
            
        if ($linkedToCurrentUnit) {
            return response()->json([
                'exists' => true,
                'linked_to_current_unit' => true,
                'message' => 'Paciente já está vinculado a esta unidade.'
            ]);
        }
        
        // Patient exists but not linked to current unit
        $linkedUnits = $existingPatient->assignedUnits->pluck('name')->implode(', ');
        
        return response()->json([
            'exists' => true,
            'linked_to_current_unit' => false,
            'patient' => [
                'id' => $existingPatient->id,
                'name' => $existingPatient->name,
                'cpf' => $existingPatient->formatted_cpf,
                'age' => $existingPatient->age,
                'gender' => $existingPatient->gender,
                'phone' => $existingPatient->phone,
                'original_unit' => $existingPatient->unit->name ?? 'Unidade desconhecida',
                'linked_units' => $linkedUnits,
                'status' => $existingPatient->status
            ]
        ]);
    }

    /**
     * Auto-complete all active pendencies for a patient
     * Used when patient is discharged or transferred externally
     */
    private function completePendencies(Patient $patient, string $notes = null)
    {
        $activePendencies = $patient->pendencies()
            ->whereIn('status', ['pendente', 'em_andamento'])
            ->get();

        if ($activePendencies->count() > 0) {
            // Mark all active pendencies as completed
            $patient->pendencies()
                ->whereIn('status', ['pendente', 'em_andamento'])
                ->update([
                    'status' => 'concluida',
                    'completed_at' => now(),
                    'notes' => $notes
                ]);

            \Log::info("Auto-completed {$activePendencies->count()} pendencies for patient {$patient->name} (ID: {$patient->id})");
        }
    }
}
