@extends('layouts.network')

@section('title', 'Gerenciar Unidades - Sistema de Gestão de Leitos')
@section('page-title', 'Gerenciar Unidades')
@section('page-description', 'Visualizar e gerenciar todas as unidades da rede')

@section('content')
<div class="space-y-6">
    <!-- Header with Actions -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Unidades</h1>
                <p class="text-gray-600 mt-1">{{ $units->count() }} unidades encontradas</p>
            </div>
            <div class="flex space-x-4">
                @can('units.create')
                <a href="{{ route('units.create') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Nova Unidade
                </a>
                @endcan
                <a href="{{ route('dashboard.network') }}" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                    Buscar
                </label>
                <input type="text" name="search" id="search" 
                       value="{{ request('search') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Nome ou código">
            </div>

            <div>
                <label for="network_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Rede
                </label>
                <select name="network_id" id="network_id" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todas as redes</option>
                    @foreach($networks as $network)
                        <option value="{{ $network->id }}" {{ request('network_id') == $network->id ? 'selected' : '' }}>
                            {{ $network->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="unit_type" class="block text-sm font-medium text-gray-700 mb-2">
                    Tipo
                </label>
                <select name="unit_type" id="unit_type" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todos os tipos</option>
                    @php $unitTypes = \App\Models\UnitType::active()->get(); @endphp
                    @foreach($unitTypes as $type)
                        <option value="{{ $type->code }}" {{ request('unit_type') == $type->code ? 'selected' : '' }}>
                            {{ $type->display_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                    Status
                </label>
                <select name="status" id="status" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todos</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Ativas</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inativas</option>
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button onclick="clearFilters()" type="button"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Limpar
                </button>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Units by Type -->
    @if($units->count() > 0)
        @php
            // Group units by type
            $unitsByType = $units->groupBy('unit_type');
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
            
            <!-- Type Section -->
            <div class="mb-8">
                <!-- Type Header -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 mb-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 text-white rounded-xl flex items-center justify-center text-xl shadow-lg" 
                             style="background-color: {{ $typeColor }}">
                            <i class="{{ $typeIcon }}"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">{{ $typeName }}</h2>
                            <p class="text-gray-600">{{ $typeDescription }} ({{ $unitsOfType->count() }} {{ $unitsOfType->count() == 1 ? 'unidade' : 'unidades' }})</p>
                        </div>
                    </div>
                </div>
                
                <!-- Units Grid for this type -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($unitsOfType as $unit)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                <!-- Unit Header -->
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            @php 
                                $unitType = \App\Models\UnitType::where('code', $unit->unit_type)->first();
                                $typeColor = $unitType->color ?? '#3B82F6';
                                $typeIcon = $unitType->icon ?? 'fas fa-hospital';
                            @endphp
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center text-white font-semibold text-lg" 
                                 style="background-color: {{ $typeColor }}">
                                <i class="{{ $typeIcon }}"></i>
                            </div>
                            <div>
                                <div class="flex items-center space-x-2 mb-1">
                                    <h3 class="font-semibold text-gray-900">{{ $unit->name }}</h3>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $unitType->badge_color ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $unitType->display_name ?? 'Unidade' }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600">{{ $unit->code }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 rounded-full {{ $unit->active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                            <span class="text-xs text-gray-500">{{ $unit->active ? 'Ativa' : 'Inativa' }}</span>
                        </div>
                    </div>

                    <div class="text-sm text-gray-600">
                        <p class="mb-1">
                            <i class="fas fa-network-wired w-4"></i>
                            {{ $unit->network->name }}
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-map-marker-alt w-4"></i>
                            {{ $unit->city }}, {{ $unit->state }}
                        </p>
                        @if($unit->phone)
                        <p>
                            <i class="fas fa-phone w-4"></i>
                            {{ $unit->phone }}
                        </p>
                        @endif
                    </div>
                </div>

                <!-- Unit Statistics -->
                <div class="p-6">
                    @php $stats = $unit->occupancy_stats; @endphp
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="text-center">
                            <div class="text-xl font-bold text-blue-600">{{ $stats['total_beds'] }}</div>
                            <div class="text-xs text-gray-600">Total Leitos</div>
                        </div>
                        <div class="text-center">
                            <div class="text-xl font-bold text-red-600">{{ $stats['occupied_beds'] }}</div>
                            <div class="text-xs text-gray-600">Ocupados</div>
                        </div>
                    </div>

                    <!-- Occupancy Progress -->
                    <div class="mb-4">
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-xs text-gray-500">Ocupação</span>
                            <span class="text-xs font-medium {{ $stats['occupancy_rate'] > 85 ? 'text-red-600' : ($stats['occupancy_rate'] > 70 ? 'text-yellow-600' : 'text-green-600') }}">
                                {{ $stats['occupancy_rate'] }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all duration-300 {{ $stats['occupancy_rate'] > 85 ? 'bg-red-500' : ($stats['occupancy_rate'] > 70 ? 'bg-yellow-500' : 'bg-green-500') }}" 
                                 style="width: {{ $stats['occupancy_rate'] }}%"></div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="flex justify-between text-xs text-gray-500 mb-4 pt-2 border-t border-gray-100">
                        <span>{{ $unit->active_patients_count }} pacientes</span>
                        <span>{{ $unit->critical_alerts_count }} alertas</span>
                    </div>

                    <!-- Actions -->
                    <div class="flex space-x-2">
                        <a href="{{ route('units.show', $unit) }}" 
                           class="flex-1 bg-gray-50 text-gray-600 text-center py-2 rounded-lg text-sm font-medium hover:bg-gray-100 transition-colors">
                            <i class="fas fa-eye mr-1"></i>
                            Detalhes
                        </a>
                        
                        <a href="{{ route('dashboard.unit', $unit) }}" 
                           class="flex-1 bg-blue-50 text-blue-600 text-center py-2 rounded-lg text-sm font-medium hover:bg-blue-100 transition-colors">
                            <i class="fas fa-tachometer-alt mr-1"></i>
                            Dashboard
                        </a>
                        
                        @can('units.edit')
                        <a href="{{ route('units.edit', $unit) }}" 
                           class="px-3 py-2 bg-yellow-50 text-yellow-600 rounded-lg text-sm font-medium hover:bg-yellow-100 transition-colors">
                            <i class="fas fa-edit"></i>
                        </a>
                        @endcan

                        @can('units.delete')
                        <button onclick="confirmDelete({{ $unit->id }}, '{{ $unit->name }}')"
                                class="px-3 py-2 bg-red-50 text-red-600 rounded-lg text-sm font-medium hover:bg-red-100 transition-colors">
                            <i class="fas fa-trash"></i>
                        </button>
                        @endcan
                    </div>
                </div>
            </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-hospital text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Nenhuma unidade encontrada</h3>
            <p class="text-gray-600 mb-6">
                @if(request()->anyFilled(['search', 'network_id', 'status']))
                    Nenhuma unidade corresponde aos filtros aplicados.
                @else
                    Ainda não há unidades cadastradas no sistema.
                @endif
            </p>
            @can('units.create')
            <a href="{{ route('units.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors inline-flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Criar Primeira Unidade
            </a>
            @endcan
        </div>
    @endif
    </div>

    <!-- Pagination -->
    @if($units->hasPages())
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        {{ $units->links() }}
    </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Confirmar Exclusão</h3>
                <p class="text-gray-600">Esta ação não pode ser desfeita.</p>
            </div>
        </div>
        
        <p class="text-gray-700 mb-6">
            Tem certeza que deseja excluir a unidade <strong id="unitName"></strong>?
            Todos os dados relacionados serão perdidos.
        </p>
        
        <div class="flex justify-end space-x-4">
            <button onclick="closeDeleteModal()" 
                    class="px-4 py-2 text-gray-600 hover:text-gray-800 font-medium">
                Cancelar
            </button>
            <form id="deleteForm" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-colors">
                    Excluir Unidade
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function confirmDelete(unitId, unitName) {
    document.getElementById('unitName').textContent = unitName;
    document.getElementById('deleteForm').action = `/units/${unitId}`;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

function clearFilters() {
    // Clear all form inputs
    document.getElementById('search').value = '';
    document.getElementById('network_id').selectedIndex = 0;
    document.getElementById('unit_type').selectedIndex = 0;
    document.getElementById('status').selectedIndex = 0;
    
    // Submit the form to clear filters
    document.querySelector('form').submit();
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDeleteModal();
    }
});

// Close modal on background click
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});
</script>
@endsection