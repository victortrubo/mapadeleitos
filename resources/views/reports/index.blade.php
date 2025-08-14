@extends('layouts.app')

@section('title', 'Relatórios e Analytics')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Relatórios e Analytics</h2>
                <p class="text-gray-600 mt-1">Análises detalhadas e indicadores de desempenho hospitalar</p>
            </div>
        </div>
    </div>

    <!-- Report Types Tabs -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex flex-wrap">
                <button onclick="showReport('occupancy')" 
                        class="report-tab active flex-1 min-w-0 py-3 px-2 text-center border-b-2 border-blue-500 text-blue-600 font-medium text-sm">
                    Taxa de Ocupação
                </button>
                <button onclick="showReport('patient_stay')" 
                        class="report-tab flex-1 min-w-0 py-3 px-2 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 text-sm">
                    Tempo de Permanência
                </button>
                <button onclick="showReport('epidemiological')" 
                        class="report-tab flex-1 min-w-0 py-3 px-2 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 text-sm">
                    Perfil Epidemiológico
                </button>
                <button onclick="showReport('transfers')" 
                        class="report-tab flex-1 min-w-0 py-3 px-2 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 text-sm">
                    Transferências
                </button>
                <button onclick="showReport('pendencies')" 
                        class="report-tab flex-1 min-w-0 py-3 px-2 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 text-sm">
                    Pendências
                </button>
                <button onclick="showReport('performance')" 
                        class="report-tab flex-1 min-w-0 py-3 px-2 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 text-sm">
                    Performance
                </button>
                <button onclick="showReport('deaths')" 
                        class="report-tab flex-1 min-w-0 py-3 px-2 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 text-sm">
                    Óbitos
                </button>
                <button onclick="showReport('discharges')" 
                        class="report-tab flex-1 min-w-0 py-3 px-2 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 text-sm">
                    Altas
                </button>
                <button onclick="showReport('bed_turnover')" 
                        class="report-tab flex-1 min-w-0 py-3 px-2 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 text-sm">
                    Giro de Leito
                </button>
            </nav>
        </div>

        <!-- Filters Section -->
        <div class="p-6 bg-gray-50 border-b">
            <!-- Basic Filters Row -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data Inicial</label>
                    <input type="date" id="start_date" 
                           value="{{ now()->subMonth()->format('Y-m-d') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data Final</label>
                    <input type="date" id="end_date" 
                           value="{{ now()->format('Y-m-d') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Setor</label>
                    <select id="sector_filter" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        <option value="">Todos os setores</option>
                        @php
                            $user = auth()->user();
                            if ($user->hasAnyRole(['super_admin', 'admin'])) {
                                $unitId = session('current_unit_context');
                            } else {
                                $unitId = $user->unit_id;
                            }
                            $sectors = App\Models\Sector::where('active', true);
                            if ($unitId) {
                                $sectors->where('unit_id', $unitId);
                            }
                        @endphp
                        @foreach($sectors->get() as $sector)
                            <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Transfer Type Filter - only visible for transfers report -->
                <div id="transfer-type-filter-div" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Transferência</label>
                    <select id="transfer_type_filter" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        <option value="">Todos os tipos</option>
                        <option value="transferencia_interna">Transferência Interna</option>
                        <option value="transferencia_externa">Transferência Externa</option>
                    </select>
                </div>
                <div class="flex items-end space-x-2">
                    <button onclick="loadReport()" 
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                        Gerar Relatório
                    </button>
                    <button onclick="exportReport()" 
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-4-4m4 4l4-4m0 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </button>
                </div>
            </div>
            
        </div>

        <!-- Report Content -->
        <div class="p-6">
            <!-- Occupancy Report -->
            <div id="occupancy-report" class="report-content">
                <div class="space-y-6">
                    <!-- Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4" id="occupancy-summary">
                        <!-- Cards will be populated by JavaScript -->
                    </div>

                    <!-- Charts Row -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Occupancy Trend Chart -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Tendência de Ocupação</h4>
                            <div class="h-64">
                                <canvas id="occupancy-trend-chart"></canvas>
                            </div>
                        </div>

                        <!-- Sector Comparison -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Ocupação por Setor</h4>
                            <div class="h-64">
                                <canvas id="sector-occupancy-chart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Table -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium mb-4">Detalhamento Diário</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto" id="occupancy-table">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Data</th>
                                        <th class="px-4 py-2 text-left">Total Leitos</th>
                                        <th class="px-4 py-2 text-left">Ocupados</th>
                                        <th class="px-4 py-2 text-left">Disponíveis</th>
                                        <th class="px-4 py-2 text-left">Taxa (%)</th>
                                        <th class="px-4 py-2 text-left">Admissões</th>
                                        <th class="px-4 py-2 text-left">Altas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table rows will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- CID Table -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium mb-4">Principais Diagnósticos (CID-10)</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto" id="occupancy-cid-table">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left">CID-10</th>
                                        <th class="px-4 py-2 text-left">Quantidade</th>
                                        <th class="px-4 py-2 text-left">Percentual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table rows will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Patient Stay Report -->
            <div id="patient_stay-report" class="report-content hidden">
                <div class="space-y-6">
                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4" id="stay-statistics">
                        <!-- Cards will be populated by JavaScript -->
                    </div>

                    <!-- Charts -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Stay Distribution -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Distribuição do Tempo de Permanência</h4>
                            <div class="h-64">
                                <canvas id="stay-distribution-chart"></canvas>
                            </div>
                        </div>

                        <!-- Prolonged Stays -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Internações Prolongadas</h4>
                            <div id="prolonged-stays-list" class="h-64 overflow-y-auto">
                                <!-- List will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Epidemiological Report -->
            <div id="epidemiological-report" class="report-content hidden">
                <div class="space-y-6">
                    <!-- Summary -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4" id="epi-summary">
                        <!-- Cards will be populated by JavaScript -->
                    </div>

                    <!-- Demographics Charts -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Age Distribution -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Distribuição por Idade</h4>
                            <div class="h-48">
                                <canvas id="age-distribution-chart"></canvas>
                            </div>
                        </div>

                        <!-- Gender Distribution -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Distribuição por Sexo</h4>
                            <div class="h-48">
                                <canvas id="gender-distribution-chart"></canvas>
                            </div>
                        </div>

                        <!-- Outcomes -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Desfechos</h4>
                            <div class="h-48">
                                <canvas id="outcomes-chart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Top Diagnoses -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium mb-4">Principais Diagnósticos (CID-10)</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto" id="epidemiological-cid-table">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left">CID-10</th>
                                        <th class="px-4 py-2 text-left">Quantidade</th>
                                        <th class="px-4 py-2 text-left">Percentual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table rows will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transfers Report -->
            <div id="transfers-report" class="report-content hidden">
                <div class="space-y-6">
                    <!-- Transfer Statistics -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4" id="transfers-summary">
                        <!-- Cards will be populated by JavaScript -->
                    </div>

                    <!-- Charts and Lists -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Transfer Types Chart -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Tipos de Transferência</h4>
                            <div class="h-64">
                                <canvas id="transfer-types-chart"></canvas>
                            </div>
                        </div>

                        <!-- Transfer Timeline -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Timeline de Transferências</h4>
                            <div class="h-64">
                                <canvas id="transfer-timeline-chart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Transfer Destinations and Details -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Top Transfer Destinations -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Principais Destinos de Transferência</h4>
                            <div id="transfer-destinations-list" class="h-64 overflow-y-auto">
                                <!-- List will be populated by JavaScript -->
                            </div>
                        </div>

                        <!-- Recent Transfers -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Transferências Recentes</h4>
                            <div id="recent-transfers-list" class="h-64 overflow-y-auto">
                                <!-- List will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>

                    <!-- Transfer Reasons Analysis -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium mb-4">Análise por Setor de Origem</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto" id="transfers-by-sector-table">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Setor</th>
                                        <th class="px-4 py-2 text-left">Transferências Internas</th>
                                        <th class="px-4 py-2 text-left">Transferências Externas</th>
                                        <th class="px-4 py-2 text-left">Total</th>
                                        <th class="px-4 py-2 text-left">Taxa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table rows will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- CID Table -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium mb-4">Principais Diagnósticos (CID-10)</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto" id="transfers-cid-table">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left">CID-10</th>
                                        <th class="px-4 py-2 text-left">Quantidade</th>
                                        <th class="px-4 py-2 text-left">Percentual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table rows will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Report -->
            <div id="performance-report" class="report-content hidden">
                <div class="space-y-6">
                    <!-- KPIs -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4" id="performance-kpis">
                        <!-- Cards will be populated by JavaScript -->
                    </div>

                    <!-- Sector Performance -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium mb-4">Performance por Setor</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto" id="sector-performance-table">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Setor</th>
                                        <th class="px-4 py-2 text-left">Total Leitos</th>
                                        <th class="px-4 py-2 text-left">Ocupação Atual (%)</th>
                                        <th class="px-4 py-2 text-left">Tempo Médio (dias)</th>
                                        <th class="px-4 py-2 text-left">Rotatividade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table rows will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Admission Types -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Tipos de Admissão</h4>
                            <div class="h-48">
                                <canvas id="admission-types-chart"></canvas>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Tendência Mensal</h4>
                            <div id="monthly-summary" class="h-48 flex items-center justify-center text-gray-500">
                                Selecione o período para visualizar
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pendencies Report -->
            <div id="pendencies-report" class="report-content hidden">
                <div class="space-y-6">
                    <!-- Pendency Statistics -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4" id="pendencies-summary">
                        <!-- Cards will be populated by JavaScript -->
                    </div>

                    <!-- Charts -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Pendency Types Chart -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Tipos de Pendências</h4>
                            <div class="h-64">
                                <canvas id="pendency-types-chart"></canvas>
                            </div>
                        </div>

                        <!-- Pendency Status Chart -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Status das Pendências</h4>
                            <div class="h-64">
                                <canvas id="pendency-status-chart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Priority Analysis -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Priority Distribution -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Distribuição por Prioridade</h4>
                            <div class="h-64">
                                <canvas id="pendency-priority-chart"></canvas>
                            </div>
                        </div>

                        <!-- Urgent Pendencies -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Pendências Urgentes</h4>
                            <div id="urgent-pendencies-list" class="h-64 overflow-y-auto">
                                <!-- List will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>

                    <!-- Pendencies by Sector Analysis -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium mb-4">Análise por Setor</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto" id="pendencies-by-sector-table">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Setor</th>
                                        <th class="px-4 py-2 text-left">Total</th>
                                        <th class="px-4 py-2 text-left">Pendente</th>
                                        <th class="px-4 py-2 text-left">Em Andamento</th>
                                        <th class="px-4 py-2 text-left">Concluída</th>
                                        <th class="px-4 py-2 text-left">Taxa Conclusão (%)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table rows will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Recent Pendencies -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium mb-4">Pendências Recentes</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto" id="recent-pendencies-table">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Paciente</th>
                                        <th class="px-4 py-2 text-left">Tipo</th>
                                        <th class="px-4 py-2 text-left">Prioridade</th>
                                        <th class="px-4 py-2 text-left">Status</th>
                                        <th class="px-4 py-2 text-left">Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table rows will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- CID Table -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium mb-4">Principais Diagnósticos (CID-10)</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto" id="pendencies-cid-table">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left">CID-10</th>
                                        <th class="px-4 py-2 text-left">Quantidade</th>
                                        <th class="px-4 py-2 text-left">Percentual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table rows will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deaths Report -->
            <div id="deaths-report" class="report-content hidden">
                <div class="space-y-6">
                    <!-- Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4" id="deaths-summary">
                        <!-- Cards will be populated by JavaScript -->
                    </div>

                    <!-- Charts Row -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Deaths Timeline -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Óbitos por Dia</h4>
                            <div class="h-64">
                                <canvas id="deaths-timeline-chart"></canvas>
                            </div>
                        </div>

                        <!-- Age Distribution -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Distribuição por Idade</h4>
                            <div class="h-64">
                                <canvas id="deaths-age-chart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Sector Analysis and Recent Deaths -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Deaths by Sector -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Óbitos por Setor</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full table-auto" id="deaths-sector-table">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 text-left">Setor</th>
                                            <th class="px-4 py-2 text-left">Óbitos</th>
                                            <th class="px-4 py-2 text-left">Percentual</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Table rows will be populated by JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Recent Deaths -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Óbitos Recentes</h4>
                            <div id="recent-deaths-list" class="h-64 overflow-y-auto">
                                <!-- List will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                    
                    <!-- CID Table -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium mb-4">Principais Diagnósticos (CID-10)</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto" id="deaths-cid-table">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left">CID-10</th>
                                        <th class="px-4 py-2 text-left">Quantidade</th>
                                        <th class="px-4 py-2 text-left">Percentual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table rows will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Discharges Report -->
            <div id="discharges-report" class="report-content hidden">
                <div class="space-y-6">
                    <!-- Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4" id="discharges-summary">
                        <!-- Cards will be populated by JavaScript -->
                    </div>

                    <!-- Charts Row -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Stay Distribution -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Distribuição do Tempo de Permanência</h4>
                            <div class="h-64">
                                <canvas id="discharge-stay-chart"></canvas>
                            </div>
                        </div>

                        <!-- Discharges Timeline -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Altas por Dia</h4>
                            <div class="h-64">
                                <canvas id="discharges-timeline-chart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Sector Analysis and Recent Discharges -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Discharges by Sector -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Altas por Setor</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full table-auto" id="discharges-sector-table">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 text-left">Setor</th>
                                            <th class="px-4 py-2 text-left">Altas</th>
                                            <th class="px-4 py-2 text-left">Tempo Médio</th>
                                            <th class="px-4 py-2 text-left">Percentual</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Table rows will be populated by JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Recent Discharges -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Altas Recentes</h4>
                            <div id="recent-discharges-list" class="h-64 overflow-y-auto">
                                <!-- List will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                    
                    <!-- CID Table -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium mb-4">Principais Diagnósticos (CID-10)</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto" id="discharges-cid-table">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left">CID-10</th>
                                        <th class="px-4 py-2 text-left">Quantidade</th>
                                        <th class="px-4 py-2 text-left">Percentual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table rows will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bed Turnover Report -->
            <div id="bed_turnover-report" class="report-content hidden">
                <div class="space-y-6">
                    <!-- Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4" id="turnover-summary">
                        <!-- Cards will be populated by JavaScript -->
                    </div>

                    <!-- Charts Row -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Daily Turnover -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Giro Diário</h4>
                            <div class="h-64">
                                <canvas id="daily-turnover-chart"></canvas>
                            </div>
                        </div>

                        <!-- Sector Performance -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium mb-4">Performance por Setor</h4>
                            <div class="h-64">
                                <canvas id="sector-turnover-chart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Sector Analysis Table -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium mb-4">Análise Detalhada por Setor</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto" id="turnover-sector-table">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Setor</th>
                                        <th class="px-4 py-2 text-left">Total Leitos</th>
                                        <th class="px-4 py-2 text-left">Admissões</th>
                                        <th class="px-4 py-2 text-left">Altas</th>
                                        <th class="px-4 py-2 text-left">Giro Mensal</th>
                                        <th class="px-4 py-2 text-left">Tempo Médio</th>
                                        <th class="px-4 py-2 text-left">Utilização (%)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table rows will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loading State -->
            <div id="loading-state" class="hidden text-center py-12">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                <p class="mt-2 text-gray-600">Gerando relatório...</p>
            </div>

            <!-- Empty State -->
            <div id="empty-state" class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Selecione um período</h3>
                <p class="mt-1 text-sm text-gray-500">Configure as datas e clique em "Gerar Relatório" para visualizar os dados</p>
            </div>
        </div>
    </div>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/reports.js') }}"></script>

