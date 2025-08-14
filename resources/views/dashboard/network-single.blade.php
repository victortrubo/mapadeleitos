@extends('layouts.network')

@section('title', 'Dashboard da Rede - Sistema de Gestão de Leitos')
@section('page-title', 'Dashboard da Rede')
@section('page-description', 'Gestão centralizada de todas as unidades')

@section('content')
<div class="space-y-8">
    <!-- Network Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-700 rounded-2xl shadow-xl p-8 text-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-xl flex items-center justify-center text-white font-bold text-2xl bg-white/20 backdrop-blur">
                    🏥
                </div>
                <div>
                    <h1 class="text-3xl font-bold">{{ $networkStats['network']->name }}</h1>
                    <p class="text-indigo-100 text-lg">{{ $networkStats['network']->description }}</p>
                    <div class="flex items-center mt-2 space-x-4">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                            <span class="text-sm text-indigo-100">Sistema Online</span>
                        </div>
                        <div class="text-indigo-100 text-sm">{{ now()->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </div>
            <div class="hidden lg:block">
                <div class="bg-white/10 backdrop-blur rounded-xl p-6">
                    <div class="text-center">
                        <div class="text-4xl font-bold">{{ $networkStats['stats']['active_units'] }}</div>
                        <div class="text-indigo-100 text-sm mt-1">Unidades Ativas</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Network Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-hospital text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $networkStats['stats']['active_units'] }}</div>
                    <div class="text-sm text-gray-600">Unidades Ativas</div>
                    <div class="text-xs text-gray-400 mt-1">{{ $networkStats['stats']['total_units'] }} total</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-bed text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $networkStats['stats']['total_beds'] }}</div>
                    <div class="text-sm text-gray-600">Total de Leitos</div>
                    <div class="text-xs text-gray-400 mt-1">{{ $networkStats['stats']['available_beds'] }} disponíveis</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-lg">
                    <i class="fas fa-user-injured text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $networkStats['stats']['occupied_beds'] }}</div>
                    <div class="text-sm text-gray-600">Leitos Ocupados</div>
                    <div class="text-xs text-gray-400 mt-1">{{ $networkStats['stats']['maintenance_beds'] }} em manutenção</div>
                </div>
            </div>
        </div>

        <a href="{{ route('reports.network') }}" class="block">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md hover:border-blue-300 transition-all duration-200 cursor-pointer">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-lg">
                        <i class="fas fa-percentage text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <div class="text-2xl font-bold text-gray-900">{{ $networkStats['stats']['occupancy_rate'] }}%</div>
                        <div class="text-sm text-gray-600">Taxa de Ocupação Geral</div>
                        <div class="text-xs text-blue-600 font-medium mt-1 hover:text-blue-800">
                            <i class="fas fa-chart-line mr-1"></i>Ver Relatório Consolidado →
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Patient and Clinical Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-indigo-100 rounded-lg">
                    <i class="fas fa-users text-indigo-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $networkStats['stats']['active_patients'] }}</div>
                    <div class="text-sm text-gray-600">Pacientes Internados</div>
                    <div class="text-xs text-gray-400 mt-1">Atualmente ativos</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i class="fas fa-lungs text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $networkStats['stats']['mechanical_ventilation_patients'] }}</div>
                    <div class="text-sm text-gray-600">Ventilação Mecânica</div>
                    <div class="text-xs text-gray-400 mt-1">{{ $networkStats['stats']['mechanical_ventilation_rate'] }}% dos internados</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-orange-100 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-orange-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $networkStats['stats']['critical_patients'] }}</div>
                    <div class="text-sm text-gray-600">Pacientes Críticos</div>
                    <div class="text-xs text-gray-400 mt-1">> 10 dias internados</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-teal-100 rounded-lg">
                    <i class="fas fa-calendar-alt text-teal-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $networkStats['stats']['average_stay_days'] }}</div>
                    <div class="text-sm text-gray-600">Permanência Média</div>
                    <div class="text-xs text-gray-400 mt-1">Dias por internação</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Units Section -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
        <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        Unidades da Rede ({{ $networkStats['network']->units->count() }})
                    </h2>
                    <p class="text-gray-600">Gerencie todas as unidades de saúde</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('reports.network') }}" 
                       class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                        <i class="fas fa-chart-line mr-2"></i>
                        Relatório da Rede
                    </a>
                    @can('units.create')
                    <a href="{{ route('units.create') }}?network_id={{ $networkStats['network']->id }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                        <i class="fas fa-plus mr-2"></i>
                        Nova Unidade
                    </a>
                    @endcan
                </div>
            </div>
        </div>

        <div class="p-8">
            @if($networkStats['network']->units->count() > 0)
                @php
                    // Group units by type
                    $unitsByType = $networkStats['network']->units->groupBy('unit_type');
                    $unitTypes = \App\Models\UnitType::whereIn('code', $unitsByType->keys())->get()->keyBy('code');
                @endphp
                
                @foreach($unitsByType as $typeCode => $unitsOfType)
                    @php
                        $unitType = $unitTypes->get($typeCode);
                        $typeColor = $unitType->color ?? '#3B82F6';
                        $typeIcon = $unitType->icon ?? 'fas fa-hospital';
                        $typeName = $unitType->display_name ?? 'Unidades';
                        $typeDescription = $unitType->description ?? 'Unidades de saúde';
                    @endphp
                    
                    <!-- Type Section Header -->
                    <div class="mb-8">
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="w-12 h-12 text-white rounded-xl flex items-center justify-center text-xl shadow-lg" 
                                 style="background-color: {{ $typeColor }}">
                                <i class="{{ $typeIcon }}"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">{{ $typeName }}</h3>
                                <p class="text-gray-600">{{ $typeDescription }} ({{ $unitsOfType->count() }} {{ $unitsOfType->count() == 1 ? 'unidade' : 'unidades' }})</p>
                            </div>
                        </div>
                        
                        <!-- Units Grid for this type -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($unitsOfType as $unit)
                                <div class="border border-gray-200 rounded-xl p-6 hover:border-blue-300 hover:shadow-md transition-all duration-200 cursor-pointer group" 
                                     onclick="window.location.href='{{ route('dashboard.unit', $unit) }}'">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 text-white rounded-xl flex items-center justify-center text-lg mr-4" 
                                                 style="background-color: {{ $typeColor }}">
                                                <i class="{{ $typeIcon }}"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                                                    {{ $unit->name }}
                                                </h4>
                                                <p class="text-sm text-gray-600">{{ $unit->code }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $unitType->badge_color ?? 'bg-gray-100 text-gray-800' }}">
                                                {{ $unitType->display_name ?? 'Unidade' }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="space-y-3">
                                        @php $unitStats = $unit->occupancy_stats; @endphp
                                        
                                        <!-- Location and Status -->
                                        <div class="flex items-center justify-between text-sm">
                                            <span class="flex items-center text-gray-600">
                                                <i class="fas fa-map-marker-alt w-4 mr-2"></i>
                                                {{ $unit->city }}, {{ $unit->state }}
                                            </span>
                                            <span class="flex items-center">
                                                <div class="w-2 h-2 rounded-full mr-2 {{ $unit->active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                                                <span class="text-xs {{ $unit->active ? 'text-green-600' : 'text-red-600' }}">
                                                    {{ $unit->active ? 'Ativa' : 'Inativa' }}
                                                </span>
                                            </span>
                                        </div>

                                        <!-- Bed Statistics -->
                                        <div>
                                            <div class="flex justify-between items-center mb-2">
                                                <span class="text-sm text-gray-600">Ocupação de Leitos</span>
                                                <span class="text-sm font-medium">{{ $unitStats['occupied_beds'] }}/{{ $unitStats['total_beds'] }}</span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="h-2 rounded-full transition-all duration-300 {{ $unitStats['occupancy_rate'] > 85 ? 'bg-red-500' : ($unitStats['occupancy_rate'] > 70 ? 'bg-yellow-500' : 'bg-green-500') }}" 
                                                     style="width: {{ $unitStats['occupancy_rate'] }}%"></div>
                                            </div>
                                            <div class="flex justify-between items-center mt-1">
                                                <span class="text-xs text-gray-500">
                                                    {{ $unitStats['available_beds'] }} disponíveis
                                                </span>
                                                <span class="text-xs font-medium {{ $unitStats['occupancy_rate'] > 85 ? 'text-red-600' : ($unitStats['occupancy_rate'] > 70 ? 'text-yellow-600' : 'text-green-600') }}">
                                                    {{ $unitStats['occupancy_rate'] }}%
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Quick Actions -->
                                        <div class="pt-3 border-t border-gray-100">
                                            <div class="flex items-center justify-between">
                                                <div class="flex space-x-4 text-xs text-gray-500">
                                                    <span>{{ $unit->active_patients_count ?? 0 }} pacientes</span>
                                                    <span>{{ $unit->critical_alerts_count ?? 0 }} alertas</span>
                                                </div>
                                                <span class="text-xs text-blue-600 group-hover:text-blue-800 font-medium transition-colors">
                                                    Gerenciar →
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <!-- Add New Unit Card -->
                @can('units.create')
                <div class="mt-8">
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 hover:border-blue-400 hover:bg-blue-50 transition-all duration-200 cursor-pointer flex items-center justify-center"
                         onclick="window.location.href='{{ route('units.create') }}?network_id={{ $networkStats['network']->id }}'">
                        <div class="text-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-plus text-blue-600 text-xl"></i>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-2">Adicionar Unidade</h3>
                            <p class="text-sm text-gray-600">Criar nova unidade na rede</p>
                        </div>
                    </div>
                    @endcan
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-hospital text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Nenhuma unidade cadastrada</h3>
                    <p class="text-gray-600 mb-8">Comece criando sua primeira unidade de saúde</p>
                    @can('units.create')
                    <a href="{{ route('units.create') }}?network_id={{ $networkStats['network']->id }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>
                        Criar Primeira Unidade
                    </a>
                    @endcan
                </div>
            @endif
        </div>
    </div>
</div>
@endsection