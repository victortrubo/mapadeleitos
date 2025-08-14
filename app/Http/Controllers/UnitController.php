<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;
use App\Models\Network;

class UnitController extends Controller
{
    // Middleware is handled in routes/web.php for Laravel 12

    /**
     * Display a listing of units
     */
    public function index(Request $request)
    {
        $query = Unit::with(['network', 'sectors', 'beds'])
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%")
                  ->orWhere('city', 'like', "%{$request->search}%");
            })
            ->when($request->network_id, function ($q) use ($request) {
                $q->where('network_id', $request->network_id);
            })
            ->when($request->unit_type, function ($q) use ($request) {
                $q->where('unit_type', $request->unit_type);
            })
            ->when($request->status === 'active', function ($q) {
                $q->where('active', true);
            })
            ->when($request->status === 'inactive', function ($q) {
                $q->where('active', false);
            });

        // Filter by user access permissions
        $user = auth()->user();
        if (!$user->hasAnyRole(['super_admin', 'admin'])) {
            $query->where('id', $user->unit_id);
        }

        $units = $query->paginate(20)->withQueryString();
        
        $networks = Network::active()->get();

        return view('units.index', compact('units', 'networks'));
    }

    /**
     * Show the form for creating a new unit
     */
    public function create()
    {
        // Single network system - get the main network
        $network = Network::where('code', 'REDE-GERAL')->first();
        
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
        
        return view('units.create', compact('network'));
    }

    /**
     * Store a newly created unit
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit_type' => 'required|exists:unit_types,code',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|size:2',
            'active' => 'boolean',
        ]);

        // Get the main network automatically
        $network = Network::where('code', 'REDE-GERAL')->first();
        
        $unitData = $request->only(['name', 'unit_type', 'address', 'city', 'state']);
        $unitData['network_id'] = $network->id;
        $unitData['active'] = $request->boolean('active', true);
        
        // Generate automatic code based on unit type and sequence
        $unitTypeCode = strtoupper($request->unit_type);
        $sequence = Unit::where('unit_type', $request->unit_type)->count() + 1;
        $unitData['code'] = $unitTypeCode . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);
        
        // Set default configuration
        $unitData['configuration'] = [
            'max_beds' => 50, // Default capacity
            'ui' => ['primary_color' => '#3B82F6']
        ];

        $unit = Unit::create($unitData);

        return redirect()->route('dashboard.network')->with('success', 'Unidade criada com sucesso!');
    }

    /**
     * Display the specified unit
     */
    public function show(Unit $unit)
    {
        // Check access permission
        $user = auth()->user();
        if (!$user->canAccessUnit($unit)) {
            abort(403, 'Acesso negado a esta unidade.');
        }

        $unit->load(['network', 'sectors.beds', 'patients', 'alerts']);
        
        return view('units.show', compact('unit'));
    }

    /**
     * Show the form for editing the specified unit
     */
    public function edit(Unit $unit)
    {
        // Check access permission
        $user = auth()->user();
        if (!$user->canAccessUnit($unit)) {
            abort(403, 'Acesso negado a esta unidade.');
        }

        return view('units.edit', compact('unit'));
    }

    /**
     * Update the specified unit
     */
    public function update(Request $request, Unit $unit)
    {
        // Check access permission
        $user = auth()->user();
        if (!$user->canAccessUnit($unit)) {
            abort(403, 'Acesso negado a esta unidade.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'unit_type' => 'required|exists:unit_types,code',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|size:2',
            'active' => 'boolean',
        ]);

        $unitData = $request->only(['name', 'unit_type', 'address', 'city', 'state']);
        $unitData['active'] = $request->boolean('active', true);
        $unitData['network_id'] = $unit->network_id; // Keep existing network

        $unit->update($unitData);

        return redirect()->route('units.show', $unit)->with('success', 'Unidade atualizada com sucesso!');
    }

    /**
     * Remove the specified unit
     */
    public function destroy(Unit $unit)
    {
        // Check if unit has data
        if ($unit->beds()->count() > 0 || $unit->patients()->count() > 0) {
            return redirect()->route('units.index')
                ->with('error', 'Não é possível excluir uma unidade que possui leitos ou pacientes associados!');
        }

        $unit->delete();

        return redirect()->route('units.index')->with('success', 'Unidade excluída com sucesso!');
    }

    /**
     * Get units for API
     */
    public function getUnits(Request $request)
    {
        $user = auth()->user();
        $query = Unit::active()->with('network')->select(['id', 'network_id', 'name', 'code', 'city']);
        
        // Filter by user access permissions
        if (!$user->hasAnyRole(['super_admin', 'admin'])) {
            $query->where('id', $user->unit_id);
        }
        
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
        }

        if ($request->network_id) {
            $query->where('network_id', $request->network_id);
        }

        $units = $query->limit(50)->get();

        return response()->json($units);
    }

    /**
     * Get unit statistics
     */
    public function getStats(Unit $unit)
    {
        // Check access permission
        $user = auth()->user();
        if (!$user->canAccessUnit($unit)) {
            abort(403, 'Acesso negado a esta unidade.');
        }

        return response()->json($unit->occupancy_stats);
    }

    /**
     * Switch current unit for user
     */
    public function switchUnit(Request $request, Unit $unit)
    {
        $user = auth()->user();
        
        // Check if user can access this unit
        if (!$user->canAccessUnit($unit)) {
            return response()->json(['error' => 'Acesso negado a esta unidade.'], 403);
        }

        // Store current unit in session for admins (they can switch between units)
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            session(['current_unit_id' => $unit->id]);
        }

        return response()->json([
            'success' => true,
            'message' => "Unidade alterada para {$unit->display_name}",
            'unit' => $unit
        ]);
    }
}