@extends('layouts.app')

@section('title', 'Histórico de Movimentações')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Histórico de Movimentações</h2>
                <p class="text-gray-600 mt-1">Registro completo de admissões, transferências e altas</p>
            </div>
            <div class="flex space-x-3">
                <button onclick="exportMovements()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">
                    Exportar
                </button>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Data Inicial</label>
                <input type="date" name="start_date" value="{{ request('start_date', now()->subWeeks(2)->format('Y-m-d')) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Data Final</label>
                <input type="date" name="end_date" value="{{ request('end_date', now()->format('Y-m-d')) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Movimento</label>
                <select name="movement_type" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">Todos</option>
                    <option value="admissao" {{ request('movement_type') == 'admissao' ? 'selected' : '' }}>Admissão</option>
                    <option value="transferencia_interna" {{ request('movement_type') == 'transferencia_interna' ? 'selected' : '' }}>Transferência Interna</option>
                    <option value="transferencia_externa" {{ request('movement_type') == 'transferencia_externa' ? 'selected' : '' }}>Transferência Externa</option>
                    <option value="alta" {{ request('movement_type') == 'alta' ? 'selected' : '' }}>Alta</option>
                    <option value="obito" {{ request('movement_type') == 'obito' ? 'selected' : '' }}>Óbito</option>
                    <option value="evasao" {{ request('movement_type') == 'evasao' ? 'selected' : '' }}>Evasão</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Total Movements -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Movimentações</p>
                    <p class="text-2xl font-bold text-gray-900" id="total-movements">-</p>
                </div>
            </div>
        </div>

        <!-- Admissions -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Admissões</p>
                    <p class="text-2xl font-bold text-gray-900" id="admissions-count">-</p>
                </div>
            </div>
        </div>

        <!-- Transfers -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Transferências</p>
                    <p class="text-2xl font-bold text-gray-900" id="transfers-count">-</p>
                </div>
            </div>
        </div>

        <!-- Discharges -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Altas</p>
                    <p class="text-2xl font-bold text-gray-900" id="discharges-count">-</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Movements Timeline -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Timeline de Movimentações</h3>
        </div>
        
        <div class="divide-y divide-gray-200" id="movements-timeline">
            <!-- Timeline items will be loaded here -->
            <div class="p-6 text-center text-gray-500">
                Carregando movimentações...
            </div>
        </div>
    </div>
</div>

<script>
// Load movements data
function loadMovements() {
    const params = new URLSearchParams(window.location.search);
    
    fetch(`/api/movements?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            updateStatistics(data.statistics);
            updateTimeline(data.movements);
        })
        .catch(error => {
            console.error('Error loading movements:', error);
            document.getElementById('movements-timeline').innerHTML = 
                '<div class="p-6 text-center text-red-500">Erro ao carregar movimentações</div>';
        });
}

function updateStatistics(stats) {
    document.getElementById('total-movements').textContent = stats.total || 0;
    document.getElementById('admissions-count').textContent = stats.admissions || 0;
    document.getElementById('transfers-count').textContent = stats.transfers || 0;
    document.getElementById('discharges-count').textContent = stats.discharges || 0;
}

function updateTimeline(movements) {
    const timeline = document.getElementById('movements-timeline');
    
    if (movements.length === 0) {
        timeline.innerHTML = '<div class="p-6 text-center text-gray-500">Nenhuma movimentação encontrada</div>';
        return;
    }
    
    timeline.innerHTML = movements.map(movement => `
        <div class="p-6 hover:bg-gray-50">
            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center" 
                         style="background-color: ${getMovementColor(movement.movement_type)}20; color: ${getMovementColor(movement.movement_type)}">
                        ${getMovementIcon(movement.movement_type)}
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">
                                ${formatMovementType(movement.movement_type)}
                            </p>
                            <p class="text-sm text-gray-500">
                                ${movement.patient_name}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-900">
                                ${formatDateTime(movement.movement_date)}
                            </p>
                        </div>
                    </div>
                    <div class="mt-2 text-sm text-gray-600">
                        ${formatMovementDetails(movement)}
                    </div>
                    ${movement.reason ? `
                        <div class="mt-2 text-sm text-gray-500 italic">
                            "${movement.reason}"
                        </div>
                    ` : ''}
                </div>
            </div>
        </div>
    `).join('');
}

function getMovementColor(type) {
    const colors = {
        'admissao': '#10b981',
        'transferencia_interna': '#3b82f6',
        'transferencia_externa': '#f59e0b',
        'alta': '#10b981',
        'obito': '#6b7280',
        'evasao': '#ef4444'
    };
    return colors[type] || '#6b7280';
}

function getMovementIcon(type) {
    const icons = {
        'admissao': '↓',
        'transferencia_interna': '⟷',
        'transferencia_externa': '↗',
        'alta': '↑',
        'obito': '✕',
        'evasao': '⚠'
    };
    return icons[type] || '•';
}

function formatMovementType(type) {
    const types = {
        'admissao': 'Admissão',
        'transferencia_interna': 'Transferência Interna',
        'transferencia_externa': 'Transferência Externa',
        'alta': 'Alta Médica',
        'obito': 'Óbito',
        'evasao': 'Evasão'
    };
    return types[type] || type;
}

function formatMovementDetails(movement) {
    let details = [];
    
    if (movement.from_bed) {
        details.push(`De: ${movement.from_bed_sector} - Leito ${movement.from_bed_number}`);
    }
    
    if (movement.to_bed) {
        details.push(`Para: ${movement.to_bed_sector} - Leito ${movement.to_bed_number}`);
    }
    
    if (movement.responsible_user) {
        details.push(`Por: ${movement.responsible_user}`);
    }
    
    return details.join(' • ');
}

function formatDateTime(dateTime) {
    const date = new Date(dateTime);
    return date.toLocaleString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function exportMovements() {
    const params = new URLSearchParams(window.location.search);
    params.append('export', 'excel');
    window.open(`/movements/export?${params.toString()}`, '_blank');
}

// Load data on page load
document.addEventListener('DOMContentLoaded', loadMovements);
</script>
@endsection