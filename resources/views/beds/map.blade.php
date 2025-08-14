@extends('layouts.app')

@section('title', 'Mapa Visual de Leitos')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Mapa Visual de Leitos</h2>
                <p class="text-gray-600 mt-1">Visualização em tempo real da ocupação dos leitos por setor</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-sm">
                    <span class="text-gray-500">Última atualização:</span>
                    <span id="last-update">{{ now()->format('H:i:s') }}</span>
                </div>
                <button onclick="refreshMap()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                    Atualizar
                </button>
            </div>
        </div>
    </div>

    <!-- Legend -->
    <div class="bg-white rounded-lg shadow-md p-4">
        <h3 class="text-lg font-semibold mb-3">Legenda</h3>
        <div class="flex flex-wrap gap-6">
            <div class="flex items-center">
                <div class="w-4 h-4 bg-green-500 rounded mr-2"></div>
                <span class="text-sm">Disponível</span>
            </div>
            <div class="flex items-center">
                <div class="w-4 h-4 bg-red-500 rounded mr-2"></div>
                <span class="text-sm">Ocupado</span>
            </div>
            <div class="flex items-center">
                <div class="w-4 h-4 bg-yellow-500 rounded mr-2"></div>
                <span class="text-sm">Limpeza</span>
            </div>
            <div class="flex items-center">
                <div class="w-4 h-4 bg-orange-500 rounded mr-2"></div>
                <span class="text-sm">Manutenção</span>
            </div>
            <div class="flex items-center">
                <div class="w-4 h-4 bg-gray-500 rounded mr-2"></div>
                <span class="text-sm">Bloqueado</span>
            </div>
            <div class="flex items-center">
                <div class="w-4 h-4 bg-red-500 rounded mr-2 animate-pulse"></div>
                <span class="text-sm">Internação Prolongada (>10 dias)</span>
            </div>
            <div class="flex items-center">
                <div class="w-2 h-2 bg-red-400 rounded-full mr-3"></div>
                <span class="text-sm">Ventilação Mecânica</span>
            </div>
            <div class="flex items-center">
                <div class="w-2 h-2 bg-yellow-400 rounded-full mr-3"></div>
                <span class="text-sm">Pendências Ativas</span>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-4">
        <div class="flex flex-wrap gap-4 items-center">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Filtrar por Status:</label>
                <select id="status-filter" class="px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">Todos</option>
                    <option value="disponivel">Disponível</option>
                    <option value="ocupado">Ocupado</option>
                    <option value="limpeza">Limpeza</option>
                    <option value="manutencao">Manutenção</option>
                    <option value="bloqueado">Bloqueado</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Filtrar por Tipo:</label>
                <select id="type-filter" class="px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">Todos</option>
                    <option value="clinico">Clínico</option>
                    <option value="cirurgico">Cirúrgico</option>
                    <option value="uti_adulto">UTI Adulto</option>
                    <option value="uti_pediatrico">UTI Pediátrico</option>
                    <option value="isolamento">Isolamento</option>
                </select>
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Buscar Paciente:</label>
                <input type="text" id="patient-search" placeholder="Nome do paciente..." 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
        </div>
    </div>

    <!-- Sectors Map -->
    <div class="space-y-6" id="sectors-map">
        @foreach($sectors as $sector)
        <div class="bg-white rounded-lg shadow-md overflow-hidden sector-container" data-sector-id="{{ $sector->id }}">
            <!-- Sector Header -->
            <div class="px-6 py-4 border-b" style="background-color: {{ $sector->color }}20; border-color: {{ $sector->color }}40;">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-bold" style="color: {{ $sector->color }}">{{ $sector->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $sector->description }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold text-gray-900">
                            <span class="occupied-count">{{ $sector->beds->where('status', 'ocupado')->count() }}</span>/<span class="total-count">{{ $sector->beds->count() }}</span>
                        </div>
                        <div class="text-sm text-gray-600">
                            <span class="occupancy-rate">{{ $sector->occupancy_rate }}%</span> ocupação
                        </div>
                    </div>
                </div>
            </div>

            <!-- Beds Grid -->
            <div class="p-6">
                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 xl:grid-cols-10 gap-3">
                    @foreach($sector->beds->sortBy('number') as $bed)
                    <div class="bed-card relative group cursor-pointer transition-all duration-200 hover:scale-105" 
                         data-bed-id="{{ $bed->id }}"
                         data-status="{{ $bed->status }}"
                         data-type="{{ $bed->type }}"
                         data-patient-name="{{ $bed->currentPatient?->name }}"
                         onclick="showBedDetails({{ $bed->id }})">
                        
                        <!-- Bed Visual -->
                        <div class="aspect-square rounded-lg border-2 border-gray-300 flex flex-col items-center justify-center text-white font-bold text-sm relative overflow-hidden"
                             style="background-color: {{ $bed->status_color }}">
                            
                            <!-- Bed Number -->
                            <div class="text-xs font-medium mb-1">{{ $bed->number }}</div>
                            
                            <!-- Bed Type Icon -->
                            <div class="text-xs opacity-75">
                                @switch($bed->type)
                                    @case('uti_adulto')
                                    @case('uti_pediatrico')
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        @break
                                    @case('cirurgico')
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                        </svg>
                                        @break
                                    @default
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                                        </svg>
                                @endswitch
                            </div>
                            
                            <!-- Patient Indicators -->
                            @if($bed->currentPatient)
                                @php 
                                    $daysOfStay = max(0, floor($bed->currentPatient->admission_date ? $bed->currentPatient->admission_date->diffInDays(now()) : 0));
                                @endphp
                                <div class="absolute top-1 right-1 flex flex-col space-y-1">
                                    <div class="w-2 h-2 bg-white rounded-full {{ $daysOfStay > 10 ? 'animate-pulse' : '' }}"></div>
                                    
                                    @if($bed->currentPatient->mechanical_ventilation)
                                        <div class="w-2 h-2 bg-red-400 rounded-full" title="Ventilação Mecânica"></div>
                                    @endif
                                    
                                    @if($bed->currentPatient->pendencies->whereIn('status', ['pendente', 'em_andamento'])->count() > 0)
                                        <div class="w-2 h-2 bg-yellow-400 rounded-full" title="Pendências Ativas"></div>
                                    @endif
                                </div>
                            @endif
                            
                            <!-- Maintenance/Clean Indicator -->
                            @if(in_array($bed->status, ['limpeza', 'manutencao']))
                                <div class="absolute bottom-1 right-1">
                                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Tooltip -->
                        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-2 bg-gray-900 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity z-10 whitespace-nowrap">
                            <div class="font-medium">Leito {{ $bed->number }}</div>
                            <div>
                                @switch($bed->type)
                                    @case('standard')
                                        Padrão
                                        @break
                                    @case('icu')
                                        UTI
                                        @break
                                    @case('isolation')
                                        Isolamento
                                        @break
                                    @case('clinico')
                                        Clínico
                                        @break
                                    @case('cirurgico')
                                        Cirúrgico
                                        @break
                                    @case('uti_adulto')
                                        UTI Adulto
                                        @break
                                    @case('uti_pediatrico')
                                        UTI Pediátrico
                                        @break
                                    @default
                                        {{ ucfirst(str_replace('_', ' ', $bed->type)) }}
                                @endswitch
                            </div>
                            <div>Status: 
                                @switch($bed->status)
                                    @case('available')
                                        Disponível
                                        @break
                                    @case('occupied')
                                        Ocupado
                                        @break
                                    @case('cleaning')
                                        Limpeza
                                        @break
                                    @case('maintenance')
                                        Manutenção
                                        @break
                                    @case('blocked')
                                        Bloqueado
                                        @break
                                    @case('disponivel')
                                        Disponível
                                        @break
                                    @case('ocupado')
                                        Ocupado
                                        @break
                                    @case('limpeza')
                                        Limpeza
                                        @break
                                    @case('manutencao')
                                        Manutenção
                                        @break
                                    @case('bloqueado')
                                        Bloqueado
                                        @break
                                    @default
                                        {{ ucfirst($bed->status) }}
                                @endswitch
                            </div>
                            @if($bed->currentPatient)
                                <div class="border-t border-gray-700 mt-1 pt-1">
                                    <div>{{ $bed->currentPatient->name }}</div>
                                    <div>{{ $bed->currentPatient->age }} anos</div>
                                    <div>{{ $bed->currentPatient->stay_duration }}</div>
                                </div>
                            @endif
                            <!-- Tooltip Arrow -->
                            <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-gray-900"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Bed Details Modal -->
