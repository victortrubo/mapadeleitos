@extends('layouts.app')

@section('title', 'Dashboard da Unidade - Sistema de Gestão de Leitos')
@section('page-title', 'Dashboard - ' . $unit->name)
@section('page-description', $unit->code . ' • Monitoramento em tempo real')

@section('content')
<div class="space-y-8">
    <!-- Unit Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl shadow-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-xl flex items-center justify-center text-white font-bold text-xl" 
                     style="background-color: {{ $unit->primary_color ?? '#3B82F6' }}">
                    {{ substr($unit->code, -2) }}
                </div>
                <div>
                    <h1 class="text-2xl font-bold">{{ $unit->name }}</h1>
                    <p class="text-blue-100">{{ $unit->code }} • {{ $unit->city }}, {{ $unit->state }}</p>
                    <div class="flex items-center mt-2 space-x-4">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                            <span class="text-sm text-blue-100">{{ $unit->active ? 'Unidade Ativa' : 'Unidade Inativa' }}</span>
                        </div>
                        <div class="text-blue-100 text-sm">{{ now()->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </div>
            <div class="hidden lg:flex items-center space-x-6">
                <div class="bg-white/10 backdrop-blur rounded-xl p-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold">{{ $occupancyRate }}%</div>
                        <div class="text-blue-100 text-sm mt-1">Taxa de Ocupação</div>
                    </div>
                </div>
                <a href="{{ route('dashboard.network') }}" 
                   class="bg-white/10 hover:bg-white/20 backdrop-blur rounded-xl p-4 transition-colors">
                    <div class="text-center">
                        <i class="fas fa-network-wired text-2xl mb-2"></i>
                        <div class="text-sm">Ver Todas<br>as Unidades</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    <div id="alert-notifications" class="hidden">
        <!-- Alert notifications will be loaded here -->
    </div>

    <!-- Key Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Beds -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Total de Leitos</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2" id="total-beds">{{ $totalBeds }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-gray-500">Capacidade total</span>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-blue-50">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Occupied Beds -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Leitos Ocupados</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2" id="occupied-beds">{{ $occupiedBeds }}</p>
                    <div class="flex items-center mt-2">
                        <svg class="w-4 h-4 text-red-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L10.586 9H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-xs text-red-600 font-medium">Em uso</span>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-red-50">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Available Beds -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Leitos Disponíveis</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2" id="available-beds">{{ $availableBeds }}</p>
                    <div class="flex items-center mt-2">
                        <svg class="w-4 h-4 text-green-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-xs text-green-600 font-medium">Prontos</span>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-green-50">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Occupancy Rate -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Taxa de Ocupação</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2"><span id="occupancy-rate">{{ $occupancyRate }}</span>%</p>
                    <div class="flex items-center mt-2">
                        <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                            <div class="h-2 rounded-full bg-gradient-to-r {{ $occupancyRate > 85 ? 'from-red-400 to-red-600' : ($occupancyRate > 70 ? 'from-yellow-400 to-yellow-600' : 'from-green-400 to-green-600') }}" 
                                 style="width: {{ $occupancyRate }}%"></div>
                        </div>
                        <span class="text-xs text-gray-500 font-medium">{{ $occupancyRate > 85 ? 'Alta' : ($occupancyRate > 70 ? 'Média' : 'Baixa') }}</span>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-yellow-50">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Sectors Status -->
        <div class="xl:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-gray-900">Status dos Setores</h3>
                    <a href="{{ route('beds.map') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Ver Mapa →</a>
                </div>
                <div class="space-y-6">
                    @foreach($sectors as $sector)
                    <div class="bg-gray-50 rounded-xl p-6 hover:bg-gray-100 transition-colors duration-200" data-sector-id="{{ $sector->id }}">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-4 h-4 rounded-full" style="background-color: {{ $sector->color }}"></div>
                                <span class="font-semibold text-lg text-gray-900">{{ $sector->name }}</span>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold text-gray-900">
                                    <span class="occupied-count">{{ $sector->occupied_beds }}</span>/<span class="text-gray-500">{{ $sector->total_beds }}</span>
                                </div>
                                <div class="text-sm text-gray-500">leitos</div>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center mb-3">
                            <div class="flex space-x-6 text-sm">
                                <div class="flex items-center space-x-2">
                                    <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                    <span class="text-gray-600"><span class="occupied-count font-medium">{{ $sector->occupied_beds }}</span> ocupados</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                    <span class="text-gray-600"><span class="available-count font-medium">{{ $sector->available_beds }}</span> disponíveis</span>
                                </div>
                            </div>
                            <span class="text-lg font-bold text-gray-900 occupancy-rate">{{ $sector->occupancy_rate }}%</span>
                        </div>
                        
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="h-3 rounded-full transition-all duration-500 bg-gradient-to-r {{ $sector->occupancy_rate > 85 ? 'from-red-400 to-red-600' : ($sector->occupancy_rate > 70 ? 'from-yellow-400 to-yellow-600' : 'from-green-400 to-green-600') }}" 
                                 style="width: {{ $sector->occupancy_rate }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Statistics and Chart -->
        <div class="space-y-6">
            <!-- Occupancy Chart -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Distribuição dos Leitos</h3>
                <div class="h-64">
                    <canvas id="occupancy-chart"></canvas>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Estatísticas Rápidas</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                            <span class="text-sm font-medium text-gray-700">Admissões Hoje</span>
                        </div>
                        <span class="font-bold text-blue-600" id="admissions-today">{{ $recentMovements->where('movement_type', 'admissao')->where('movement_date', '>=', today())->count() }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                            <span class="text-sm font-medium text-gray-700">Altas Hoje</span>
                        </div>
                        <span class="font-bold text-green-600" id="discharges-today">{{ $recentMovements->whereIn('movement_type', ['alta', 'obito', 'evasao'])->where('movement_date', '>=', today())->count() }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-purple-500 rounded-full"></div>
                            <span class="text-sm font-medium text-gray-700">Transferências</span>
                        </div>
                        <span class="font-bold text-purple-600" id="transfers-today">{{ $todayTransfers }}</span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                            <span class="text-sm font-medium text-gray-700">Tempo Médio</span>
                        </div>
                        <span class="font-bold text-yellow-600">{{ $averageStay }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                            <span class="text-sm font-medium text-gray-700">Ventilação Mecânica</span>
                        </div>
                        <span class="font-bold text-red-600">{{ $mechanicalVentilation }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-indigo-50 rounded-lg">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-indigo-500 rounded-full"></div>
                            <span class="text-sm font-medium text-gray-700">Pacientes na Unidade</span>
                        </div>
                        <span class="font-bold text-indigo-600">{{ $activePatients }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Movements -->
    <div class="bg-white rounded-2xl shadow-lg">
        <div class="px-8 py-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold text-gray-900">Movimentações Recentes</h3>
                <a href="{{ route('movements.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Ver todas →</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Paciente</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Movimento</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Origem</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Destino</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Data/Hora</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($recentMovements->take(8) as $movement)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                    {{ substr($movement->patient->name, 0, 2) }}
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-semibold text-gray-900">{{ $movement->patient->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $movement->patient->cpf }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold 
                                {{ $movement->movement_type === 'admissao' ? 'bg-blue-100 text-blue-800' : 
                                   (in_array($movement->movement_type, ['alta', 'obito', 'evasao']) ? 'bg-green-100 text-green-800' : 
                                   'bg-purple-100 text-purple-800') }}">
                                @if($movement->movement_type === 'admissao')
                                    📥 Admissão
                                @elseif($movement->movement_type === 'alta')
                                    📤 Alta Médica
                                @elseif($movement->movement_type === 'obito')
                                    ⚰️ Óbito
                                @elseif($movement->movement_type === 'evasao')
                                    🏃 Evasão
                                @elseif($movement->movement_type === 'transferencia_interna')
                                    🔄 Transferência Interna
                                @elseif($movement->movement_type === 'transferencia_externa')
                                    🚑 Transferência Externa
                                @else
                                    🔄 {{ ucfirst($movement->movement_type) }}
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $movement->fromBed ? $movement->fromBed->sector->name . ' - Leito ' . $movement->fromBed->number : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $movement->toBed ? $movement->toBed->sector->name . ' - Leito ' . $movement->toBed->number : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div>{{ $movement->movement_date->format('d/m/Y') }}</div>
                            <div class="text-xs text-gray-400">{{ $movement->movement_date->format('H:i') }}</div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Initialize Chart with enhanced styling
    const ctx = document.getElementById('occupancy-chart').getContext('2d');
    let chart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Ocupados', 'Disponíveis', 'Manutenção'],
            datasets: [{
                data: [{{ $occupiedBeds }}, {{ $availableBeds }}, {{ $totalBeds - $occupiedBeds - $availableBeds }}],
                backgroundColor: [
                    'rgba(239, 68, 68, 0.8)',   // Red for occupied
                    'rgba(34, 197, 94, 0.8)',   // Green for available
                    'rgba(251, 191, 36, 0.8)'   // Yellow for maintenance
                ],
                borderColor: [
                    'rgba(239, 68, 68, 1)',
                    'rgba(34, 197, 94, 1)',
                    'rgba(251, 191, 36, 1)'
                ],
                borderWidth: 3,
                hoverBorderWidth: 4,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        font: {
                            size: 12,
                            weight: '600'
                        },
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            const percentage = ((context.parsed / {{ $totalBeds }}) * 100).toFixed(1);
                            return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                        }
                    }
                }
            },
            animation: {
                animateRotate: true,
                animateScale: false,
                duration: 2000,
                easing: 'easeOutQuart'
            }
        }
    });

    // Load alert notifications with enhanced styling
    function loadAlertNotifications() {
        fetch('/api/alerts/dashboard')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('alert-notifications');
                
                if (data.alerts && data.alerts.length > 0) {
                    container.innerHTML = `
                        <div class="bg-gradient-to-r from-red-50 to-orange-50 rounded-2xl shadow-lg p-6 border-l-4 border-red-500">
                            <div class="flex justify-between items-center mb-6">
                                <div class="flex items-center space-x-3">
                                    <div class="p-2 bg-red-100 rounded-xl">
                                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.19 2.5 1.732 2.5z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-red-800">Alertas Críticos</h3>
                                        <p class="text-red-600 text-sm">${data.summary.total_active} alertas ativos requerem atenção</p>
                                    </div>
                                </div>
                                <a href="{{ route('alerts.index') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200">Ver todos</a>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                ${data.alerts.slice(0, 4).map(alert => `
                                    <div class="bg-white rounded-xl p-4 shadow-sm border border-red-100 hover:border-red-200 transition-colors duration-200">
                                        <div class="flex items-start space-x-3">
                                            <div class="text-2xl">${alert.icon}</div>
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-2 mb-2">
                                                    <h4 class="font-semibold text-gray-900 text-sm">${alert.title}</h4>
                                                    <span class="px-2 py-1 text-xs rounded-full font-medium" style="background-color: ${alert.priority_color}20; color: ${alert.priority_color}">
                                                        ${alert.priority}
                                                    </span>
                                                </div>
                                                <p class="text-sm text-gray-600 mb-2">${alert.message}</p>
                                                <p class="text-xs text-gray-500">${alert.age}</p>
                                            </div>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    `;
                    container.classList.remove('hidden');
                } else {
                    container.classList.add('hidden');
                }
            })
            .catch(error => console.error('Error loading alerts:', error));
    }

    // Enhanced real-time updates with animations
    function updateDashboard() {
        fetch('/api/realtime-data')
            .then(response => response.json())
            .then(data => {
                // Animate number updates
                function animateNumber(element, newValue) {
                    const currentValue = parseInt(element.textContent);
                    if (currentValue !== newValue) {
                        element.style.transform = 'scale(1.1)';
                        element.style.transition = 'transform 0.3s ease';
                        setTimeout(() => {
                            element.textContent = newValue;
                            element.style.transform = 'scale(1)';
                        }, 150);
                    }
                }

                // Update summary metrics with animations
                animateNumber(document.getElementById('total-beds'), data.summary.total_beds);
                animateNumber(document.getElementById('occupied-beds'), data.summary.occupied_beds);
                animateNumber(document.getElementById('available-beds'), data.summary.available_beds);
                animateNumber(document.getElementById('occupancy-rate'), data.summary.occupancy_rate);
                
                // Update sectors with smooth transitions
                data.sectors.forEach(sector => {
                    const sectorElement = document.querySelector(`[data-sector-id="${sector.id}"]`);
                    if (sectorElement) {
                        const progressBar = sectorElement.querySelector('.h-3 div');
                        const occupiedCount = sectorElement.querySelector('.occupied-count');
                        const availableCount = sectorElement.querySelector('.available-count');
                        const occupancyRate = sectorElement.querySelector('.occupancy-rate');
                        
                        // Smooth progress bar animation
                        progressBar.style.width = sector.occupancy_rate + '%';
                        
                        // Update color based on occupancy
                        const colorClass = sector.occupancy_rate > 85 ? 'from-red-400 to-red-600' : 
                                         sector.occupancy_rate > 70 ? 'from-yellow-400 to-yellow-600' : 
                                         'from-green-400 to-green-600';
                        progressBar.className = `h-3 rounded-full transition-all duration-500 bg-gradient-to-r ${colorClass}`;
                        
                        occupiedCount.textContent = sector.occupied_beds;
                        availableCount.textContent = sector.available_beds;
                        occupancyRate.textContent = sector.occupancy_rate + '%';
                    }
                });
                
                // Update chart with animation
                chart.data.datasets[0].data = [
                    data.summary.occupied_beds, 
                    data.summary.available_beds, 
                    data.summary.total_beds - data.summary.occupied_beds - data.summary.available_beds
                ];
                chart.update('active');
                
                // Update alert notifications
                loadAlertNotifications();
            })
            .catch(error => {
                console.error('Error updating dashboard:', error);
                // Show connection error indicator
                const indicator = document.querySelector('.animate-pulse');
                if (indicator) {
                    indicator.classList.add('bg-red-400');
                    indicator.classList.remove('bg-green-400');
                }
            });
    }

    // Initialize on page load with staggered animations
    document.addEventListener('DOMContentLoaded', function() {
        // Animate cards on load
        const cards = document.querySelectorAll('.grid > div');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });

        loadAlertNotifications();
        
        // Update every 30 seconds
        setInterval(updateDashboard, 30000);
        
        // Update immediately after 2 seconds
        setTimeout(updateDashboard, 2000);
    });

    // Add smooth scroll behavior for links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>
@endsection