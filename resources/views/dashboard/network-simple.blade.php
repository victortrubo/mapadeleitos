@extends('layouts.network')

@section('title', 'Dashboard da Rede - Sistema de Gestão de Leitos')
@section('page-title', 'Dashboard da Rede')
@section('page-description', 'Visão geral de todas as unidades da rede')

@section('content')
<div class="space-y-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-4">Dashboard da Rede</h1>
        <p>Total de redes: {{ $networkStats->count() }}</p>
    </div>

    @foreach($networkStats as $networkData)
        @php 
            $network = $networkData['network'];
            $stats = $networkData['stats'];
        @endphp
        
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">{{ $network->name }}</h2>
            <p class="mb-2">Código: {{ $network->code }}</p>
            <p class="mb-4">Tipo: {{ $network->organization_type }}</p>
            
            <div class="grid grid-cols-4 gap-4 mb-6">
                <div class="bg-blue-50 p-4 rounded">
                    <div class="text-2xl font-bold text-blue-600">{{ $stats['total_units'] }}</div>
                    <div class="text-sm text-gray-600">Total Unidades</div>
                </div>
                <div class="bg-green-50 p-4 rounded">
                    <div class="text-2xl font-bold text-green-600">{{ $stats['active_units'] }}</div>
                    <div class="text-sm text-gray-600">Unidades Ativas</div>
                </div>
                <div class="bg-yellow-50 p-4 rounded">
                    <div class="text-2xl font-bold text-yellow-600">{{ $stats['total_beds'] }}</div>
                    <div class="text-sm text-gray-600">Total Leitos</div>
                </div>
                <div class="bg-red-50 p-4 rounded">
                    <div class="text-2xl font-bold text-red-600">{{ $stats['occupied_beds'] }}</div>
                    <div class="text-sm text-gray-600">Leitos Ocupados</div>
                </div>
            </div>

            <h3 class="text-lg font-semibold mb-4">Unidades ({{ $network->units->count() }})</h3>
            
            @if($network->units->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($network->units as $unit)
                        <div class="border rounded-lg p-4 hover:bg-gray-50 cursor-pointer group" 
                             onclick="window.location.href='{{ route('dashboard.unit', $unit) }}'">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    @php 
                                        $unitType = \App\Models\UnitType::where('code', $unit->unit_type)->first();
                                        $typeColor = $unitType->color ?? '#3B82F6';
                                        $typeIcon = $unitType->icon ?? 'fas fa-hospital';
                                    @endphp
                                    <div class="w-10 h-10 text-white rounded-lg flex items-center justify-center text-sm font-bold mr-3" 
                                         style="background-color: {{ $typeColor }}">
                                        <i class="{{ $typeIcon }}"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold group-hover:text-blue-600 transition-colors">{{ $unit->name }}</h4>
                                        <p class="text-sm text-gray-600">{{ $unit->code }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $unitType->badge_color ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $unitType->display_name ?? 'Unidade' }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-sm text-gray-500 space-y-1">
                                <p class="flex items-center">
                                    <i class="fas fa-map-marker-alt w-4 mr-2"></i>
                                    {{ $unit->city }}, {{ $unit->state }}
                                </p>
                                <p class="flex items-center">
                                    <i class="fas fa-circle w-2 mr-3 {{ $unit->active ? 'text-green-400' : 'text-red-400' }}"></i>
                                    {{ $unit->active ? 'Ativa' : 'Inativa' }}
                                </p>
                                @php $unitStats = $unit->occupancy_stats; @endphp
                                <p class="flex items-center">
                                    <i class="fas fa-bed w-4 mr-2"></i>
                                    {{ $unitStats['occupied_beds'] }}/{{ $unitStats['total_beds'] }} leitos
                                    <span class="ml-2 text-xs {{ $unitStats['occupancy_rate'] > 85 ? 'text-red-600' : ($unitStats['occupancy_rate'] > 70 ? 'text-yellow-600' : 'text-green-600') }}">
                                        ({{ $unitStats['occupancy_rate'] }}%)
                                    </span>
                                </p>
                            </div>
                            <div class="mt-3 pt-3 border-t border-gray-200">
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <span>{{ $unitStats['total_beds'] > 0 ? 'Operacional' : 'Sem leitos' }}</span>
                                    <span class="group-hover:text-blue-600 transition-colors">
                                        Entrar na Unidade →
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">Nenhuma unidade encontrada nesta rede.</p>
            @endif
        </div>
    @endforeach

    @if($networkStats->isEmpty())
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <h3 class="text-xl font-semibold text-gray-700 mb-4">Nenhuma rede encontrada</h3>
            <p class="text-gray-500">Você não tem acesso a nenhuma rede no momento.</p>
        </div>
    @endif
</div>
@endsection