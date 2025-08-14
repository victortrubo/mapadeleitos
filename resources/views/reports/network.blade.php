@extends('layouts.network')

@section('title', 'Relatório Consolidado da Rede - Sistema de Gestão de Leitos')
@section('page-title', 'Relatório da Rede')
@section('page-description', 'Análise consolidada de toda a rede de saúde')

@section('content')
<div class="space-y-8">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-700 rounded-2xl shadow-xl p-8 text-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-xl flex items-center justify-center text-white font-bold text-2xl bg-white/20 backdrop-blur">
                    📊
                </div>
                <div>
                    <h1 class="text-3xl font-bold">Relatório Consolidado da Rede</h1>
                    <p class="text-blue-100 text-lg">{{ $network->name }}</p>
                    <div class="flex items-center mt-2 space-x-4">
                        <div class="text-blue-100 text-sm">{{ now()->format('d/m/Y H:i') }}</div>
                        <div class="text-blue-100 text-sm">• {{ $networkStats['active_units'] }} unidades ativas</div>
                    </div>
                </div>
            </div>
            <div class="hidden lg:block">
                <div class="bg-white/10 backdrop-blur rounded-xl p-6">
                    <div class="text-center">
                        <div class="text-4xl font-bold">{{ $networkStats['occupancy_rate'] }}%</div>
                        <div class="text-blue-100 text-sm mt-1">Taxa de Ocupação Geral</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Tabs -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex">
                <button onclick="showNetworkTab('overview')" 
                        class="network-tab active flex-1 py-4 px-6 text-center border-b-2 border-blue-500 text-blue-600 font-medium">
                    Visão Geral
                </button>
                <button onclick="showNetworkTab('epidemiological')" 
                        class="network-tab flex-1 py-4 px-6 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                    Perfil Epidemiológico
                </button>
                <button onclick="showNetworkTab('stay_duration')" 
                        class="network-tab flex-1 py-4 px-6 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                    Taxa de Permanência
                </button>
                <button onclick="showNetworkTab('transfers')" 
                        class="network-tab flex-1 py-4 px-6 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                    Transferências
                </button>
                <button onclick="showNetworkTab('pendencies')" 
                        class="network-tab flex-1 py-4 px-6 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                    Pendências
                </button>
            </nav>
        </div>

        <!-- Period Filters Section -->
        <div class="p-6 bg-gray-50 border-b">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data Inicial</label>
                    <input type="date" id="network_start_date" 
                           value="{{ now()->subMonth()->format('Y-m-d') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data Final</label>
                    <input type="date" id="network_end_date" 
                           value="{{ now()->format('Y-m-d') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div class="flex items-end space-x-2">
                    <button onclick="loadNetworkReport()" 
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                        Atualizar Relatório
                    </button>
                    <button onclick="exportNetworkReport()" 
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-4-4m4 4l4-4m0 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </button>
                </div>
                <div class="text-right text-sm text-gray-500 flex items-end justify-end">
                    <div>
                        <div>Período aplicado a:</div>
                        <div class="font-medium" id="period-info">Todas as abas ativas</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Overview Tab -->
            <div id="overview-tab" class="tab-content">
                <div id="overview-content">
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Beds -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-bed text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $networkStats['total_beds'] }}</div>
                    <div class="text-sm text-gray-600">Total de Leitos</div>
                    <div class="text-xs text-gray-400 mt-1">{{ $networkStats['available_beds'] }} disponíveis</div>
                </div>
            </div>
        </div>

        <!-- Active Patients -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $networkStats['active_patients'] }}</div>
                    <div class="text-sm text-gray-600">Pacientes Internados</div>
                    <div class="text-xs text-gray-400 mt-1">Atualmente ativos</div>
                </div>
            </div>
        </div>

        <!-- Mechanical Ventilation -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i class="fas fa-lungs text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $networkStats['mechanical_ventilation_patients'] }}</div>
                    <div class="text-sm text-gray-600">Ventilação Mecânica</div>
                    <div class="text-xs text-gray-400 mt-1">{{ $networkStats['mechanical_ventilation_rate'] }}% dos internados</div>
                </div>
            </div>
        </div>

        <!-- Critical Patients -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $networkStats['critical_patients'] }}</div>
                    <div class="text-sm text-gray-600">Pacientes Críticos</div>
                    <div class="text-xs text-gray-400 mt-1">> 10 dias internados</div>
                </div>
            </div>
        </div>
                    </div>

                                    <!-- Charts Section -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Occupancy Trend Chart -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Tendência de Ocupação (30 dias)</h3>
            <div class="h-64">
                <canvas id="occupancy-trend-chart"></canvas>
            </div>
        </div>

        <!-- Network Distribution Chart -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Distribuição da Rede</h3>
            <div class="h-64">
                <canvas id="network-distribution-chart"></canvas>
            </div>
        </div>
                    </div>

                                    <!-- Units Performance Table -->
                    <div class="bg-gray-50 rounded-xl p-6">
                        <div class="mb-4">
                            <h4 class="text-lg font-bold text-gray-900">Performance por Unidade</h4>
                            <p class="text-gray-600">Comparativo detalhado entre todas as unidades da rede</p>
                        </div>
                        <div class="bg-white rounded-lg overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unidade</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Leitos</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ocupação</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pacientes</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vent. Mecânica</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($unitsData as $unitData)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full flex items-center justify-center text-white font-medium" style="background-color: {{ $unitData['unit']->primary_color ?? '#3B82F6' }}">
                                        {{ substr($unitData['unit']->code, -2) }}
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $unitData['unit']->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $unitData['unit']->code }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ strtoupper($unitData['unit']->unit_type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex items-center">
                                <span class="font-medium">{{ $unitData['stats']['occupied_beds'] }}/{{ $unitData['stats']['total_beds'] }}</span>
                                <span class="ml-2 text-gray-500">({{ $unitData['stats']['available_beds'] }} livres)</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between text-sm mb-1">
                                        <span class="font-medium">{{ $unitData['stats']['occupancy_rate'] }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="h-2 rounded-full {{ $unitData['stats']['occupancy_rate'] > 85 ? 'bg-red-500' : ($unitData['stats']['occupancy_rate'] > 70 ? 'bg-yellow-500' : 'bg-green-500') }}" 
                                             style="width: {{ $unitData['stats']['occupancy_rate'] }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $unitData['stats']['active_patients'] ?? 0 }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex items-center">
                                <span class="font-medium">{{ $unitData['mechanical_ventilation'] }}</span>
                                @if($unitData['stats']['active_patients'] > 0)
                                <span class="ml-2 text-xs text-gray-500">
                                    ({{ round(($unitData['mechanical_ventilation'] / $unitData['stats']['active_patients']) * 100, 1) }}%)
                                </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $unitData['unit']->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $unitData['unit']->active ? 'Ativa' : 'Inativa' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Epidemiological Tab -->
            <div id="epidemiological-tab" class="tab-content hidden">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Perfil Epidemiológico da Rede</h3>
                    <div class="text-sm text-gray-500" id="epidemiological-last-update">-</div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-blue-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-blue-600" id="network-total-patients">-</div>
                        <div class="text-sm text-gray-600">Total de Pacientes</div>
                    </div>
                    <div class="bg-red-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-red-600" id="network-mortality-rate">-</div>
                        <div class="text-sm text-gray-600">Taxa de Mortalidade</div>
                    </div>
                    <div class="bg-green-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-green-600" id="network-average-age">-</div>
                        <div class="text-sm text-gray-600">Idade Média</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Age Distribution -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-lg font-medium mb-4">Distribuição por Idade</h4>
                        <div class="h-64">
                            <canvas id="network-age-chart"></canvas>
                        </div>
                    </div>

                    <!-- Gender Distribution -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-lg font-medium mb-4">Distribuição por Sexo</h4>
                        <div class="h-64">
                            <canvas id="network-gender-chart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stay Duration Tab -->
            <div id="stay_duration-tab" class="tab-content hidden">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Taxa de Permanência da Rede</h3>
                    <div class="text-sm text-gray-500" id="stay_duration-last-update">-</div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-blue-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-blue-600" id="network-avg-stay">-</div>
                        <div class="text-sm text-gray-600">Permanência Média</div>
                    </div>
                    <div class="bg-green-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-green-600" id="network-median-stay">-</div>
                        <div class="text-sm text-gray-600">Mediana</div>
                    </div>
                    <div class="bg-red-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-red-600" id="network-max-stay">-</div>
                        <div class="text-sm text-gray-600">Maior Permanência</div>
                    </div>
                    <div class="bg-orange-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-orange-600" id="network-prolonged-stays">-</div>
                        <div class="text-sm text-gray-600">Internações > 10 dias</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Stay Distribution Chart -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-lg font-medium mb-4">Distribuição do Tempo de Permanência</h4>
                        <div class="h-64">
                            <canvas id="network-stay-chart"></canvas>
                        </div>
                    </div>

                    <!-- Units Stay Comparison -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-lg font-medium mb-4">Comparação por Unidade</h4>
                        <div class="h-64 overflow-y-auto" id="network-units-stay">Carregando...</div>
                    </div>
                </div>
            </div>

            <!-- Transfers Tab -->
            <div id="transfers-tab" class="tab-content hidden">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Transferências da Rede</h3>
                    <div class="text-sm text-gray-500" id="transfers-last-update">-</div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-blue-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-blue-600" id="network-total-transfers">-</div>
                        <div class="text-sm text-gray-600">Total de Transferências</div>
                    </div>
                    <div class="bg-green-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-green-600" id="network-internal-transfers">-</div>
                        <div class="text-sm text-gray-600">Transferências Internas</div>
                    </div>
                    <div class="bg-orange-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-orange-600" id="network-external-transfers">-</div>
                        <div class="text-sm text-gray-600">Transferências Externas</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Top Transfer Destinations -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-lg font-medium mb-4">Maiores Destinos de Transferência</h4>
                        <div id="network-transfer-destinations" class="space-y-3">Carregando...</div>
                    </div>

                    <!-- Transfer Types Chart -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-lg font-medium mb-4">Tipos de Transferência</h4>
                        <div class="h-64">
                            <canvas id="network-transfers-chart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pendencies Tab -->
            <div id="pendencies-tab" class="tab-content hidden">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Pendências da Rede</h3>
                    <div class="text-sm text-gray-500" id="pendencies-last-update">-</div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-red-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-red-600" id="network-total-pendencies">-</div>
                        <div class="text-sm text-gray-600">Total de Pendências</div>
                    </div>
                    <div class="bg-orange-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-orange-600" id="network-urgent-pendencies">-</div>
                        <div class="text-sm text-gray-600">Pendências Urgentes</div>
                    </div>
                    <div class="bg-yellow-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-yellow-600" id="network-overdue-pendencies">-</div>
                        <div class="text-sm text-gray-600">Pendências Vencidas</div>
                    </div>
                    <div class="bg-blue-50 rounded-lg p-6">
                        <div class="text-2xl font-bold text-blue-600" id="network-completion-rate">-</div>
                        <div class="text-sm text-gray-600">Taxa de Conclusão</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Top Pendency Types -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-lg font-medium mb-4">Principais Tipos de Pendência</h4>
                        <div id="network-pendency-types" class="space-y-3">Carregando...</div>
                    </div>

                    <!-- Pendencies by Unit -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-lg font-medium mb-4">Pendências por Unidade</h4>
                        <div class="h-64">
                            <canvas id="network-pendencies-chart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Options -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Exportar Relatório</h3>
                <p class="text-gray-600">Baixe o relatório consolidado da rede</p>
            </div>
            <div class="flex space-x-3">
                <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-file-excel mr-2"></i>Excel
                </button>
                <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-file-pdf mr-2"></i>PDF
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let networkCharts = {};
let currentNetworkTab = 'overview';

// Tab switching function
function showNetworkTab(tabName) {
    currentNetworkTab = tabName;
    
    // Update tab buttons
    document.querySelectorAll('.network-tab').forEach(tab => {
        tab.classList.remove('active', 'border-blue-500', 'text-blue-600');
        tab.classList.add('border-transparent', 'text-gray-500');
    });
    
    document.querySelector(`button[onclick="showNetworkTab('${tabName}')"]`).classList.add('active', 'border-blue-500', 'text-blue-600');
    document.querySelector(`button[onclick="showNetworkTab('${tabName}')"]`).classList.remove('border-transparent', 'text-gray-500');
    
    // Show/hide content
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    document.getElementById(`${tabName}-tab`).classList.remove('hidden');
    
    // Load data for the specific tab (except overview which has static data)
    if (tabName !== 'overview') {
        // Check if we already have data for this tab by looking for specific elements
        const hasData = checkTabHasData(tabName);
        if (!hasData) {
            loadNetworkTabData(tabName);
        }
    }
}

// Check if tab already has data loaded
function checkTabHasData(tabName) {
    switch(tabName) {
        case 'epidemiological':
            return document.getElementById('network-total-patients').textContent !== '-';
        case 'stay_duration':
            return document.getElementById('network-avg-stay').textContent !== '-';
        case 'transfers':
            return document.getElementById('network-total-transfers').textContent !== '-';
        case 'pendencies':
            return document.getElementById('network-total-pendencies').textContent !== '-';
        default:
            return false;
    }
}

// Load data for specific tabs using current period filters
function loadNetworkTabData(tabName) {
    const startDate = document.getElementById('network_start_date').value;
    const endDate = document.getElementById('network_end_date').value;
    
    if (!startDate || !endDate) {
        alert('Por favor, selecione o período');
        return;
    }
    
    const params = new URLSearchParams({
        start_date: startDate,
        end_date: endDate
    });
    
    // Show loading state
    showLoadingState(tabName);
    
    fetch(`/api/network-reports/${tabName}?${params}`)
        .then(response => {
            console.log(`Network ${tabName} response status:`, response.status);
            return response.json();
        })
        .then(data => {
            console.log(`Network ${tabName} data:`, data);
            renderNetworkTabContent(tabName, data);
            updatePeriodInfo(startDate, endDate);
        })
        .catch(error => {
            console.error('Error loading network report data:', error);
            showErrorState(tabName);
        });
}

// Load network report data (triggered by button)
function loadNetworkReport() {
    if (currentNetworkTab !== 'overview') {
        loadNetworkTabData(currentNetworkTab);
    }
}

// Show loading state
function showLoadingState(tabName) {
    const tabContent = document.getElementById(`${tabName}-tab`);
    const originalContent = tabContent.innerHTML;
    tabContent.innerHTML = `
        <div class="flex items-center justify-center h-64">
            <div class="text-center">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                <p class="mt-2 text-gray-600">Carregando relatório...</p>
            </div>
        </div>
    `;
    tabContent.dataset.originalContent = originalContent;
}

// Show error state
function showErrorState(tabName) {
    const tabContent = document.getElementById(`${tabName}-tab`);
    tabContent.innerHTML = `
        <div class="flex items-center justify-center h-64">
            <div class="text-center">
                <div class="text-red-500 text-4xl mb-4">⚠️</div>
                <p class="text-red-600">Erro ao carregar relatório</p>
                <button onclick="loadNetworkTabData('${tabName}')" class="mt-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md">
                    Tentar Novamente
                </button>
            </div>
        </div>
    `;
}

// Update period info display
function updatePeriodInfo(startDate, endDate) {
    const startFormatted = new Date(startDate).toLocaleDateString('pt-BR');
    const endFormatted = new Date(endDate).toLocaleDateString('pt-BR');
    document.getElementById('period-info').textContent = `${startFormatted} - ${endFormatted}`;
}

// Export network report
function exportNetworkReport() {
    const startDate = document.getElementById('network_start_date').value;
    const endDate = document.getElementById('network_end_date').value;
    
    const params = new URLSearchParams({
        type: 'network',
        format: 'csv',
        start_date: startDate,
        end_date: endDate,
        tab: currentNetworkTab
    });
    
    window.open(`/api/reports/export?${params}`, '_blank');
}

// Render content for each tab
function renderNetworkTabContent(tabName, data) {
    // Remove outdated data indicator
    const tabContent = document.getElementById(`${tabName}-tab`);
    const outdatedIndicator = tabContent.querySelector('.outdated-indicator');
    if (outdatedIndicator) {
        outdatedIndicator.remove();
    }
    
    // Restore original content if it was replaced by loading state
    if (tabContent.dataset.originalContent && tabContent.innerHTML.includes('Carregando relatório')) {
        tabContent.innerHTML = tabContent.dataset.originalContent;
        delete tabContent.dataset.originalContent;
    }
    
    switch(tabName) {
        case 'epidemiological':
            renderEpidemiologicalTab(data);
            break;
        case 'stay_duration':
            renderStayDurationTab(data);
            break;
        case 'transfers':
            renderTransfersTab(data);
            break;
        case 'pendencies':
            renderPendenciesTab(data);
            break;
    }
}

// Epidemiological tab rendering
function renderEpidemiologicalTab(data) {
    document.getElementById('network-total-patients').textContent = data.summary?.total_patients || '0';
    document.getElementById('network-mortality-rate').textContent = (data.summary?.mortality_rate || 0).toFixed(1) + '%';
    document.getElementById('network-average-age').textContent = (data.summary?.average_age || 0).toFixed(1) + ' anos';
    
    // Update last update timestamp
    document.getElementById('epidemiological-last-update').textContent = `Atualizado em ${new Date().toLocaleString('pt-BR')}`;
    
    // Age distribution chart
    if (networkCharts.age) networkCharts.age.destroy();
    const ageCtx = document.getElementById('network-age-chart').getContext('2d');
    networkCharts.age = new Chart(ageCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(data.age_groups || {}),
            datasets: [{
                data: Object.values(data.age_groups || {}),
                backgroundColor: '#3b82f6'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
    
    // Gender distribution chart
    if (networkCharts.gender) networkCharts.gender.destroy();
    const genderCtx = document.getElementById('network-gender-chart').getContext('2d');
    networkCharts.gender = new Chart(genderCtx, {
        type: 'pie',
        data: {
            labels: ['Masculino', 'Feminino', 'Outro'],
            datasets: [{
                data: [
                    data.gender_data?.masculino || 0,
                    data.gender_data?.feminino || 0,
                    data.gender_data?.outro || 0
                ],
                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

// Stay duration tab rendering
function renderStayDurationTab(data) {
    const stats = data.statistics || {};
    document.getElementById('network-avg-stay').textContent = stats.average_stay_formatted || '0 dias';
    document.getElementById('network-median-stay').textContent = stats.median_stay_formatted || '0 dias';
    document.getElementById('network-max-stay').textContent = stats.max_stay_formatted || '0 dias';
    document.getElementById('network-prolonged-stays').textContent = stats.prolonged_stays || '0';
    
    // Update last update timestamp
    document.getElementById('stay_duration-last-update').textContent = `Atualizado em ${new Date().toLocaleString('pt-BR')}`;
    
    // Stay distribution chart
    if (networkCharts.stay) networkCharts.stay.destroy();
    const stayCtx = document.getElementById('network-stay-chart').getContext('2d');
    networkCharts.stay = new Chart(stayCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(data.stay_distribution || {}),
            datasets: [{
                data: Object.values(data.stay_distribution || {}),
                backgroundColor: '#10b981'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
    
    // Units comparison
    const unitsStayHtml = (data.units_comparison || []).map(unit => `
        <div class="flex justify-between items-center p-3 bg-white rounded border">
            <div class="font-medium">${unit.unit_name}</div>
            <div class="text-sm text-gray-600">${unit.avg_stay_formatted || unit.avg_stay + ' dias'}</div>
        </div>
    `).join('');
    
    document.getElementById('network-units-stay').innerHTML = unitsStayHtml || '<div class="text-gray-500 text-center">Nenhum dado disponível</div>';
}

// Transfers tab rendering
function renderTransfersTab(data) {
    console.log('Rendering transfers tab with data:', data);
    
    const stats = data.summary || {};
    document.getElementById('network-total-transfers').textContent = stats.total_transfers || '0';
    document.getElementById('network-internal-transfers').textContent = stats.internal_transfers || '0';
    document.getElementById('network-external-transfers').textContent = stats.external_transfers || '0';
    
    // Update last update timestamp
    document.getElementById('transfers-last-update').textContent = `Atualizado em ${new Date().toLocaleString('pt-BR')}`;
    
    // Transfer destinations
    console.log('Top destinations:', data.top_destinations);
    const destinationsHtml = (data.top_destinations || []).map(dest => `
        <div class="flex justify-between items-center p-3 bg-white rounded border">
            <div class="font-medium">${dest.destination_name}</div>
            <div class="text-sm text-gray-600">${dest.count} transferência${dest.count !== 1 ? 's' : ''}</div>
        </div>
    `).join('');
    
    document.getElementById('network-transfer-destinations').innerHTML = destinationsHtml || '<div class="text-gray-500 text-center">Nenhum dado disponível</div>';
    
    // Transfer types chart
    if (networkCharts.transfers) networkCharts.transfers.destroy();
    const transfersCtx = document.getElementById('network-transfers-chart').getContext('2d');
    networkCharts.transfers = new Chart(transfersCtx, {
        type: 'doughnut',
        data: {
            labels: ['Internas', 'Externas'],
            datasets: [{
                data: [stats.internal_transfers || 0, stats.external_transfers || 0],
                backgroundColor: ['#10b981', '#f59e0b']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

// Pendencies tab rendering
function renderPendenciesTab(data) {
    const stats = data.summary || {};
    document.getElementById('network-total-pendencies').textContent = stats.total_pendencies || '0';
    document.getElementById('network-urgent-pendencies').textContent = stats.urgent_pendencies || '0';
    document.getElementById('network-overdue-pendencies').textContent = stats.overdue_pendencies || '0';
    document.getElementById('network-completion-rate').textContent = (stats.completion_rate || 0).toFixed(1) + '%';
    
    // Update last update timestamp
    document.getElementById('pendencies-last-update').textContent = `Atualizado em ${new Date().toLocaleString('pt-BR')}`;
    
    // Top pendency types
    const typesHtml = (data.top_types || []).map(type => `
        <div class="flex justify-between items-center p-3 bg-white rounded border">
            <div class="font-medium">${type.type_name}</div>
            <div class="text-sm text-gray-600">${type.count} pendências</div>
        </div>
    `).join('');
    
    document.getElementById('network-pendency-types').innerHTML = typesHtml || '<div class="text-gray-500 text-center">Nenhum dado disponível</div>';
    
    // Pendencies by unit chart
    if (networkCharts.pendencies) networkCharts.pendencies.destroy();
    const pendenciesCtx = document.getElementById('network-pendencies-chart').getContext('2d');
    const unitNames = (data.units_data || []).map(u => u.unit_name);
    const unitCounts = (data.units_data || []).map(u => u.pendencies_count);
    
    networkCharts.pendencies = new Chart(pendenciesCtx, {
        type: 'bar',
        data: {
            labels: unitNames,
            datasets: [{
                data: unitCounts,
                backgroundColor: '#ef4444'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    showNetworkTab('overview');
    
    // Initialize period info
    const startDate = document.getElementById('network_start_date').value;
    const endDate = document.getElementById('network_end_date').value;
    updatePeriodInfo(startDate, endDate);
    
    // Add event listeners for date changes
    document.getElementById('network_start_date').addEventListener('change', function() {
        if (currentNetworkTab !== 'overview') {
            // Clear current tab data to force reload
            clearTabData(currentNetworkTab);
        }
    });
    
    document.getElementById('network_end_date').addEventListener('change', function() {
        if (currentNetworkTab !== 'overview') {
            // Clear current tab data to force reload
            clearTabData(currentNetworkTab);
        }
    });
    
    // Add keyboard shortcut to update report (Ctrl+R or Cmd+R)
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'r' && currentNetworkTab !== 'overview') {
            e.preventDefault();
            loadNetworkReport();
        }
    });
});

// Clear tab data to force reload
function clearTabData(tabName) {
    switch(tabName) {
        case 'epidemiological':
            document.getElementById('network-total-patients').textContent = '-';
            document.getElementById('network-mortality-rate').textContent = '-';
            document.getElementById('network-average-age').textContent = '-';
            break;
        case 'stay_duration':
            document.getElementById('network-avg-stay').textContent = '-';
            document.getElementById('network-median-stay').textContent = '-';
            document.getElementById('network-max-stay').textContent = '-';
            document.getElementById('network-prolonged-stays').textContent = '-';
            break;
        case 'transfers':
            document.getElementById('network-total-transfers').textContent = '-';
            document.getElementById('network-internal-transfers').textContent = '-';
            document.getElementById('network-external-transfers').textContent = '-';
            break;
        case 'pendencies':
            document.getElementById('network-total-pendencies').textContent = '-';
            document.getElementById('network-urgent-pendencies').textContent = '-';
            document.getElementById('network-overdue-pendencies').textContent = '-';
            document.getElementById('network-completion-rate').textContent = '-';
            break;
    }
    
    // Show outdated data indicator
    showOutdatedDataIndicator(tabName);
}

// Show indicator that data may be outdated
function showOutdatedDataIndicator(tabName) {
    const tabContent = document.getElementById(`${tabName}-tab`);
    
    // Remove existing indicator
    const existingIndicator = tabContent.querySelector('.outdated-indicator');
    if (existingIndicator) {
        existingIndicator.remove();
    }
    
    // Add new indicator
    const indicator = document.createElement('div');
    indicator.className = 'outdated-indicator bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4';
    indicator.innerHTML = `
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    O período foi alterado. 
                    <button onclick="loadNetworkReport()" class="font-medium underline hover:text-yellow-800">
                        Clique aqui para atualizar os dados
                    </button>
                    ou pressione <kbd class="bg-yellow-200 px-1 rounded">Ctrl+R</kbd>
                </p>
            </div>
        </div>
    `;
    
    tabContent.insertBefore(indicator, tabContent.firstChild);
}

// Occupancy Trend Chart
const trendCtx = document.getElementById('occupancy-trend-chart').getContext('2d');
new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($historicalData, 'date')) !!},
        datasets: [{
            label: 'Taxa de Ocupação (%)',
            data: {!! json_encode(array_column($historicalData, 'occupancy_rate')) !!},
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});

// Network Distribution Chart
const distributionCtx = document.getElementById('network-distribution-chart').getContext('2d');
new Chart(distributionCtx, {
    type: 'doughnut',
    data: {
        labels: ['Ocupados', 'Disponíveis', 'Manutenção'],
        datasets: [{
            data: [
                {{ $networkStats['occupied_beds'] }}, 
                {{ $networkStats['available_beds'] }}, 
                {{ $networkStats['maintenance_beds'] }}
            ],
            backgroundColor: [
                'rgba(239, 68, 68, 0.8)',
                'rgba(34, 197, 94, 0.8)',
                'rgba(251, 191, 36, 0.8)'
            ],
            borderColor: [
                'rgba(239, 68, 68, 1)',
                'rgba(34, 197, 94, 1)',
                'rgba(251, 191, 36, 1)'
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '60%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    usePointStyle: true
                }
            }
        }
    }
});
</script>
@endsection