<div id="bed-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-2xl w-full max-h-screen overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold" id="modal-title">Detalhes do Leito</h3>
                    <button onclick="closeBedModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                
                <div id="modal-content">
                    <div class="animate-pulse">
                        <div class="h-4 bg-gray-200 rounded w-3/4 mb-2"></div>
                        <div class="h-4 bg-gray-200 rounded w-1/2 mb-2"></div>
                        <div class="h-4 bg-gray-200 rounded w-5/6"></div>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end space-x-3">
                    <button onclick="closeBedModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Fechar
                    </button>
                    <button id="action-button" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 hidden">
                        Alterar Status
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentBedId = null;

// Refresh map data
function refreshMap() {
    fetch('/api/realtime-data')
        .then(response => response.json())
        .then(data => {
            // Update sector occupancy
            data.sectors.forEach(sector => {
                const sectorElement = document.querySelector(`[data-sector-id="${sector.id}"]`);
                if (sectorElement) {
                    sectorElement.querySelector('.occupied-count').textContent = sector.occupied_beds;
                    sectorElement.querySelector('.occupancy-rate').textContent = sector.occupancy_rate + '%';
                }
            });
            
            document.getElementById('last-update').textContent = new Date().toLocaleTimeString('pt-BR');
        })
        .catch(error => console.error('Error refreshing map:', error));
}

