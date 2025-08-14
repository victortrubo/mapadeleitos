@extends('layouts.app')

@section('title', 'Dashboard da Rede - Sistema de Gestão de Leitos')
@section('page-title', 'Dashboard da Rede')
@section('page-description', 'Visão geral de todas as unidades da rede')

@section('content')
<div class="space-y-8">
    <!-- Network Overview Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-700 rounded-2xl shadow-xl p-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Dashboard da Rede</h1>
                <p class="text-indigo-100 text-lg">Visão geral de todas as unidades • {{ now()->format('d/m/Y H:i') }}</p>
                <div class="flex items-center mt-4 space-x-6">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                        <span class="text-sm text-indigo-100">{{ $networkStats->sum(fn($n) => $n['stats']['active_units']) }} Unidades Ativas</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-yellow-400 rounded-full"></div>
                        <span class="text-sm text-indigo-100">{{ $networkStats->sum(fn($n) => $n['stats']['total_beds']) }} Leitos Totais</span>
                    </div>
                </div>
            </div>
            <div class="hidden lg:block">
                <div class="bg-white/10 backdrop-blur rounded-xl p-6">
                    <div class="text-center">
                        @php 
                            $totalBeds = $networkStats->sum(fn($n) => $n['stats']['total_beds']);
                            $occupiedBeds = $networkStats->sum(fn($n) => $n['stats']['occupied_beds']);
                            $globalOccupancy = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 1) : 0;
                        @endphp
                        <div class="text-4xl font-bold">{{ $globalOccupancy }}%</div>
                        <div class="text-indigo-100 text-sm mt-1">Ocupação Global</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @foreach($networkStats as $networkData)
        @php 
            $network = $networkData['network'];
            $stats = $networkData['stats'];
        @endphp
        
        <!-- Network Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
            <!-- Network Header -->
            <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-lg" style="background-color: {{ $network->primary_color }}">
                            {{ substr($network->name, 0, 2) }}
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">{{ $network->name }}</h2>
                            <p class="text-gray-600">{{ $network->code }} • {{ $network->type_display_name }}</p>
                            <div class="flex items-center mt-1 space-x-4">
                                <span class="text-sm text-gray-500">🏥 Organismo de Saúde</span>
                                @if($network->city && $network->state)
                                <span class="text-sm text-gray-500">📍 {{ $network->city }}, {{ $network->state }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-3xl font-bold text-gray-900">{{ $stats['active_units'] }}/{{ $stats['total_units'] }}</div>
                        <div class="text-sm text-gray-600">Unidades Ativas</div>
                        <div class="mt-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $network->type_badge_color }}">
                                {{ $network->type_display_name }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Network Statistics -->
            <div class="px-8 py-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ $stats['total_beds'] }}</div>
                        <div class="text-sm text-gray-600">Total de Leitos</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-red-600">{{ $stats['occupied_beds'] }}</div>
                        <div class="text-sm text-gray-600">Leitos Ocupados</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600">{{ $stats['available_beds'] }}</div>
                        <div class="text-sm text-gray-600">Leitos Disponíveis</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-yellow-600">{{ $stats['occupancy_rate'] }}%</div>
                        <div class="text-sm text-gray-600">Taxa de Ocupação</div>
                    </div>
                </div>

                <!-- Units Grid -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        Unidades da Rede ({{ $network->units->count() }})
                    </h3>
                    @if($network->units->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($network->units as $unit)
                                @php 
                                    $unitStats = $unit->occupancy_stats; 
                                @endphp
                                <div class="bg-gray-50 rounded-xl p-6 hover:bg-gray-100 transition-all duration-200 cursor-pointer group" 
                                     onclick="enterUnit({{ $unit->id }})">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-12 h-12 rounded-lg flex items-center justify-center text-white font-semibold" 
                                                 style="background-color: {{ $unit->primary_color ?? '#3B82F6' }}">
                                                {{ substr($unit->code ?? 'UN', -2) }}
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">
                                                    {{ $unit->name }}
                                                </h4>
                                                <p class="text-sm text-gray-600">{{ $unit->code }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="flex items-center space-x-2">
                                                <div class="w-3 h-3 rounded-full {{ $unit->active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                                                <span class="text-xs text-gray-500">{{ $unit->active ? 'Ativa' : 'Inativa' }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="space-y-3">
                                        <!-- Bed Statistics -->
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm text-gray-600">Leitos</span>
                                            <span class="text-sm font-medium">{{ $unitStats['occupied_beds'] ?? 0 }}/{{ $unitStats['total_beds'] ?? 0 }}</span>
                                        </div>

                                        <!-- Occupancy Progress Bar -->
                                        <div>
                                            @php $occupancyRate = $unitStats['occupancy_rate'] ?? 0; @endphp
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="text-xs text-gray-500">Ocupação</span>
                                                <span class="text-xs font-medium {{ $occupancyRate > 85 ? 'text-red-600' : ($occupancyRate > 70 ? 'text-yellow-600' : 'text-green-600') }}">
                                                    {{ $occupancyRate }}%
                                                </span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="h-2 rounded-full transition-all duration-300 {{ $occupancyRate > 85 ? 'bg-red-500' : ($occupancyRate > 70 ? 'bg-yellow-500' : 'bg-green-500') }}" 
                                                     style="width: {{ $occupancyRate }}%"></div>
                                            </div>
                                        </div>

                                        <!-- Quick Stats -->
                                        <div class="flex justify-between text-xs text-gray-500 pt-2 border-t border-gray-200">
                                            <span>{{ $unit->active_patients_count ?? 0 }} pacientes</span>
                                            <span>{{ $unit->critical_alerts_count ?? 0 }} alertas</span>
                                        </div>

                                        <!-- Address -->
                                        <div class="text-xs text-gray-500 truncate">
                                            📍 {{ $unit->city ?? 'Cidade' }}, {{ $unit->state ?? 'Estado' }}
                                        </div>
                                    </div>

                                    <!-- Enter Unit Button (appears on hover) -->
                                    <div class="mt-4 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                        <div class="bg-blue-600 text-white text-center py-2 rounded-lg text-sm font-medium">
                                            Entrar na Unidade →
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-hospital text-3xl mb-2"></i>
                            <p>Nenhuma unidade cadastrada nesta rede</p>
                        </div>
                    @endif
                </div>

                    <!-- Create New Unit Card (for admins) -->
                    @can('units.create')
                    <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl p-6 hover:border-blue-400 hover:bg-blue-50 transition-all duration-200 cursor-pointer flex items-center justify-center"
                         onclick="createNewUnit({{ $network->id }})">
                        <div class="text-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-plus text-blue-600 text-xl"></i>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">Nova Unidade</h3>
                            <p class="text-sm text-gray-600">Criar unidade na rede</p>
                        </div>
                    </div>
                    @endcan
                </div>
            </div>
        </div>
    @endforeach

    @if($networkStats->isEmpty())
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-network-wired text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Nenhuma rede encontrada</h3>
            <p class="text-gray-600 mb-8">Você ainda não tem acesso a nenhuma rede de saúde.</p>
            @can('networks.create')
            <button onclick="createNewNetwork()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium">
                Criar Nova Rede
            </button>
            @endcan
        </div>
    @endif
</div>

<script>
// Enter specific unit dashboard
function enterUnit(unitId) {
    window.location.href = `/dashboard/unit/${unitId}`;
}

// Create new unit
function createNewUnit(networkId) {
    window.location.href = `/units/create?network_id=${networkId}`;
}

// Create new network (for super admins)
function createNewNetwork() {
    window.location.href = '/networks/create';
}

// Auto-refresh every 60 seconds
setInterval(() => {
    window.location.reload();
}, 60000);

// Add entrance animations
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.bg-white');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 200);
    });
});
</script>
@endsection