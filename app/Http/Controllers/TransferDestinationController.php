<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransferDestination;
use App\Models\Network;

class TransferDestinationController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Check if user has admin privileges
        if (!$user->hasAnyRole(['super_admin', 'admin'])) {
            return redirect()->route('dashboard.network')
                ->with('error', 'Acesso negado. Apenas administradores podem gerenciar destinos de transferência.');
        }
        
        // Get network context - if super_admin, get first network
        $networkId = session('current_network_context');
        if (!$networkId && $user->hasRole('super_admin')) {
            $network = \App\Models\Network::first();
            if ($network) {
                $networkId = $network->id;
                session(['current_network_context' => $networkId]);
            }
        }
        
        if (!$networkId) {
            return redirect()->route('dashboard.network')
                ->with('info', 'Selecione uma rede para gerenciar destinos de transferência.');
        }
        
        $query = TransferDestination::where('network_id', $networkId);
        
        // Apply filters
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('address', 'LIKE', "%{$search}%");
            });
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->get('type'));
        }
        
        if ($request->filled('status')) {
            $active = $request->get('status') === 'active';
            $query->where('active', $active);
        }
        
        $destinations = $query->orderBy('name')->paginate(20)->appends($request->query());
        
        return view('transfer-destinations.index', compact('destinations'));
    }
    
    public function create()
    {
        $user = auth()->user();
        
        if (!$user->hasAnyRole(['super_admin', 'admin'])) {
            return redirect()->route('dashboard.network')
                ->with('error', 'Acesso negado.');
        }
        
        // Get network context - if super_admin, get first network
        $networkId = session('current_network_context');
        if (!$networkId && $user->hasRole('super_admin')) {
            $network = \App\Models\Network::first();
            if ($network) {
                $networkId = $network->id;
                session(['current_network_context' => $networkId]);
            }
        }
        
        if (!$networkId) {
            return redirect()->route('dashboard.network')
                ->with('info', 'Selecione uma rede para criar destinos de transferência.');
        }
        
        return view('transfer-destinations.create');
    }
    
    public function store(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->hasAnyRole(['super_admin', 'admin'])) {
            return redirect()->route('dashboard.network')
                ->with('error', 'Acesso negado.');
        }
        
        // Get network context - if super_admin, get first network
        $networkId = session('current_network_context');
        if (!$networkId && $user->hasRole('super_admin')) {
            $network = \App\Models\Network::first();
            if ($network) {
                $networkId = $network->id;
                session(['current_network_context' => $networkId]);
            }
        }
        
        if (!$networkId) {
            return redirect()->route('dashboard.network')
                ->with('error', 'Sessão de rede não encontrada.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:hospital,upa,clinica,posto_saude,centro_especializado,home_care,outro',
            'address' => 'nullable|string',
            'active' => 'boolean',
        ]);
        
        $validated['network_id'] = $networkId;
        
        TransferDestination::create($validated);
        
        return redirect()->route('transfer-destinations.index')
            ->with('success', 'Destino de transferência criado com sucesso!');
    }
    
    public function show(TransferDestination $transferDestination)
    {
        $user = auth()->user();
        
        if (!$user->hasAnyRole(['super_admin', 'admin'])) {
            return redirect()->route('dashboard.network')
                ->with('error', 'Acesso negado.');
        }
        
        return view('transfer-destinations.show', compact('transferDestination'));
    }
    
    public function edit(TransferDestination $transferDestination)
    {
        $user = auth()->user();
        
        if (!$user->hasAnyRole(['super_admin', 'admin'])) {
            return redirect()->route('dashboard.network')
                ->with('error', 'Acesso negado.');
        }
        
        return view('transfer-destinations.edit', compact('transferDestination'));
    }
    
    public function update(Request $request, TransferDestination $transferDestination)
    {
        $user = auth()->user();
        
        if (!$user->hasAnyRole(['super_admin', 'admin'])) {
            return redirect()->route('dashboard.network')
                ->with('error', 'Acesso negado.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:hospital,upa,clinica,posto_saude,centro_especializado,home_care,outro',
            'address' => 'nullable|string',
            'active' => 'boolean',
        ]);
        
        $transferDestination->update($validated);
        
        return redirect()->route('transfer-destinations.index')
            ->with('success', 'Destino de transferência atualizado com sucesso!');
    }
    
    public function destroy(TransferDestination $transferDestination)
    {
        $user = auth()->user();
        
        if (!$user->hasAnyRole(['super_admin', 'admin'])) {
            return redirect()->route('dashboard.network')
                ->with('error', 'Acesso negado.');
        }
        
        $transferDestination->delete();
        
        return redirect()->route('transfer-destinations.index')
            ->with('success', 'Destino de transferência removido com sucesso!');
    }
    
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        \Log::info('=== DEBUG: Searching transfer destinations', [
            'query' => $query,
            'user_id' => auth()->id(),
            'is_authenticated' => auth()->check()
        ]);
        
        // For initial load or empty query, return all destinations
        if (strlen($query) < 1) {
            $query = '';
        }
        
        $user = auth()->user();
        $networkId = null;
        
        // Get network context
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $networkId = session('current_network_context');
            // If no session context, get from first network
            if (!$networkId) {
                $firstNetwork = \App\Models\Network::first();
                if ($firstNetwork) {
                    $networkId = $firstNetwork->id;
                    session(['current_network_context' => $networkId]);
                }
            }
        } else {
            // For regular users, get network from their unit
            if ($user->unit_id && $user->unit) {
                $networkId = $user->unit->network_id;
            }
        }
        
        \Log::info('=== DEBUG: Network context', [
            'network_id' => $networkId,
            'user_roles' => $user->roles->pluck('name')->toArray(),
            'session_network' => session('current_network_context'),
            'user_unit_id' => $user->unit_id
        ]);
        
        if (!$networkId) {
            return response()->json([]);
        }
        
        // Get transfer destinations from the same network
        $destinationsQuery = TransferDestination::where('network_id', $networkId)
            ->where('active', true);
            
        // Only filter by query if not empty
        if (!empty($query)) {
            $destinationsQuery->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('address', 'LIKE', "%{$query}%");
            });
        }
        
        $destinations = $destinationsQuery->limit(10)
            ->get()
            ->map(function($destination) {
                return [
                    'id' => 'dest_' . $destination->id,
                    'name' => $destination->name,
                    'type' => $destination->type_display,
                    'address' => $destination->address,
                    'full_display' => $destination->name . ($destination->address ? ' - ' . $destination->address : ''),
                    'category' => 'Destinos Cadastrados',
                ];
            });

        // Get only hospital units from the system (except current unit if user has one)
        $currentUnitId = null;
        if ($user->unit_id) {
            $currentUnitId = $user->unit_id;
        } elseif ($user->hasAnyRole(['super_admin', 'admin'])) {
            $currentUnitId = session('current_unit_context');
        }

        $unitsQuery = \App\Models\Unit::where('active', true)
            ->when($currentUnitId, function($q) use ($currentUnitId) {
                $q->where('id', '!=', $currentUnitId); // Exclude current unit
            })
            ->whereHas('unitType', function($q) {
                $q->where('code', 'hospital'); // Only hospitals
            });
            
        // Only filter by query if not empty
        if (!empty($query)) {
            $unitsQuery->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('code', 'LIKE', "%{$query}%")
                  ->orWhere('city', 'LIKE', "%{$query}%");
            });
        }
        
        $units = $unitsQuery->with('network', 'unitType')
            ->limit(10)
            ->get()
            ->map(function($unit) {
                return [
                    'id' => 'unit_' . $unit->id,
                    'name' => $unit->name,
                    'type' => $unit->unitType->display_name ?? 'Hospital',
                    'address' => $unit->city . ($unit->state ? ', ' . $unit->state : ''),
                    'full_display' => $unit->name . ' (' . $unit->code . ') - ' . $unit->city,
                    'category' => 'Hospitais do Sistema',
                ];
            });

        // Combine results - only destinations (transfer destinations) and hospital units
        $results = $destinations->concat($units);
        
        \Log::info('=== DEBUG: Transfer destinations results', [
            'destinations_count' => $destinations->count(),
            'units_count' => $units->count(),
            'total_results' => $results->count(),
            'results' => $results->toArray()
        ]);
        
        return response()->json($results);
    }
}