// Show bed details modal
function showBedDetails(bedId) {
    currentBedId = bedId;
    document.getElementById('bed-modal').classList.remove('hidden');
    
    fetch(`/beds/${bedId}`)
        .then(response => response.json())
        .then(bed => {
            document.getElementById('modal-title').textContent = `Leito ${bed.number} - ${bed.sector}`;
            
            let content = `
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Tipo</label>
                            <p class="text-gray-900">${getBedTypeLabel(bed.type)}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Status</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-${getStatusColor(bed.status)}-100 text-${getStatusColor(bed.status)}-800">
                                ${getBedStatusLabel(bed.status)}
                            </span>
                        </div>
                    </div>
            `;
            
            if (bed.equipment && Object.keys(bed.equipment).length > 0) {
                content += `
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Equipamentos</label>
                        <div class="flex flex-wrap gap-2 mt-1">
                `;
                Object.entries(bed.equipment).forEach(([key, value]) => {
                    if (value) {
                        const equipmentLabel = getEquipmentLabel(key);
                        content += `<span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">${equipmentLabel}</span>`;
                    }
                });
                content += `</div></div>`;
            }
            
            if (bed.observations) {
                content += `
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Observações</label>
                        <p class="text-gray-900">${bed.observations}</p>
                    </div>
                `;
            }
            
            if (bed.patient) {
                content += `
                    <div class="border-t pt-4">
                        <h4 class="font-medium text-gray-900 mb-3">Paciente Atual</h4>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Nome</label>
                                    <p class="text-gray-900">${bed.patient.name}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Idade</label>
                                    <p class="text-gray-900">${bed.patient.age} anos</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Admissão</label>
                                    <p class="text-gray-900">${bed.patient.admission_date || '-'}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Tempo Internação</label>
                                    <p class="text-gray-900 ${bed.patient.days_of_stay_as_number > 10 ? 'text-red-600 font-medium' : ''}">${bed.patient.stay_duration || bed.patient.days_of_stay}</p>
                                </div>
                            </div>
                            ${bed.patient.diagnosis ? `
                                <div class="mt-3">
                                    <label class="block text-sm font-medium text-gray-600">Diagnóstico</label>
                                    <p class="text-gray-900">${bed.patient.diagnosis}</p>
                                </div>
                            ` : ''}
                            ${bed.patient.doctor ? `
                                <div class="mt-3">
                                    <label class="block text-sm font-medium text-gray-600">Médico Responsável</label>
                                    <p class="text-gray-900">${bed.patient.doctor}</p>
                                </div>
                            ` : ''}
                            <div class="mt-3">
                                <label class="block text-sm font-medium text-gray-600">Ventilação Mecânica</label>
                                <p class="text-gray-900">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${bed.patient.mechanical_ventilation ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'}">
                                        <i class="fas fa-${bed.patient.mechanical_ventilation ? 'lungs' : 'check'} mr-1"></i>
                                        ${bed.patient.mechanical_ventilation ? 'Sim' : 'Não'}
                                    </span>
                                </p>
                            </div>
                            ${bed.patient.pendencies && bed.patient.pendencies.length > 0 ? `
                                <div class="mt-3">
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Pendências Ativas</label>
                                    <div class="space-y-2">
                                        ${bed.patient.pendencies.map(pendency => `
                                            <div class="bg-white border rounded-lg p-3">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex-1">
                                                        <p class="font-medium text-gray-900 text-sm">
                                                            ${pendency.type_name || pendency.description}
                                                        </p>
                                                        <div class="flex items-center space-x-2 mt-1">
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium" 
                                                                  style="background-color: ${pendency.priority_color}20; color: ${pendency.priority_color};">
                                                                ${pendency.priority.charAt(0).toUpperCase() + pendency.priority.slice(1)}
                                                            </span>
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium"
                                                                  style="background-color: ${pendency.status_color}20; color: ${pendency.status_color};">
                                                                ${pendency.status === 'pendente' ? 'Pendente' : pendency.status === 'em_andamento' ? 'Em Andamento' : 'Concluída'}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        `).join('')}
                                    </div>
                                </div>
                            ` : `
                                <div class="mt-3">
                                    <label class="block text-sm font-medium text-gray-600">Pendências</label>
                                    <p class="text-gray-500 text-sm">Nenhuma pendência ativa</p>
                                </div>
                            `}
                        </div>
                    </div>
                `;
            }
            
            if (bed.recent_movements && bed.recent_movements.length > 0) {
                content += `
                    <div class="border-t pt-4">
                        <h4 class="font-medium text-gray-900 mb-3">Movimentações Recentes</h4>
                        <div class="space-y-2">
                `;
                bed.recent_movements.forEach(movement => {
                    const movementType = getMovementTypeLabel(movement.type);
                    content += `
                        <div class="flex justify-between items-center text-sm">
                            <div>
                                <span class="font-medium">${movementType}</span>
                                - ${movement.patient}
                            </div>
                            <span class="text-gray-500">${movement.date}</span>
                        </div>
                    `;
                });
                content += `</div></div>`;
            }
            
            content += `</div>`;
            
            document.getElementById('modal-content').innerHTML = content;
        })
        .catch(error => {
            console.error('Error loading bed details:', error);
            document.getElementById('modal-content').innerHTML = '<p class="text-red-600">Erro ao carregar dados do leito.</p>';
        });
}