<script>
let currentReport = 'occupancy';
let charts = {};

// Tab switching
function showReport(reportType) {
    // Clear CID selection when changing tabs
    clearCidSelection();
    
    currentReport = reportType;
    
    // Update tabs
    document.querySelectorAll('.report-tab').forEach(tab => {
        tab.classList.remove('active', 'border-blue-500', 'text-blue-600');
        tab.classList.add('border-transparent', 'text-gray-500');
    });
    
    event.target.classList.add('active', 'border-blue-500', 'text-blue-600');
    event.target.classList.remove('border-transparent', 'text-gray-500');
    
    // Show/hide report sections
    document.querySelectorAll('.report-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Show/hide transfer type filter based on report type
    const transferFilter = document.getElementById('transfer-type-filter-div');
    if (reportType === 'transfers') {
        transferFilter.classList.remove('hidden');
    } else {
        transferFilter.classList.add('hidden');
    }
    
    document.getElementById(`${reportType}-report`).classList.remove('hidden');
    document.getElementById('empty-state').classList.add('hidden');
}

// Load report data
function loadReport() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    const sectorId = document.getElementById('sector_filter').value;
    const transferType = document.getElementById('transfer_type_filter').value;
    
    if (!startDate || !endDate) {
        alert('Por favor, selecione o período');
        return;
    }
    
    // Show loading state
    document.getElementById('loading-state').classList.remove('hidden');
    document.getElementById('empty-state').classList.add('hidden');
    
    const params = new URLSearchParams({
        start_date: startDate,
        end_date: endDate,
        sector_id: sectorId
    });
    
    // Add transfer type filter if specified
    if (transferType && currentReport === 'transfers') {
        params.append('transfer_type', transferType);
    }
    
    fetch(`/api/reports/${currentReport}?${params}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            console.log(`${currentReport} report data:`, data);
            document.getElementById('loading-state').classList.add('hidden');
            renderReport(currentReport, data);
        })
        .catch(error => {
            console.error('Error loading report:', error);
            document.getElementById('loading-state').classList.add('hidden');
            alert(`Erro ao carregar relatório ${currentReport}: ${error.message}`);
        });
}

// Export report
function exportReport() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    const sectorId = document.getElementById('sector_filter').value;
    
    const params = new URLSearchParams({
        type: currentReport,
        format: 'csv',
        start_date: startDate,
        end_date: endDate,
        sector_id: sectorId
    });
    
    window.open(`/api/reports/export?${params}`, '_blank');
}

// Render report based on type
function renderReport(type, data) {
    switch(type) {
        case 'occupancy':
            renderOccupancyReport(data);
            break;
        case 'patient_stay':
            renderPatientStayReport(data);
            break;
        case 'epidemiological':
            renderEpidemiologicalReport(data);
            break;
        case 'transfers':
            renderTransfersReport(data);
            break;
        case 'pendencies':
            renderPendenciesReport(data);
            break;
        case 'performance':
            renderPerformanceReport(data);
            break;
        case 'deaths':
            renderDeathsReport(data);
            break;
        case 'discharges':
            renderDischargesReport(data);
            break;
        case 'bed_turnover':
            renderBedTurnoverReport(data);
            break;
    }
}

// Render occupancy report
function renderOccupancyReport(data) {
    // Update CID table
    if (data.cid_statistics) {
        const reportType = currentReport.replace('_', ''); 
        populateCidTable(`${reportType}-cid-table`, data.cid_statistics);
    }
    
    // Summary cards - check if summary exists
    const summary = data.summary || {};
    document.getElementById('occupancy-summary').innerHTML = `
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-blue-600">${summary.total_days || 0}</div>
            <div class="text-sm text-gray-600">Dias Analisados</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-green-600">${(summary.average_occupancy || 0).toFixed(1)}%</div>
            <div class="text-sm text-gray-600">Ocupação Média</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-red-600">${(summary.max_occupancy || 0).toFixed(1)}%</div>
            <div class="text-sm text-gray-600">Pico de Ocupação</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-yellow-600">${(summary.min_occupancy || 0).toFixed(1)}%</div>
            <div class="text-sm text-gray-600">Menor Ocupação</div>
        </div>
    `;
    
    // Charts
    renderOccupancyCharts(data);
    
    // Table
    renderOccupancyTable(data.daily_occupancy);
}

// Render transfers report
function renderTransfersReport(data) {
    // Update CID table
    if (data.cid_statistics) {
        const reportType = currentReport.replace('_', ''); 
        populateCidTable(`${reportType}-cid-table`, data.cid_statistics);
    }
    
    const summary = data.summary || {};
    
    // Summary cards
    document.getElementById('transfers-summary').innerHTML = `
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-blue-600">${summary.total_transfers || 0}</div>
            <div class="text-sm text-gray-600">Total de Transferências</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-green-600">${summary.internal_transfers || 0}</div>
            <div class="text-sm text-gray-600">Transferências Internas</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-orange-600">${summary.external_transfers || 0}</div>
            <div class="text-sm text-gray-600">Transferências Externas</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-purple-600">${(summary.transfer_rate || 0).toFixed(1)}%</div>
            <div class="text-sm text-gray-600">Taxa de Transferência</div>
        </div>
    `;
    
    // Transfer types chart
    if (charts.transferTypes) charts.transferTypes.destroy();
    
    const typesCtx = document.getElementById('transfer-types-chart').getContext('2d');
    const transferData = [summary.internal_transfers || 0, summary.external_transfers || 0];
    const transferTotal = transferData.reduce((sum, value) => sum + value, 0);
    
    charts.transferTypes = new Chart(typesCtx, {
        type: 'doughnut',
        data: {
            labels: ['Transferências Internas', 'Transferências Externas'],
            datasets: [{
                data: transferData,
                backgroundColor: ['#10b981', '#f59e0b'],
                borderColor: ['#10b981', '#f59e0b'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        generateLabels: function(chart) {
                            const data = chart.data;
                            return data.labels.map((label, i) => {
                                const value = data.datasets[0].data[i];
                                const percentage = transferTotal > 0 ? ((value / transferTotal) * 100).toFixed(1) : 0;
                                return {
                                    text: `${label}: ${value} (${percentage}%)`,
                                    fillStyle: data.datasets[0].backgroundColor[i],
                                    index: i
                                };
                            });
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const percentage = transferTotal > 0 ? ((value / transferTotal) * 100).toFixed(1) : 0;
                            return `${context.label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
    
    // Transfer timeline chart
    if (charts.transferTimeline) charts.transferTimeline.destroy();
    
    const timelineCtx = document.getElementById('transfer-timeline-chart').getContext('2d');
    const timelineData = data.daily_transfers || [];
    
    charts.transferTimeline = new Chart(timelineCtx, {
        type: 'line',
        data: {
            labels: timelineData.map(d => d.date),
            datasets: [{
                label: 'Transferências por Dia',
                data: timelineData.map(d => d.total_transfers),
                borderColor: '#3b82f6',
                backgroundColor: '#3b82f620',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
    
    // Transfer destinations list
    const destinationsHtml = (data.top_destinations || []).map(dest => `
        <div class="mb-3 p-3 bg-white rounded border">
            <div class="flex justify-between items-center">
                <div class="font-medium text-gray-900">${dest.destination_name}</div>
                <div class="text-sm text-gray-600">${dest.count} transferência${dest.count !== 1 ? 's' : ''}</div>
            </div>
        </div>
    `).join('');
    
    document.getElementById('transfer-destinations-list').innerHTML = destinationsHtml || 
        '<div class="text-gray-500 text-center p-4">Nenhum dado disponível</div>';
    
    // Recent transfers list
    const recentHtml = (data.recent_transfers || []).map(transfer => `
        <div class="mb-3 p-3 bg-white rounded border">
            <div class="font-medium text-gray-900">${transfer.patient_name}</div>
            <div class="text-sm text-gray-600">${transfer.movement_type === 'transferencia_interna' ? 'Interna' : 'Externa'}</div>
            <div class="text-xs text-gray-500">${transfer.movement_date} - ${transfer.reason || 'Sem motivo especificado'}</div>
        </div>
    `).join('');
    
    document.getElementById('recent-transfers-list').innerHTML = recentHtml || 
        '<div class="text-gray-500 text-center p-4">Nenhuma transferência recente</div>';
    
    // Transfers by sector table
    const sectorTableHtml = (data.transfers_by_sector || []).map(sector => `
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="px-4 py-2 font-medium">${sector.sector_name}</td>
            <td class="px-4 py-2">${sector.internal_transfers}</td>
            <td class="px-4 py-2">${sector.external_transfers}</td>
            <td class="px-4 py-2 font-medium">${sector.total_transfers}</td>
            <td class="px-4 py-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    sector.transfer_rate > 15 ? 'bg-red-100 text-red-800' : 
                    sector.transfer_rate > 10 ? 'bg-yellow-100 text-yellow-800' : 
                    'bg-green-100 text-green-800'
                }">
                    ${(sector.transfer_rate || 0).toFixed(1)}%
                </span>
            </td>
        </tr>
    `).join('');
    
    document.querySelector('#transfers-by-sector-table tbody').innerHTML = sectorTableHtml || 
        '<tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Nenhum dado disponível</td></tr>';
}

// Render pendencies report
function renderPendenciesReport(data) {
    // Update CID table
    if (data.cid_statistics) {
        const reportType = currentReport.replace('_', ''); 
        populateCidTable(`${reportType}-cid-table`, data.cid_statistics);
    }
    
    const summary = data.summary || {};
    
    // Summary cards
    document.getElementById('pendencies-summary').innerHTML = `
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-blue-600">${summary.total_pendencies || 0}</div>
            <div class="text-sm text-gray-600">Total de Pendências</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-yellow-600">${summary.pending_count || 0}</div>
            <div class="text-sm text-gray-600">Pendentes</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-orange-600">${summary.in_progress_count || 0}</div>
            <div class="text-sm text-gray-600">Em Andamento</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-green-600">${summary.completed_count || 0}</div>
            <div class="text-sm text-gray-600">Concluídas</div>
        </div>
    `;
    
    // Pendency types chart
    if (charts.pendencyTypes) charts.pendencyTypes.destroy();
    
    const typesCtx = document.getElementById('pendency-types-chart').getContext('2d');
    const typesData = Object.values(data.types_data || {});
    const typesTotal = typesData.reduce((sum, value) => sum + value, 0);
    
    charts.pendencyTypes = new Chart(typesCtx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(data.types_data || {}),
            datasets: [{
                data: typesData,
                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        generateLabels: function(chart) {
                            const data = chart.data;
                            return data.labels.map((label, i) => {
                                const value = data.datasets[0].data[i];
                                const percentage = typesTotal > 0 ? ((value / typesTotal) * 100).toFixed(1) : 0;
                                return {
                                    text: `${label}: ${value} (${percentage}%)`,
                                    fillStyle: data.datasets[0].backgroundColor[i],
                                    index: i
                                };
                            });
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const percentage = typesTotal > 0 ? ((value / typesTotal) * 100).toFixed(1) : 0;
                            return `${context.label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
    
    // Pendency status chart
    if (charts.pendencyStatus) charts.pendencyStatus.destroy();
    
    const statusCtx = document.getElementById('pendency-status-chart').getContext('2d');
    const statusData = [
        summary.pending_count || 0,
        summary.in_progress_count || 0,
        summary.completed_count || 0
    ];
    const statusTotal = statusData.reduce((sum, value) => sum + value, 0);
    
    charts.pendencyStatus = new Chart(statusCtx, {
        type: 'pie',
        data: {
            labels: ['Pendente', 'Em Andamento', 'Concluída'],
            datasets: [{
                data: statusData,
                backgroundColor: ['#f59e0b', '#3b82f6', '#10b981']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        generateLabels: function(chart) {
                            const data = chart.data;
                            return data.labels.map((label, i) => {
                                const value = data.datasets[0].data[i];
                                const percentage = statusTotal > 0 ? ((value / statusTotal) * 100).toFixed(1) : 0;
                                return {
                                    text: `${label}: ${value} (${percentage}%)`,
                                    fillStyle: data.datasets[0].backgroundColor[i],
                                    index: i
                                };
                            });
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const percentage = statusTotal > 0 ? ((value / statusTotal) * 100).toFixed(1) : 0;
                            return `${context.label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
    
    // Priority distribution chart
    if (charts.pendencyPriority) charts.pendencyPriority.destroy();
    
    const priorityCtx = document.getElementById('pendency-priority-chart').getContext('2d');
    const priorityData = Object.values(data.priority_data || {});
    const priorityTotal = priorityData.reduce((sum, value) => sum + value, 0);
    
    charts.pendencyPriority = new Chart(priorityCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(data.priority_data || {}),
            datasets: [{
                label: 'Quantidade',
                data: priorityData,
                backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#dc2626']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed.y;
                            const percentage = priorityTotal > 0 ? ((value / priorityTotal) * 100).toFixed(1) : 0;
                            return `${context.label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
    
    // Urgent pendencies list
    const urgentHtml = (data.urgent_pendencies || []).map(pendency => `
        <div class="mb-3 p-3 bg-white rounded border border-red-200">
            <div class="font-medium text-gray-900">${pendency.patient_name}</div>
            <div class="text-sm text-red-600">${pendency.pendency_type}</div>
            <div class="text-xs text-gray-500">Criada em: ${pendency.created_date}</div>
        </div>
    `).join('');
    
    document.getElementById('urgent-pendencies-list').innerHTML = urgentHtml || 
        '<div class="text-gray-500 text-center p-4">Nenhuma pendência urgente</div>';
    
    // Pendencies by sector table
    const sectorTableHtml = (data.by_sector || []).map(sector => `
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="px-4 py-2 font-medium">${sector.sector_name}</td>
            <td class="px-4 py-2">${sector.total_pendencies}</td>
            <td class="px-4 py-2 text-yellow-600">${sector.pending_count}</td>
            <td class="px-4 py-2 text-blue-600">${sector.in_progress_count}</td>
            <td class="px-4 py-2 text-green-600">${sector.completed_count}</td>
            <td class="px-4 py-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    sector.completion_rate >= 80 ? 'bg-green-100 text-green-800' :
                    sector.completion_rate >= 60 ? 'bg-yellow-100 text-yellow-800' :
                    'bg-red-100 text-red-800'
                }">
                    ${(sector.completion_rate || 0).toFixed(1)}%
                </span>
            </td>
        </tr>
    `).join('');
    
    document.querySelector('#pendencies-by-sector-table tbody').innerHTML = sectorTableHtml || 
        '<tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Nenhum dado disponível</td></tr>';
    
    // Recent pendencies table
    const recentTableHtml = (data.recent_pendencies || []).map(pendency => `
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="px-4 py-2 font-medium">${pendency.patient_name}</td>
            <td class="px-4 py-2">${pendency.pendency_type}</td>
            <td class="px-4 py-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    pendency.priority === 'urgente' ? 'bg-red-100 text-red-800' :
                    pendency.priority === 'alta' ? 'bg-orange-100 text-orange-800' :
                    pendency.priority === 'media' ? 'bg-yellow-100 text-yellow-800' :
                    'bg-green-100 text-green-800'
                }">
                    ${pendency.priority}
                </span>
            </td>
            <td class="px-4 py-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    pendency.status === 'concluida' ? 'bg-green-100 text-green-800' :
                    pendency.status === 'em_andamento' ? 'bg-blue-100 text-blue-800' :
                    'bg-yellow-100 text-yellow-800'
                }">
                    ${pendency.status}
                </span>
            </td>
            <td class="px-4 py-2 text-sm text-gray-600">${pendency.created_date}</td>
        </tr>
    `).join('');
    
    document.querySelector('#recent-pendencies-table tbody').innerHTML = recentTableHtml || 
        '<tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Nenhum dado disponível</td></tr>';
}

// Render performance report
function renderPerformanceReport(data) {
    const kpis = data.kpis || {};
    
    // KPI cards
    document.getElementById('performance-kpis').innerHTML = `
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-blue-600">${(kpis.bed_turnover_rate || 0).toFixed(1)}</div>
            <div class="text-sm text-gray-600">Taxa Rotatividade</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-green-600">${(kpis.average_length_of_stay || 0).toFixed(1)} dias</div>
            <div class="text-sm text-gray-600">Tempo Médio</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-yellow-600">${(kpis.readmission_rate || 0).toFixed(1)}%</div>
            <div class="text-sm text-gray-600">Taxa Readmissão</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-red-600">${(kpis.emergency_ratio || 0).toFixed(1)}%</div>
            <div class="text-sm text-gray-600">Emergências</div>
        </div>
    `;
    
    // Sector performance table
    const sectorTableHtml = (data.sector_performance || []).map(sector => `
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="px-4 py-2 font-medium">${sector.sector_name}</td>
            <td class="px-4 py-2">${sector.total_beds}</td>
            <td class="px-4 py-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    sector.current_occupancy >= 90 ? 'bg-red-100 text-red-800' :
                    sector.current_occupancy >= 75 ? 'bg-yellow-100 text-yellow-800' :
                    sector.current_occupancy >= 50 ? 'bg-green-100 text-green-800' :
                    'bg-blue-100 text-blue-800'
                }">
                    ${(sector.current_occupancy || 0).toFixed(1)}%
                </span>
            </td>
            <td class="px-4 py-2">${(sector.avg_length_of_stay || 0).toFixed(1)}</td>
            <td class="px-4 py-2">${(sector.turnover_rate || 0).toFixed(2)}</td>
        </tr>
    `).join('');
    
    document.querySelector('#sector-performance-table tbody').innerHTML = sectorTableHtml || 
        '<tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Nenhum dado disponível</td></tr>';
    
    // Admission types chart
    if (charts.admissionTypes) charts.admissionTypes.destroy();
    
    const admissionCtx = document.getElementById('admission-types-chart').getContext('2d');
    const admissionData = [
        data.admission_types?.emergency || 0,
        data.admission_types?.planned || 0
    ];
    const admissionTotal = admissionData.reduce((sum, value) => sum + value, 0);
    
    charts.admissionTypes = new Chart(admissionCtx, {
        type: 'pie',
        data: {
            labels: ['Emergência', 'Planejada'],
            datasets: [{
                data: admissionData,
                backgroundColor: ['#ef4444', '#10b981'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    position: 'bottom',
                    labels: {
                        generateLabels: function(chart) {
                            const data = chart.data;
                            return data.labels.map((label, i) => {
                                const value = data.datasets[0].data[i];
                                const percentage = admissionTotal > 0 ? ((value / admissionTotal) * 100).toFixed(1) : 0;
                                return {
                                    text: `${label}: ${value} (${percentage}%)`,
                                    fillStyle: data.datasets[0].backgroundColor[i],
                                    index: i
                                };
                            });
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const percentage = admissionTotal > 0 ? ((value / admissionTotal) * 100).toFixed(1) : 0;
                            return `${context.label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
    
    // Monthly summary
    const summary = data.summary || {};
    document.getElementById('monthly-summary').innerHTML = `
        <div class="bg-white p-6 rounded-lg">
            <h5 class="text-lg font-medium text-gray-900 mb-4">Resumo do Período</h5>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Total de Admissões:</span>
                    <span class="font-medium">${summary.total_admissions || 0}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Total de Altas:</span>
                    <span class="font-medium">${summary.total_discharges || 0}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Saldo Líquido:</span>
                    <span class="font-medium ${(summary.net_change || 0) >= 0 ? 'text-green-600' : 'text-red-600'}">
                        ${summary.net_change >= 0 ? '+' : ''}${summary.net_change || 0}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Dias Analisados:</span>
                    <span class="font-medium">${summary.period_days || 0}</span>
                </div>
            </div>
        </div>
    `;
}

// Render patient stay report
function renderPatientStayReport(data) {
    const stats = data.statistics || {};
    
    // Statistics cards
    document.getElementById('stay-statistics').innerHTML = `
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-blue-600">${stats.total_patients || 0}</div>
            <div class="text-sm text-gray-600">Total Pacientes</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-green-600">${stats.average_stay_formatted || ((stats.average_stay || 0).toFixed(1) + ' dias')}</div>
            <div class="text-sm text-gray-600">Permanência Média</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-yellow-600">${stats.median_stay_formatted || ((stats.median_stay || 0).toFixed(1) + ' dias')}</div>
            <div class="text-sm text-gray-600">Mediana</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-red-600">${stats.max_stay_formatted || (stats.max_stay || 0) + ' dias'}</div>
            <div class="text-sm text-gray-600">Maior Permanência</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-orange-600">${stats.prolonged_stays || 0}</div>
            <div class="text-sm text-gray-600">Internações > 10 dias</div>
        </div>
    `;
    
    // Stay distribution chart
    if (charts.stayDistribution) charts.stayDistribution.destroy();
    
    const stayCtx = document.getElementById('stay-distribution-chart').getContext('2d');
    charts.stayDistribution = new Chart(stayCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(data.stay_distribution || {}),
            datasets: [{
                label: 'Número de Pacientes',
                data: Object.values(data.stay_distribution || {}),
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
    
    // Prolonged stays list
    const prolongedStays = (data.patients || []).filter(p => p.stay_days > 10)
        .sort((a, b) => b.stay_days - a.stay_days)
        .slice(0, 10);
    
    document.getElementById('prolonged-stays-list').innerHTML = prolongedStays.length > 0 ? 
        prolongedStays.map(patient => `
            <div class="mb-3 p-3 bg-white rounded border">
                <div class="font-medium text-gray-900">${patient.patient_name}</div>
                <div class="text-sm text-gray-600">${patient.age} anos • ${patient.stay_duration || patient.stay_days + ' dias'}</div>
                <div class="text-xs text-gray-500">${patient.diagnosis || 'Sem diagnóstico'}</div>
            </div>
        `).join('') : 
        '<div class="flex items-center justify-center h-full text-gray-500">Nenhuma internação prolongada</div>';
}

// Render epidemiological report
function renderEpidemiologicalReport(data) {
    // Update CID table first
    if (data.cid_statistics) {
        const reportType = currentReport.replace('_', ''); 
        populateCidTable(`${reportType}-cid-table`, data.cid_statistics);
    }
    
    const summary = data.summary || {};
    
    // Summary cards - check if element exists
    const epiSummaryElement = document.getElementById('epi-summary');
    if (epiSummaryElement) {
        epiSummaryElement.innerHTML = `
            <div class="bg-white p-4 rounded-lg border">
                <div class="text-2xl font-bold text-blue-600">${summary.total_patients || 0}</div>
                <div class="text-sm text-gray-600">Total Pacientes</div>
            </div>
            <div class="bg-white p-4 rounded-lg border">
                <div class="text-2xl font-bold text-red-600">${(summary.mortality_rate || 0).toFixed(1)}%</div>
                <div class="text-sm text-gray-600">Taxa de Mortalidade</div>
            </div>
            <div class="bg-white p-4 rounded-lg border">
                <div class="text-2xl font-bold text-green-600">${(summary.average_age || 0).toFixed(1)}</div>
                <div class="text-sm text-gray-600">Idade Média</div>
            </div>
        `;
    } else {
        console.error('Element epi-summary not found');
    }
    
    // Age distribution chart
    if (charts.ageDistribution) charts.ageDistribution.destroy();
    
    const ageChartElement = document.getElementById('age-distribution-chart');
    if (!ageChartElement) {
        console.error('Element age-distribution-chart not found');
        return;
    }
    const ageCtx = ageChartElement.getContext('2d');
    charts.ageDistribution = new Chart(ageCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(data.age_groups || {}),
            datasets: [{
                data: Object.values(data.age_groups || {}),
                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6']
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
    if (charts.genderDistribution) charts.genderDistribution.destroy();
    
    const genderChartElement = document.getElementById('gender-distribution-chart');
    if (!genderChartElement) {
        console.error('Element gender-distribution-chart not found');
        return;
    }
    const genderCtx = genderChartElement.getContext('2d');
    
    // Debug: log gender data
    console.log('Gender data received:', data.gender_data);
    
    const genderData = [
        data.gender_data?.masculino || 0,
        data.gender_data?.feminino || 0,
        data.gender_data?.outro || 0
    ];
    
    console.log('Gender chart data:', genderData);
    
    const genderTotal = genderData.reduce((sum, value) => sum + value, 0);
    
    charts.genderDistribution = new Chart(genderCtx, {
        type: 'pie',
        data: {
            labels: ['Masculino', 'Feminino', 'Outro'],
            datasets: [{ data: genderData, backgroundColor: ['#3b82f6', '#10b981', '#f59e0b'] }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { 
                    position: 'bottom',
                    labels: {
                        generateLabels: function(chart) {
                            const data = chart.data;
                            return data.labels.map((label, i) => {
                                const value = data.datasets[0].data[i];
                                const percentage = genderTotal > 0 ? ((value / genderTotal) * 100).toFixed(1) : 0;
                                return {
                                    text: `${label}: ${value} (${percentage}%)`,
                                    fillStyle: data.datasets[0].backgroundColor[i],
                                    index: i
                                };
                            });
                        }
                    }
                },
                title: {
                    display: true,
                    text: selectedCid ? `Distribuição por Sexo - CID: ${selectedCid} (${genderTotal} paciente${genderTotal !== 1 ? 's' : ''})` : `Distribuição por Sexo (${genderTotal} pacientes)`
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const value = context.parsed;
                        const percentage = genderTotal > 0 ? ((value / genderTotal) * 100).toFixed(1) : 0;
                        return `${context.label}: ${value} (${percentage}%)`;
                    }
                }
            }
        }
    });
    
    // Outcomes chart
    if (charts.outcomes) charts.outcomes.destroy();
    
    const outcomesChartElement = document.getElementById('outcomes-chart');
    if (!outcomesChartElement) {
        console.error('Element outcomes-chart not found');
        return;
    }
    const outcomesCtx = outcomesChartElement.getContext('2d');
    const outcomesData = [
        data.outcomes?.alta || 0,
        data.outcomes?.obito || 0,
        data.outcomes?.transferido || 0,
        data.outcomes?.evasao || 0,
        data.outcomes?.internado || 0
    ];
    
    charts.outcomes = new Chart(outcomesCtx, {
        type: 'doughnut',
        data: {
            labels: ['Alta', 'Óbito', 'Transferido', 'Evasão', 'Internado'],
            datasets: [{ data: outcomesData, backgroundColor: ['#10b981', '#ef4444', '#f59e0b', '#06b6d4', '#3b82f6'] }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
    
    // Note: CID table is already handled by populateCidTable at the beginning of this function
    // The epidemiological report uses 'epidemiological-cid-table' which is populated by populateCidTable
    console.log('Epidemiological report rendered successfully');
}

// Render deaths report
function renderDeathsReport(data) {
    // Update CID table
    if (data.cid_statistics) {
        const reportType = currentReport.replace('_', ''); 
        populateCidTable(`${reportType}-cid-table`, data.cid_statistics);
    }
    
    const summary = data.summary || {};
    
    // Summary cards
    document.getElementById('deaths-summary').innerHTML = `
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-red-600">${summary.total_deaths || 0}</div>
            <div class="text-sm text-gray-600">Total de Óbitos</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-orange-600">${(summary.mortality_rate || 0).toFixed(1)}%</div>
            <div class="text-sm text-gray-600">Taxa de Mortalidade</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-blue-600">${summary.total_admissions || 0}</div>
            <div class="text-sm text-gray-600">Total Admissões</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-gray-600">${summary.period_days || 0}</div>
            <div class="text-sm text-gray-600">Dias Analisados</div>
        </div>
    `;
    
    // Deaths timeline chart
    if (charts.deathsTimeline) charts.deathsTimeline.destroy();
    
    const timelineCtx = document.getElementById('deaths-timeline-chart').getContext('2d');
    charts.deathsTimeline = new Chart(timelineCtx, {
        type: 'line',
        data: {
            labels: (data.daily_deaths || []).map(d => d.date),
            datasets: [{
                label: 'Óbitos por Dia',
                data: (data.daily_deaths || []).map(d => d.deaths),
                borderColor: '#ef4444',
                backgroundColor: '#ef444420',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
    
    // Age distribution chart
    if (charts.deathsAge) charts.deathsAge.destroy();
    
    const ageCtx = document.getElementById('deaths-age-chart').getContext('2d');
    charts.deathsAge = new Chart(ageCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(data.age_groups || {}),
            datasets: [{
                data: Object.values(data.age_groups || {}),
                backgroundColor: ['#ef4444', '#f97316', '#f59e0b', '#eab308', '#84cc16']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
    
    // Deaths by sector table
    const sectorTableHtml = (data.deaths_by_sector || []).map(sector => `
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="px-4 py-2 font-medium">${sector.sector_name}</td>
            <td class="px-4 py-2 text-red-600">${sector.deaths_count}</td>
            <td class="px-4 py-2">${sector.percentage}%</td>
        </tr>
    `).join('');
    
    document.querySelector('#deaths-sector-table tbody').innerHTML = sectorTableHtml || 
        '<tr><td colspan="3" class="px-4 py-8 text-center text-gray-500">Nenhum dado disponível</td></tr>';
    
    // Recent deaths list
    const recentDeathsHtml = (data.recent_deaths || []).map(death => `
        <div class="mb-3 p-3 bg-white rounded border border-red-200">
            <div class="font-medium text-gray-900">${death.patient_name}</div>
            <div class="text-sm text-gray-600">${death.age} anos • ${death.gender || 'N/I'}</div>
            <div class="text-xs text-gray-500">
                Internação: ${death.admission_date} | Óbito: ${death.death_date}
            </div>
            <div class="text-xs text-gray-500">
                ${death.sector} • ${death.stay_days} dias internado
            </div>
        </div>
    `).join('');
    
    document.getElementById('recent-deaths-list').innerHTML = recentDeathsHtml || 
        '<div class="text-gray-500 text-center p-4">Nenhum óbito registrado</div>';
}

// Render discharges report
function renderDischargesReport(data) {
    // Update CID table
    if (data.cid_statistics) {
        const reportType = currentReport.replace('_', ''); 
        populateCidTable(`${reportType}-cid-table`, data.cid_statistics);
    }
    
    const summary = data.summary || {};
    
    // Summary cards
    document.getElementById('discharges-summary').innerHTML = `
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-green-600">${summary.total_discharges || 0}</div>
            <div class="text-sm text-gray-600">Total de Altas</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-blue-600">${(summary.discharge_rate || 0).toFixed(1)}%</div>
            <div class="text-sm text-gray-600">Taxa de Alta</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-yellow-600">${summary.avg_stay || 0} dias</div>
            <div class="text-sm text-gray-600">Permanência Média</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-purple-600">${summary.median_stay || 0} dias</div>
            <div class="text-sm text-gray-600">Mediana</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-gray-600">${summary.total_admissions || 0}</div>
            <div class="text-sm text-gray-600">Total Admissões</div>
        </div>
    `;
    
    // Stay distribution chart
    if (charts.dischargeStay) charts.dischargeStay.destroy();
    
    const stayCtx = document.getElementById('discharge-stay-chart').getContext('2d');
    charts.dischargeStay = new Chart(stayCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(data.stay_distribution || {}),
            datasets: [{
                label: 'Número de Altas',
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
    
    // Discharges timeline chart
    if (charts.dischargesTimeline) charts.dischargesTimeline.destroy();
    
    const timelineCtx = document.getElementById('discharges-timeline-chart').getContext('2d');
    charts.dischargesTimeline = new Chart(timelineCtx, {
        type: 'line',
        data: {
            labels: (data.daily_discharges || []).map(d => d.date),
            datasets: [{
                label: 'Altas por Dia',
                data: (data.daily_discharges || []).map(d => d.discharges),
                borderColor: '#10b981',
                backgroundColor: '#10b98120',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
    
    // Discharges by sector table
    const sectorTableHtml = (data.discharges_by_sector || []).map(sector => `
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="px-4 py-2 font-medium">${sector.sector_name}</td>
            <td class="px-4 py-2 text-green-600">${sector.discharges_count}</td>
            <td class="px-4 py-2">${sector.avg_stay} dias</td>
            <td class="px-4 py-2">${sector.percentage}%</td>
        </tr>
    `).join('');
    
    document.querySelector('#discharges-sector-table tbody').innerHTML = sectorTableHtml || 
        '<tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Nenhum dado disponível</td></tr>';
    
    // Recent discharges list
    const recentDischargesHtml = (data.recent_discharges || []).map(discharge => `
        <div class="mb-3 p-3 bg-white rounded border border-green-200">
            <div class="font-medium text-gray-900">${discharge.patient_name}</div>
            <div class="text-sm text-gray-600">${discharge.age} anos</div>
            <div class="text-xs text-gray-500">
                Internação: ${discharge.admission_date} | Alta: ${discharge.discharge_date}
            </div>
            <div class="text-xs text-gray-500">
                ${discharge.sector} • ${discharge.stay_days} dias internado
            </div>
        </div>
    `).join('');
    
    document.getElementById('recent-discharges-list').innerHTML = recentDischargesHtml || 
        '<div class="text-gray-500 text-center p-4">Nenhuma alta registrada</div>';
}

// Render bed turnover report
function renderBedTurnoverReport(data) {
    const summary = data.summary || {};
    
    // Summary cards
    document.getElementById('turnover-summary').innerHTML = `
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-blue-600">${summary.bed_turnover_rate || 0}</div>
            <div class="text-sm text-gray-600">Giro Mensal</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-green-600">${(summary.daily_turnover_rate || 0).toFixed(3)}</div>
            <div class="text-sm text-gray-600">Giro Diário</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-yellow-600">${(summary.avg_occupancy_rate || 0).toFixed(1)}%</div>
            <div class="text-sm text-gray-600">Ocupação Média</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-purple-600">${summary.total_beds || 0}</div>
            <div class="text-sm text-gray-600">Total de Leitos</div>
        </div>
    `;
    
    // Daily turnover chart
    if (charts.dailyTurnover) charts.dailyTurnover.destroy();
    
    const dailyCtx = document.getElementById('daily-turnover-chart').getContext('2d');
    charts.dailyTurnover = new Chart(dailyCtx, {
        type: 'line',
        data: {
            labels: (data.daily_turnover || []).map(d => d.date),
            datasets: [{
                label: 'Admissões',
                data: (data.daily_turnover || []).map(d => d.admissions),
                borderColor: '#10b981',
                backgroundColor: '#10b98120',
                fill: false
            }, {
                label: 'Altas',
                data: (data.daily_turnover || []).map(d => d.discharges),
                borderColor: '#ef4444',
                backgroundColor: '#ef444420',
                fill: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: true, position: 'top' } },
            scales: { y: { beginAtZero: true } }
        }
    });
    
    // Sector turnover chart
    if (charts.sectorTurnover) charts.sectorTurnover.destroy();
    
    const sectorCtx = document.getElementById('sector-turnover-chart').getContext('2d');
    const sectorData = data.sector_analysis || [];
    
    charts.sectorTurnover = new Chart(sectorCtx, {
        type: 'bar',
        data: {
            labels: sectorData.map(s => s.sector_name),
            datasets: [{
                label: 'Giro Mensal',
                data: sectorData.map(s => s.turnover_rate),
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
    
    // Sector analysis table
    const sectorTableHtml = sectorData.map(sector => `
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="px-4 py-2 font-medium">${sector.sector_name}</td>
            <td class="px-4 py-2">${sector.total_beds}</td>
            <td class="px-4 py-2 text-green-600">${sector.admissions}</td>
            <td class="px-4 py-2 text-red-600">${sector.discharges}</td>
            <td class="px-4 py-2 font-bold text-blue-600">${sector.turnover_rate}</td>
            <td class="px-4 py-2">${sector.avg_stay} dias</td>
            <td class="px-4 py-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    sector.bed_utilization >= 80 ? 'bg-green-100 text-green-800' :
                    sector.bed_utilization >= 60 ? 'bg-yellow-100 text-yellow-800' :
                    'bg-red-100 text-red-800'
                }">
                    ${sector.bed_utilization}%
                </span>
            </td>
        </tr>
    `).join('');
    
    document.querySelector('#turnover-sector-table tbody').innerHTML = sectorTableHtml || 
        '<tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Nenhum dado disponível</td></tr>';
}

// Load initial report
document.addEventListener('DOMContentLoaded', function() {
    // Set default dates
    const endDate = new Date();
    const startDate = new Date();
    startDate.setMonth(startDate.getMonth() - 1);
    
    document.getElementById('end_date').value = endDate.toISOString().split('T')[0];
    document.getElementById('start_date').value = startDate.toISOString().split('T')[0];
});

// Function to populate CID tables  
function populateCidTable(tableId, cidStatistics) {
    const tableBody = document.querySelector(`#${tableId} tbody`);
    
    if (!cidStatistics || !cidStatistics.cid_list || cidStatistics.cid_list.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="3" class="px-4 py-8 text-center text-gray-500">Nenhum dado disponível</td></tr>';
        return;
    }
    
    const cidTableHtml = cidStatistics.cid_list.map(item => `
        <tr class="border-b border-gray-200 hover:bg-blue-50 cursor-pointer cid-row" 
            data-cid="${item.cid}" 
            onclick="selectCid('${item.cid}', this)">
            <td class="px-4 py-2 font-medium">${item.cid}</td>
            <td class="px-4 py-2">${item.count}</td>
            <td class="px-4 py-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    ${item.percentage}%
                </span>
            </td>
        </tr>
    `).join('');
    
    tableBody.innerHTML = cidTableHtml;
}

// Global variables for CID selection
let selectedCid = null;
let currentReportType = null;

// Function to select a CID and filter report data
function selectCid(cid, rowElement) {
    // Remove previous selection in current table
    document.querySelectorAll('.cid-row').forEach(row => {
        row.classList.remove('bg-blue-100', 'border-blue-300');
        row.classList.add('hover:bg-blue-50');
    });
    
    // Highlight selected row
    rowElement.classList.add('bg-blue-100', 'border-blue-300');
    rowElement.classList.remove('hover:bg-blue-50');
    
    // Set selected CID
    selectedCid = cid;
    currentReportType = currentReport;
    
    // Reload report with CID filter (just recalculate existing charts/data)
    loadReportWithCidFilter(cid);
}


// Function to clear CID selection
function clearCidSelection() {
    selectedCid = null;
    currentReportType = null;
    
    // Remove highlight from CID rows
    document.querySelectorAll('.cid-row').forEach(row => {
        row.classList.remove('bg-blue-100', 'border-blue-300');
        row.classList.add('hover:bg-blue-50');
    });
    
    // Reload report without filter
    if (currentReport) {
        loadReport();
    }
}

// Function to load report with CID filter
function loadReportWithCidFilter(cid) {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    const sectorId = document.getElementById('sector_filter').value;
    const transferType = document.getElementById('transfer_type_filter').value;
    
    if (!startDate || !endDate) {
        alert('Por favor, selecione o período');
        return;
    }
    
    // Show loading state
    document.getElementById('loading-state').classList.remove('hidden');
    
    const params = new URLSearchParams({
        start_date: startDate,
        end_date: endDate,
        sector_id: sectorId,
        'cid_filter[]': cid
    });
    
    // Add transfer type filter if specified
    if (transferType && currentReport === 'transfers') {
        params.append('transfer_type', transferType);
    }
    
    fetch(`/api/reports/${currentReport}?${params}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('CID filtered report data:', data);
        console.log('Total patients after CID filter:', data.summary ? data.summary.total_patients : 'N/A');
        console.log('Gender data after CID filter:', data.gender_data);
        renderReport(currentReport, data);
        document.getElementById('loading-state').classList.add('hidden');
    })
    .catch(error => {
        console.error('Error loading filtered report:', error);
        alert(`Erro ao carregar relatório filtrado ${currentReport}: ${error.message}`);
        document.getElementById('loading-state').classList.add('hidden');
    });
}

</script>
@endsection