<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Network;
use App\Models\Unit;
use App\Models\Sector;
use App\Models\Bed;

class NetworkController extends Controller
{
    // Laravel 12 doesn't support middleware in constructor - moved to routes

    /**
     * Display a listing of networks
     */
    public function index(Request $request)
    {
        $query = Network::with(['units'])
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%")
                  ->orWhere('city', 'like', "%{$request->search}%");
            })
            ->when($request->organization_type, function ($q) use ($request) {
                $q->where('organization_type', $request->organization_type);
            })
            ->when($request->has('active'), function ($q) use ($request) {
                $q->where('active', $request->boolean('active'));
            });

        $networks = $query->paginate(20)->withQueryString();
        
        $organizationTypes = ['public', 'private', 'mixed'];

        return view('networks.index', compact('networks', 'organizationTypes'));
    }

    /**
     * Show the form for creating a new network
     */
    public function create()
    {
        return view('networks.create');
    }

    /**
     * Store a newly created network
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:networks|max:50',
            'description' => 'nullable|string|max:1000',
            'organization_type' => 'required|in:public,private,mixed',
            'cnpj' => 'nullable|string|max:18',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|size:2',
            'zip_code' => 'nullable|string|max:10',
            'active' => 'boolean',
        ]);

        $networkData = $request->except(['_token']);
        $networkData['active'] = $request->boolean('active', true);

        $network = Network::create($networkData);

        return redirect()->route('networks.index')->with('success', 'Rede criada com sucesso!');
    }

    /**
     * Display the specified network
     */
    public function show(Network $network)
    {
        $network->load(['units.sectors', 'units.beds', 'units.patients']);
        
        return view('networks.show', compact('network'));
    }

    /**
     * Show the form for editing the specified network
     */
    public function edit(Network $network)
    {
        return view('networks.edit', compact('network'));
    }

    /**
     * Update the specified network
     */
    public function update(Request $request, Network $network)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:networks,code,' . $network->id,
            'description' => 'nullable|string|max:1000',
            'organization_type' => 'required|in:public,private,mixed',
            'cnpj' => 'nullable|string|max:18',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|size:2',
            'zip_code' => 'nullable|string|max:10',
            'active' => 'boolean',
        ]);

        $networkData = $request->except(['_token', '_method']);
        $networkData['active'] = $request->boolean('active', true);

        $network->update($networkData);

        return redirect()->route('networks.index')->with('success', 'Rede atualizada com sucesso!');
    }

    /**
     * Remove the specified network
     */
    public function destroy(Network $network)
    {
        // Check if network has units
        if ($network->units()->count() > 0) {
            return redirect()->route('networks.index')
                ->with('error', 'Não é possível excluir uma rede que possui unidades associadas!');
        }

        $network->delete();

        return redirect()->route('networks.index')->with('success', 'Rede excluída com sucesso!');
    }

    /**
     * Get networks for API
     */
    public function getNetworks(Request $request)
    {
        $query = Network::active()->select(['id', 'name', 'code', 'city', 'organization_type']);
        
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
        }

        if ($request->organization_type) {
            $query->where('organization_type', $request->organization_type);
        }

        $networks = $query->limit(50)->get();

        return response()->json($networks);
    }

    /**
     * Get network statistics
     */
    public function getStats(Network $network)
    {
        return response()->json($network->network_stats);
    }

    /**
     * Show form for creating beds at network level
     */
    public function createBeds()
    {
        $units = Unit::with('sectors')->active()->get();
        
        return view('networks.beds.create', compact('units'));
    }

    /**
     * Store beds created at network level
     */
    public function storeBeds(Request $request)
    {
        $request->validate([
            'beds' => 'required|array|min:1',
            'beds.*.unit_id' => 'required|exists:units,id',
            'beds.*.sector_name' => 'required|string|max:255',
            'beds.*.sector_color' => 'required|string|max:7',
            'beds.*.quantity' => 'required|integer|min:1|max:100',
            'beds.*.type' => 'required|in:standard,icu,isolation',
        ]);

        $totalBedsCreated = 0;
        $sectorsCreated = [];
        $sectorsAlreadyExisted = [];
        $errors = [];

        foreach ($request->beds as $bedConfig) {
            $unit = Unit::find($bedConfig['unit_id']);
            
            // Check if sector already exists in this unit
            $sector = Sector::where('unit_id', $unit->id)
                           ->where('name', $bedConfig['sector_name'])
                           ->first();
                           
            if (!$sector) {
                // Create new sector
                $sector = Sector::create([
                    'unit_id' => $unit->id,
                    'name' => $bedConfig['sector_name'],
                    'code' => strtoupper($unit->code . '_' . str_replace(' ', '_', $bedConfig['sector_name'])),
                    'description' => "Setor {$bedConfig['sector_name']} da {$unit->name}",
                    'color' => $bedConfig['sector_color'],
                    'active' => true,
                ]);
                
                $sectorStatus = "✅ NOVA ALA CRIADA";
            } else {
                // Sector already exists
                $sectorsAlreadyExisted[] = "Ala/Setor '{$bedConfig['sector_name']}' já existia na {$unit->name}";
                
                // Update existing sector color if different
                if ($sector->color !== $bedConfig['sector_color']) {
                    $sector->update(['color' => $bedConfig['sector_color']]);
                }
                
                $sectorStatus = "⚠️  ALA JÁ EXISTIA";
            }

            // Get existing bed count for this sector to continue numbering
            $existingBedCount = Bed::where('sector_id', $sector->id)->count();
            
            // Create beds for this sector
            $bedsCreatedInThisSector = 0;
            for ($i = 1; $i <= $bedConfig['quantity']; $i++) {
                $bedNumber = str_pad($existingBedCount + $i, 2, '0', STR_PAD_LEFT);
                
                Bed::create([
                    'unit_id' => $unit->id,
                    'sector_id' => $sector->id,
                    'number' => $bedNumber,
                    'type' => $bedConfig['type'],
                    'status' => 'disponivel',
                    'active' => true,
                ]);
                
                $totalBedsCreated++;
                $bedsCreatedInThisSector++;
            }
            
            $sectorsCreated[] = "{$sectorStatus}: '{$bedConfig['sector_name']}' + {$bedsCreatedInThisSector} leitos na {$unit->name}";
        }

        // Build success message
        $message = "Processo concluído! Total: {$totalBedsCreated} leitos criados";
        if (count($sectorsAlreadyExisted) > 0) {
            $message .= " (" . count($sectorsAlreadyExisted) . " ala(s) já existiam)";
        }
        
        // Combine all details
        $allDetails = array_merge($sectorsCreated, $sectorsAlreadyExisted);
        
        return redirect()->route('networks.beds.create')
            ->with('success', $message)
            ->with('details', $allDetails);
    }
}