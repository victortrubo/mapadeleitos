<?php

namespace App\Http\Controllers;

use App\Models\PendencyType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PendencyTypeController extends Controller
{
    /**
     * Display all pendency types
     */
    public function index(Request $request)
    {
        // Build query for pendency types
        $pendencyTypesQuery = PendencyType::orderBy('category')
            ->orderBy('name');

        // Apply filters
        if ($request->filled('category')) {
            $pendencyTypesQuery->where('category', $request->get('category'));
        }

        if ($request->filled('active')) {
            $active = $request->get('active') === '1';
            $pendencyTypesQuery->where('active', $active);
        }

        if ($request->filled('search')) {
            $search = $request->get('search');
            $pendencyTypesQuery->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        $pendencyTypes = $pendencyTypesQuery->paginate(20)->appends($request->query());

        // Get summary statistics
        $summary = [
            'total' => PendencyType::count(),
            'active' => PendencyType::where('active', true)->count(),
            'inactive' => PendencyType::where('active', false)->count(),
            'exame' => PendencyType::where('category', 'exame')->count(),
            'liberacao' => PendencyType::where('category', 'liberacao')->count(),
            'procedimento' => PendencyType::where('category', 'procedimento')->count(),
            'documentacao' => PendencyType::where('category', 'documentacao')->count(),
            'outros' => PendencyType::where('category', 'outros')->count(),
        ];

        return view('pendency-types.index', compact('pendencyTypes', 'summary'));
    }

    /**
     * Show a specific pendency type
     */
    public function show(PendencyType $pendencyType)
    {
        return response()->json([
            'status' => 'success',
            'data' => $pendencyType
        ]);
    }

    /**
     * Store a new pendency type
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:pendency_types,name',
            'description' => 'nullable|string|max:500',
            'category' => 'required|in:exame,liberacao,procedimento,documentacao,outros',
            'priority_default' => 'required|in:baixa,media,alta,urgente'
        ], [
            'name.required' => 'O nome da pendência é obrigatório.',
            'name.unique' => 'Já existe uma pendência com este nome.',
            'category.required' => 'A categoria é obrigatória.',
            'priority_default.required' => 'A prioridade padrão é obrigatória.'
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
            'description' => $request->description,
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
     * Update an existing pendency type
     */
    public function update(Request $request, PendencyType $pendencyType)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:pendency_types,name,' . $pendencyType->id,
            'description' => 'nullable|string|max:500',
            'category' => 'required|in:exame,liberacao,procedimento,documentacao,outros',
            'priority_default' => 'required|in:baixa,media,alta,urgente',
            'active' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $pendencyType->update([
            'name' => $request->name,
            'description' => $request->description,
            'category' => $request->category,
            'priority_default' => $request->priority_default,
            'active' => $request->active
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Tipo de pendência atualizado com sucesso',
            'data' => $pendencyType
        ]);
    }

    /**
     * Delete a pendency type
     */
    public function destroy(PendencyType $pendencyType)
    {
        // Check if this pendency type is being used
        $usage = $pendencyType->patientPendencies()->count();
        
        if ($usage > 0) {
            return response()->json([
                'status' => 'error',
                'message' => "Não é possível excluir este tipo de pendência pois está sendo usado em {$usage} pendência(s)."
            ], 422);
        }

        $pendencyType->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Tipo de pendência removido com sucesso'
        ]);
    }

    /**
     * Toggle active status of a pendency type
     */
    public function toggleStatus(PendencyType $pendencyType)
    {
        $pendencyType->update(['active' => !$pendencyType->active]);

        $status = $pendencyType->active ? 'ativado' : 'desativado';

        return response()->json([
            'status' => 'success',
            'message' => "Tipo de pendência {$status} com sucesso",
            'data' => $pendencyType
        ]);
    }
}