function closeBedModal() {
    document.getElementById('bed-modal').classList.add('hidden');
    currentBedId = null;
}

function getStatusColor(status) {
    const colors = {
        'disponivel': 'green',
        'available': 'green',
        'ocupado': 'red',
        'occupied': 'red',
        'limpeza': 'yellow',
        'cleaning': 'yellow',
        'manutencao': 'orange',
        'maintenance': 'orange',
        'bloqueado': 'gray',
        'blocked': 'gray'
    };
    return colors[status] || 'gray';
}

function getBedTypeLabel(type) {
    const types = {
        'standard': 'Padrão',
        'icu': 'UTI',
        'isolation': 'Isolamento',
        'clinico': 'Clínico',
        'cirurgico': 'Cirúrgico',
        'uti_adulto': 'UTI Adulto',
        'uti_pediatrico': 'UTI Pediátrico'
    };
    return types[type] || type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
}

function getBedStatusLabel(status) {
    const statuses = {
        'disponivel': 'Disponível',
        'available': 'Disponível',
        'ocupado': 'Ocupado',
        'occupied': 'Ocupado',
        'limpeza': 'Limpeza',
        'cleaning': 'Limpeza',
        'manutencao': 'Manutenção',
        'maintenance': 'Manutenção',
        'bloqueado': 'Bloqueado',
        'blocked': 'Bloqueado'
    };
    return statuses[status] || status.charAt(0).toUpperCase() + status.slice(1);
}

function getEquipmentLabel(equipment) {
    const equipments = {
        'ventilator': 'Ventilador',
        'monitor': 'Monitor',
        'oxygen': 'Oxigênio',
        'suction': 'Aspiração',
        'defibrillator': 'Desfibrilador',
        'infusion_pump': 'Bomba Infusão',
        'dialysis': 'Diálise',
        'x_ray': 'Raio-X',
        'ecg': 'ECG'
    };
    return equipments[equipment] || equipment.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
}

function getMovementTypeLabel(type) {
    const movements = {
        'admission': 'Admissão',
        'transfer': 'Transferência',
        'discharge': 'Alta',
        'death': 'Óbito',
        'escape': 'Evasão',
        'internacao': 'Internação',
        'alta': 'Alta',
        'transferencia': 'Transferência',
        'obito': 'Óbito',
        'evasao': 'Evasão'
    };
    return movements[type] || type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
}

// Filter functionality
document.getElementById('status-filter').addEventListener('change', applyFilters);
document.getElementById('type-filter').addEventListener('change', applyFilters);
document.getElementById('patient-search').addEventListener('input', applyFilters);

function applyFilters() {
    const statusFilter = document.getElementById('status-filter').value;
    const typeFilter = document.getElementById('type-filter').value;
    const patientSearch = document.getElementById('patient-search').value.toLowerCase();
    
    document.querySelectorAll('.bed-card').forEach(bed => {
        const bedStatus = bed.dataset.status;
        const bedType = bed.dataset.type;
        const patientName = bed.dataset.patientName ? bed.dataset.patientName.toLowerCase() : '';
        
        let show = true;
        
        if (statusFilter && bedStatus !== statusFilter) show = false;
        if (typeFilter && bedType !== typeFilter) show = false;
        if (patientSearch && !patientName.includes(patientSearch)) show = false;
        
        bed.style.display = show ? 'block' : 'none';
    });
}

// Auto refresh every 60 seconds
setInterval(refreshMap, 60000);

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeBedModal();
    }
});
</script>
@endsection