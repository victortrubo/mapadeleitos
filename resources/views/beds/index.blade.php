@extends('layouts.app')

@section('title', 'Gerenciar Leitos')

@section('content')

<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Gerenciamento de Leitos</h2>
                <p class="text-gray-600 mt-1">Controle e monitoramento de todos os leitos do hospital</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('beds.map') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    Mapa Visual
                </a>
                <a href="{{ route('pendency-types.index') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md flex items-center">
                    <i class="fas fa-cogs mr-2"></i>
                    Tipos de Pendências
                </a>
                <a href="{{ route('pendencies.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md flex items-center">
                    <i class="fas fa-clipboard-list mr-2"></i>
                    Todas as Pendências
                </a>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total de Leitos</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalBeds }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Disponíveis</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $availableBeds }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Ocupados</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $occupiedBeds }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.96-.833-2.73 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Manutenção</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $maintenanceBeds }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sectors List -->
    @foreach($sectors as $sector)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Sector Header -->
        <div class="px-6 py-4 border-b" style="background-color: {{ $sector->color }}20; border-color: {{ $sector->color }}40;">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-bold" style="color: {{ $sector->color }}">{{ $sector->name }}</h3>
                    <p class="text-sm text-gray-600">{{ $sector->description }}</p>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900">
                        {{ $sector->beds->where('status', 'ocupado')->count() }}/{{ $sector->beds->count() }}
                    </div>
                    <div class="text-sm text-gray-600">
                        {{ $sector->occupancy_rate }}% ocupação
                    </div>
                </div>
            </div>
        </div>

        <!-- Beds Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Leito</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paciente</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dados Médicos</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tempo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Equipamentos</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pendências</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($sector->beds->sortBy('number') as $bed)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-4 h-4 rounded mr-3" style="background-color: {{ $bed->status_color }}"></div>
                                <div class="text-sm font-medium text-gray-900">{{ $bed->number }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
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
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                  style="background-color: {{ $bed->status_color }}20; color: {{ $bed->status_color }}">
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
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($bed->currentPatient)
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $bed->currentPatient->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $bed->currentPatient->age }} anos</div>
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            @if($bed->currentPatient)
                                <div class="space-y-1.5">
                                    <!-- CIL Badge -->
                                    @if($bed->currentPatient->cil)
                                        <div>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                CIL: {{ $bed->currentPatient->cil }}
                                            </span>
                                        </div>
                                    @endif
                                    
                                    <!-- Diagnóstico -->
                                    @if($bed->currentPatient->main_diagnosis_cid10)
                                        <div class="text-xs">
                                            <span class="font-medium text-gray-700">Diagnóstico:</span>
                                            <div class="text-gray-600 mt-0.5">{{ $bed->currentPatient->main_diagnosis_cid10 }}</div>
                                        </div>
                                    @endif
                                    
                                    <!-- Médico Responsável -->
                                    @if($bed->currentPatient->responsible_doctor)
                                        <div class="text-xs">
                                            <span class="font-medium text-gray-700">Responsável:</span>
                                            <div class="text-gray-600 mt-0.5">Dr(a) {{ $bed->currentPatient->responsible_doctor }}</div>
                                        </div>
                                    @endif
                                    
                                    <!-- Ventilação Mecânica -->
                                    @if($bed->currentPatient->mechanical_ventilation)
                                        <div>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 16a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"/>
                                                </svg>
                                                Ventilação Mecânica
                                            </span>
                                        </div>
                                    @endif
                                    
                                    <!-- Comorbidades -->
                                    @if($bed->currentPatient->comorbidities)
                                        <div class="text-xs">
                                            <span class="font-medium text-gray-700">Comorbidades:</span>
                                            <div class="text-gray-600 mt-0.5" title="{{ $bed->currentPatient->comorbidities }}">
                                                {{ Str::limit($bed->currentPatient->comorbidities, 35) }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($bed->currentPatient && $bed->currentPatient->admission_date)
                                <div class="space-y-1">
                                    <!-- Total stay time -->
                                    <div class="{{ $bed->currentPatient->days_of_stay_as_number > 10 ? 'text-red-600 font-medium' : 'text-gray-900 font-medium' }}">
                                        <span class="font-semibold">Total na unidade:</span> {{ $bed->currentPatient->stay_duration }}
                                    </div>
                                    
                                    <!-- Current bed time (always show if patient has current bed) -->
                                    @if($bed->currentPatient->current_bed_id)
                                        <div class="text-sm {{ $bed->currentPatient->has_transfers ? 'text-blue-600' : 'text-gray-500' }}">
                                            <span class="font-medium">Leito atual:</span> {{ $bed->currentPatient->current_bed_stay_duration }}
                                        </div>
                                    @endif
                                    
                                    <!-- Admission date -->
                                    <div class="text-xs text-gray-500">
                                        Admissão: {{ $bed->currentPatient->admission_date->format('d/m/Y H:i') }}
                                    </div>
                                    
                                    <!-- Transfer history hint -->
                                    @if($bed->currentPatient->has_transfers)
                                        <div class="text-xs text-amber-600 font-medium">
                                            <i class="fas fa-exchange-alt mr-1"></i>Com transferências
                                        </div>
                                    @endif
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($bed->equipment)
                                <div class="flex flex-wrap gap-1">
                                    @foreach($bed->equipment as $equipment => $available)
                                        @if($available)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">
                                                @switch($equipment)
                                                    @case('ventilator')
                                                        Ventilador
                                                        @break
                                                    @case('monitor')
                                                        Monitor
                                                        @break
                                                    @case('oxygen')
                                                        Oxigênio
                                                        @break
                                                    @case('suction')
                                                        Aspiração
                                                        @break
                                                    @case('defibrillator')
                                                        Desfibrilador
                                                        @break
                                                    @case('infusion_pump')
                                                        Bomba Infusão
                                                        @break
                                                    @default
                                                        {{ ucfirst(str_replace('_', ' ', $equipment)) }}
                                                @endswitch
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($bed->currentPatient)
                                <!-- Patient pendencies section -->
                                <div class="text-center">
                                    <div class="space-y-1 mb-2">
                                        @php
                                            $activePendencies = $bed->currentPatient->pendencies->whereIn('status', ['pendente', 'em_andamento']);
                                            $hasPendencies = $activePendencies->count() > 0;
                                        @endphp
                                        
                                        @if($hasPendencies)
                                            @foreach($activePendencies->take(2) as $pendency)
                                                <div class="inline-flex items-center px-2 py-1 rounded-full text-xs" 
                                                     style="background-color: {{ $pendency->priority_color }}20; color: {{ $pendency->priority_color }};">
                                                    @if($pendency->pendencyType)
                                                        {{ $pendency->pendencyType->name }}
                                                    @else
                                                        {{ $pendency->description }}
                                                    @endif
                                                </div>
                                            @endforeach
                                            @if($activePendencies->count() > 2)
                                                <div class="text-xs text-gray-500">
                                                    +{{ $activePendencies->count() - 2 }} mais
                                                </div>
                                            @endif
                                        @else
                                            <div class="text-gray-400 text-sm">Sem pendências</div>
                                        @endif
                                    </div>
                                    
                                    <div>
                                        <a href="#" 
                                           data-patient-id="{{ $bed->currentPatient->id }}"
                                           class="pendency-btn inline-flex items-center px-2 py-1 text-xs text-blue-600 hover:text-blue-900 border border-blue-300 rounded hover:bg-blue-50"
                                           onclick="openPendenciesModal({{ $bed->currentPatient->id }}); return false;">
                                            <i class="fas fa-{{ $hasPendencies ? 'cog' : 'plus' }} mr-1"></i>
                                            {{ $hasPendencies ? 'Gerenciar' : 'Cadastrar' }}
                                        </a>
                                    </div>
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex flex-wrap gap-2">
                                <button onclick="showBedDetails({{ $bed->id }})" 
                                        class="text-blue-600 hover:text-blue-900">Ver</button>
                                
                                @if(in_array($bed->status, ['disponivel', 'available']))
                                    <button onclick="showAdmitModal({{ $bed->id }})" 
                                            class="text-green-600 hover:text-green-900">Internar</button>
                                @endif
                                
                                @if(in_array($bed->status, ['ocupado', 'occupied']) && $bed->currentPatient)
                                    <!-- Actions for occupied beds with patients -->
                                    <button onclick="showTransferModal({{ $bed->currentPatient->id }})" 
                                            class="text-yellow-600 hover:text-yellow-900">Transferir</button>
                                    <button onclick="showDischargeModal({{ $bed->currentPatient->id }})" 
                                            class="text-red-600 hover:text-red-900">Alta</button>
                                    <a href="{{ route('patients.show', $bed->currentPatient) }}" 
                                       class="text-purple-600 hover:text-purple-900">Paciente</a>
                                @endif
                                
                                @if(!in_array($bed->status, ['ocupado', 'occupied']) || !$bed->currentPatient)
                                    <button onclick="showStatusModal({{ $bed->id }}, '{{ $bed->status }}')" 
                                            class="text-indigo-600 hover:text-indigo-900">Status</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
</div>

<!-- Status Modal -->
<div id="status-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-md w-full">
            <form id="status-form">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Alterar Status do Leito</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Novo Status</label>
                            <select id="status" name="status" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                                <option value="">Selecione...</option>
                                <option value="disponivel">Disponível</option>
                                <option value="limpeza">Limpeza</option>
                                <option value="manutencao">Manutenção</option>
                                <option value="bloqueado">Bloqueado</option>
                            </select>
                        </div>
                        <div>
                            <label for="observations" class="block text-sm font-medium text-gray-700">Observações</label>
                            <textarea id="observations" name="observations" rows="3" 
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="px-6 py-3 bg-gray-50 flex justify-end space-x-3">
                    <button type="button" onclick="closeStatusModal()" 
                            class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Salvar
                    </button>
                </div>
            </form>
        </div>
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
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pendencies Modal -->
<div id="pendencies-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-[9999] flex items-center justify-center p-4" style="display: none;" onclick="
    var modal = document.getElementById('pendencies-modal'); 
    modal.classList.add('hidden'); 
    modal.style.display = 'none';
    document.getElementById('add-pendency-form').reset();
    document.getElementById('pendency_type_id').value = '';
    document.getElementById('transfer_destination_id').value = '';
    ">
    <div class="bg-white rounded-lg max-w-4xl w-full max-h-screen overflow-y-auto" onclick="event.stopPropagation()">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold" id="pendencies-title">Gerenciar Pendências</h3>
                    <button onclick="
                        var modal = document.getElementById('pendencies-modal'); 
                        modal.classList.add('hidden'); 
                        modal.style.display = 'none';
                        document.getElementById('add-pendency-form').reset();
                        document.getElementById('pendency_type_id').value = '';
                        document.getElementById('transfer_destination_id').value = '';
                        " class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                
                <!-- Patient Info -->
                <div class="bg-gray-50 p-4 rounded-lg mb-4" id="pendencies-patient-info">
                    <!-- Will be populated by JavaScript -->
                </div>
                
                <!-- Add New Pendency -->
                <div class="border rounded-lg p-4 mb-4">
                    <h4 class="text-lg font-medium mb-3">Nova Pendência</h4>
                    <form id="add-pendency-form">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label for="pendency_description" class="block text-sm font-medium text-gray-700 mb-1">Tipo de Pendência *</label>
                                <div class="relative">
                                    <input type="text" id="pendency_description" name="description" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           placeholder="Digite para buscar tipos de pendência cadastradas..."
                                           autocomplete="off">
                                    <input type="hidden" id="pendency_type_id" name="pendency_type_id" value="">
                                    <div id="autocomplete-dropdown" class="absolute z-[999] w-full bg-white border border-gray-300 rounded-md shadow-lg hidden max-h-48 overflow-y-auto mt-1 left-0">
                                        <!-- Dropdown options will be populated here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label for="pendency_priority" class="block text-sm font-medium text-gray-700 mb-1">Prioridade</label>
                                <select id="pendency_priority" name="priority"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="baixa">Baixa</option>
                                    <option value="media" selected>Média</option>
                                    <option value="alta">Alta</option>
                                    <option value="urgente">Urgente</option>
                                </select>
                            </div>
                            <div class="relative">
                                <label for="transfer_destination_search" class="block text-sm font-medium text-gray-700 mb-1">Unidade de Destino <span class="text-gray-400">(opcional)</span></label>
                                <input type="text" 
                                       id="transfer_destination_search" 
                                       placeholder="Digite para buscar hospitais de destino..."
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <input type="hidden" id="transfer_destination_id" name="transfer_destination_id" value="">
                                <div id="transfer-dropdown" class="hidden absolute bg-white border border-gray-300 rounded-md shadow-lg max-h-64 overflow-y-auto z-[999] w-full mt-1 left-0">
                                    <!-- Dropdown options will be populated via JavaScript -->
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                                <i class="fas fa-plus mr-2"></i>Adicionar Pendência
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Existing Pendencies -->
                <div>
                    <h4 class="text-lg font-medium mb-3">Pendências Existentes</h4>
                    <div id="pendencies-list">
                        <div class="text-center py-4 text-gray-500">
                            Carregando pendências...
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end">
                    <button onclick="closePendenciesModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Fechar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@include('patients.modals.admit', ['patient' => null])
@include('patients.modals.transfer', ['patient' => null])
@include('patients.modals.discharge-simple', ['patient' => null])

<!-- Success Modal for Pendency Creation -->
<div id="pendency-success-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-[9999] flex items-center justify-center p-4" onclick="closePendencySuccessModal()">
    <div class="bg-white rounded-lg max-w-md w-full shadow-xl transform transition-all" onclick="event.stopPropagation()">
        <div class="p-6 text-center">
            <!-- Success Icon -->
            <div class="mx-auto flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            
            <!-- Title -->
            <h3 class="text-xl font-semibold text-gray-900 mb-2">
                Sucesso!
            </h3>
            
            <!-- Message -->
            <p class="text-gray-600 mb-6" id="pendency-success-message">
                Pendência criada com sucesso
            </p>
            
            <!-- Buttons -->
            <div class="flex space-x-3 justify-center">
                <button onclick="closePendencySuccessModal()" 
                        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
                    <i class="fas fa-check mr-2"></i>OK
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal for Pendency Deletion -->
<div id="pendency-delete-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-[9999] flex items-center justify-center p-4" onclick="closePendencyDeleteModal()">
    <div class="bg-white rounded-lg max-w-md w-full shadow-xl transform transition-all" onclick="event.stopPropagation()">
        <div class="p-6 text-center">
            <!-- Warning Icon -->
            <div class="mx-auto flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </div>
            
            <!-- Title -->
            <h3 class="text-xl font-semibold text-gray-900 mb-2">
                Confirmar Exclusão
            </h3>
            
            <!-- Message -->
            <p class="text-gray-600 mb-6">
                Tem certeza que deseja excluir esta pendência?<br>
                <strong>Esta ação não pode ser desfeita.</strong>
            </p>
            
            <!-- Buttons -->
            <div class="flex space-x-3 justify-center">
                <button onclick="closePendencyDeleteModal()" 
                        class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
                    <i class="fas fa-times mr-2"></i>Cancelar
                </button>
                <button onclick="confirmDeletePendency()" 
                        class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 transition-colors">
                    <i class="fas fa-trash mr-2"></i>Excluir
                </button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/patient-movements.js') }}"></script>
<script>
// Clean and simple JavaScript for beds management
let currentPatientForPendencies = null;

// === UTILITY FUNCTIONS ===
function getBedTypeLabel(type) {
    const types = {
        'clinico': 'Clínico',
        'cirurgico': 'Cirúrgico', 
        'uti_adulto': 'UTI Adulto',
        'uti_pediatrico': 'UTI Pediátrico'
    };
    return types[type] || type;
}

function getBedStatusLabel(status) {
    const statuses = {
        'available': 'Disponível',
        'occupied': 'Ocupado',
        'cleaning': 'Limpeza',
        'maintenance': 'Manutenção',
        'blocked': 'Bloqueado'
    };
    return statuses[status] || status;
}

// === PENDENCIES MODAL FUNCTIONS ===
function openPendenciesModal(patientId) {
    currentPatientForPendencies = patientId;
    const modal = document.getElementById('pendencies-modal');
    modal.classList.remove('hidden');
    modal.style.display = 'flex';
    
    // Initialize dropdowns after modal opens
    setTimeout(() => {
        initializeDropdowns();
        loadPatientPendencies(patientId);
    }, 100);
}

function closePendenciesModal() {
    const modal = document.getElementById('pendencies-modal');
    modal.classList.add('hidden');
    modal.style.display = 'none';
    
    // Reset form
    document.getElementById('add-pendency-form').reset();
    document.getElementById('pendency_type_id').value = '';
    document.getElementById('transfer_destination_id').value = '';
    
    // Hide dropdowns
    document.getElementById('autocomplete-dropdown').classList.add('hidden');
    document.getElementById('transfer-dropdown').classList.add('hidden');
    
    currentPatientForPendencies = null;
}

function initializeDropdowns() {
    // Pendency type dropdown
    const pendencyInput = document.getElementById('pendency_description');
    if (pendencyInput) {
        // Remove existing listeners by cloning
        const newPendencyInput = pendencyInput.cloneNode(true);
        pendencyInput.parentNode.replaceChild(newPendencyInput, pendencyInput);
        
        newPendencyInput.addEventListener('input', function() {
            const query = this.value;
            const dropdown = document.getElementById('autocomplete-dropdown');
            
            document.getElementById('pendency_type_id').value = '';
            
            if (query.length < 1) {
                dropdown.classList.add('hidden');
                return;
            }
            
            dropdown.innerHTML = '<div class="p-2 text-blue-500 text-sm">Procurando...</div>';
            dropdown.classList.remove('hidden');
            
            fetch(`/test/pendency-types?t=${Date.now()}`, {
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Cache-Control': 'no-cache'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(result => {
                console.log('Pendency types loaded:', result.count, 'total types at', result.timestamp);
                const allTypes = result.data || [];
                
                // Filter types based on query
                const types = allTypes.filter(type => 
                    type.name.toLowerCase().includes(query.toLowerCase())
                );
                
                console.log('Filtered results for "' + query + '":', types.length, 'matches');
                
                let html = '';
                
                types.forEach(type => {
                    html += `
                        <div class="p-2 hover:bg-blue-100 cursor-pointer border-b" 
                             onclick="selectPendencyType('${type.id}', '${type.name}', '${type.priority_default}')">
                            <div class="font-medium">${type.name}</div>
                            <div class="text-xs text-gray-500">${type.category} | ID: ${type.id}</div>
                        </div>
                    `;
                });
                
                if (types.length === 0) {
                    html = '<div class="p-2 text-gray-500 text-sm">Nenhum tipo encontrado para "' + query + '"</div>';
                }
                
                dropdown.innerHTML = html;
            })
            .catch(error => {
                console.error('Pendency types error:', error);
                dropdown.innerHTML = '<div class="p-2 text-red-500 text-sm">Erro na busca: ' + error.message + '</div>';
            });
        });
    }
    
    // Transfer destination dropdown
    const transferInput = document.getElementById('transfer_destination_search');
    if (transferInput) {
        // Remove existing listeners by cloning
        const newTransferInput = transferInput.cloneNode(true);
        transferInput.parentNode.replaceChild(newTransferInput, transferInput);
        
        newTransferInput.addEventListener('input', function() {
            const query = this.value;
            const dropdown = document.getElementById('transfer-dropdown');
            
            document.getElementById('transfer_destination_id').value = '';
            
            if (query.length < 1) {
                dropdown.classList.add('hidden');
                return;
            }
            
            dropdown.innerHTML = '<div class="p-2 text-green-500 text-sm">Procurando hospitais...</div>';
            dropdown.classList.remove('hidden');
            
            fetch(`/api/transfer-destinations/search?q=${encodeURIComponent(query)}`, {
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(result => {
                const destinations = result || [];
                let html = '';
                
                destinations.forEach(destination => {
                    html += `
                        <div class="p-2 hover:bg-green-100 cursor-pointer border-b" 
                             onclick="selectTransferDestination('${destination.id}', '${destination.name}')">
                            <div class="font-medium">${destination.name}</div>
                            <div class="text-xs text-gray-500">${destination.type}</div>
                        </div>
                    `;
                });
                
                if (destinations.length === 0) {
                    html = '<div class="p-2 text-gray-500 text-sm">Nenhum hospital encontrado</div>';
                }
                
                dropdown.innerHTML = html;
            })
            .catch(error => {
                dropdown.innerHTML = '<div class="p-2 text-red-500 text-sm">Erro na busca</div>';
            });
        });
    }
}

function selectPendencyType(id, name, priority) {
    document.getElementById('pendency_description').value = name;
    document.getElementById('pendency_type_id').value = id;
    document.getElementById('pendency_priority').value = priority;
    document.getElementById('autocomplete-dropdown').classList.add('hidden');
}

function selectTransferDestination(id, name) {
    document.getElementById('transfer_destination_search').value = name;
    document.getElementById('transfer_destination_id').value = id;
    document.getElementById('transfer-dropdown').classList.add('hidden');
}

function loadPatientPendencies(patientId) {
    // Load patient info
    fetch(`/patients/${patientId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(patient => {
        document.getElementById('pendencies-title').textContent = `Pendências - ${patient.name}`;
        document.getElementById('pendencies-patient-info').innerHTML = `
            <div>
                <h4 class="font-medium text-gray-900">${patient.name}</h4>
                <p class="text-sm text-gray-600">CPF: ${patient.cpf} | ${patient.age} anos</p>
            </div>
        `;
        
        // Load pendencies
        return fetch(`/patients/${patientId}/pendencies`);
    })
    .then(response => response.json())
    .then(result => {
        const pendencies = result.data || [];
        let html = '';
        
        pendencies.forEach(pendency => {
            const statusColor = {
                'pendente': 'bg-yellow-100 text-yellow-800',
                'em_andamento': 'bg-blue-100 text-blue-800',
                'concluida': 'bg-green-100 text-green-800'
            }[pendency.status] || 'bg-gray-100 text-gray-800';
            
            html += `
                <div class="border rounded p-3 mb-2">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <div class="font-medium">${pendency.description}</div>
                            <div class="text-sm text-gray-600">${pendency.pendency_type ? pendency.pendency_type.name : ''}</div>
                        </div>
                        <span class="px-2 py-1 rounded text-xs ${statusColor}">
                            ${pendency.status.replace('_', ' ').toUpperCase()}
                        </span>
                    </div>
                    <div class="flex space-x-2 text-xs">
                        ${pendency.status !== 'concluida' ? `
                            <button onclick="updatePendencyStatus(${pendency.id}, 'concluida')" 
                                    class="text-green-600 hover:underline">Concluir</button>
                            <button onclick="deletePendency(${pendency.id})" 
                                    class="text-red-600 hover:underline">Excluir</button>
                        ` : ''}
                    </div>
                </div>
            `;
        });
        
        if (html === '') {
            html = '<div class="text-center py-4 text-gray-500">Nenhuma pendência cadastrada</div>';
        }
        
        document.getElementById('pendencies-list').innerHTML = html;
    })
    .catch(error => {
        document.getElementById('pendencies-list').innerHTML = 
            '<div class="text-red-500 p-4">Erro ao carregar pendências</div>';
    });
}

function updatePendencyStatus(pendencyId, status) {
    fetch(`/pendencies/${pendencyId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(result => {
        if (result.status === 'success') {
            loadPatientPendencies(currentPatientForPendencies);
        } else {
            alert('Erro ao atualizar pendência');
        }
    });
}

function deletePendency(pendencyId) {
    // Show beautiful confirmation modal instead of browser confirm
    showPendencyDeleteModal(pendencyId);
}

// === FORM SUBMISSION ===
document.addEventListener('DOMContentLoaded', function() {
    // Status form handler
    const statusForm = document.getElementById('status-form');
    if (statusForm) {
        statusForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!currentBedForStatus) {
                showError('Erro', 'Leito não identificado para alteração de status');
                return;
            }
            
            const formData = new FormData(this);
            const statusData = {
                status: formData.get('status'),
                observations: formData.get('observations') || null
            };
            
            console.log('=== STATUS: Submitting status change for bed', currentBedForStatus, statusData);
            
            // Show loading state
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.textContent;
            submitButton.disabled = true;
            submitButton.textContent = 'Salvando...';
            
            fetch(`{{ url('/beds') }}/${currentBedForStatus}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(statusData)
            })
            .then(response => {
                console.log('=== STATUS: Response status:', response.status);
                return response.json();
            })
            .then(result => {
                console.log('=== STATUS: Response data:', result);
                if (result.success || result.status === 'success') {
                    closeStatusModal();
                    // Show success toast
                    showSuccess('Sucesso!', 'Status do leito alterado com sucesso!');
                    location.reload(); // Reload page to show updated status
                } else {
                    showError('Erro', result.message || 'Erro desconhecido ao alterar status');
                }
            })
            .catch(error => {
                console.error('=== STATUS: Error:', error);
                showError('Erro de Conexão', 'Não foi possível conectar com o servidor. Tente novamente.');
            })
            .finally(() => {
                // Restore button state
                submitButton.disabled = false;
                submitButton.textContent = originalText;
            });
        });
    }
    
    const form = document.getElementById('add-pendency-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const pendencyTypeId = document.getElementById('pendency_type_id').value;
            const description = document.getElementById('pendency_description').value;
            const priority = document.getElementById('pendency_priority').value;
            const transferDestinationId = document.getElementById('transfer_destination_id').value;
            
            console.log('=== PENDENCY: Form field values:', {
                pendency_type_id_raw: pendencyTypeId,
                description_raw: description,
                priority_raw: priority,
                transfer_destination_id_raw: transferDestinationId
            });
            
            if (!pendencyTypeId || !description) {
                showWarning('Atenção', 'Selecione um tipo de pendência válido e preencha a descrição');
                return;
            }
            
            console.log('=== PENDENCY: Submitting data', {
                pendency_type_id: pendencyTypeId,
                description: description,
                priority: priority,
                transfer_destination_id: transferDestinationId || null,
                patient_id: currentPatientForPendencies
            });
            
            fetch(`/patients/${currentPatientForPendencies}/pendencies`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    pendency_type_id: pendencyTypeId,
                    description: description,
                    priority: priority,
                    transfer_destination_id: transferDestinationId || null
                })
            })
            .then(response => {
                console.log('=== PENDENCY: Response status:', response.status);
                return response.json();
            })
            .then(result => {
                console.log('=== PENDENCY: Response data:', result);
                if (result.status === 'success') {
                    // Show beautiful success modal
                    showPendencySuccessModal('Pendência criada com sucesso!');
                    
                    // Reset form
                    form.reset();
                    document.getElementById('pendency_type_id').value = '';
                    document.getElementById('transfer_destination_id').value = '';
                    document.getElementById('autocomplete-dropdown').classList.add('hidden');
                    document.getElementById('transfer-dropdown').classList.add('hidden');
                    
                    // Reload pendencies list
                    loadPatientPendencies(currentPatientForPendencies);
                } else {
                    console.error('=== PENDENCY: Error details:', result);
                    if (result.errors) {
                        console.error('=== PENDENCY: Validation errors:', result.errors);
                        let errorMsg = 'Erros de validação:\n';
                        Object.keys(result.errors).forEach(field => {
                            errorMsg += `- ${field}: ${result.errors[field].join(', ')}\n`;
                        });
                        showError('Erros de Validação', errorMsg);
                    } else {
                        showError('Erro', 'Não foi possível criar a pendência: ' + (result.message || 'Erro desconhecido'));
                    }
                }
            })
            .catch(error => {
                showError('Erro', 'Não foi possível criar a pendência. Tente novamente.');
            });
        });
    }
});

// === CLOSE DROPDOWNS ON OUTSIDE CLICK ===
document.addEventListener('click', function(e) {
    const pendencyDropdown = document.getElementById('autocomplete-dropdown');
    const transferDropdown = document.getElementById('transfer-dropdown');
    
    if (pendencyDropdown && !pendencyDropdown.contains(e.target) && e.target.id !== 'pendency_description') {
        pendencyDropdown.classList.add('hidden');
    }
    
    if (transferDropdown && !transferDropdown.contains(e.target) && e.target.id !== 'transfer_destination_search') {
        transferDropdown.classList.add('hidden');
    }
});

// === ESCAPE KEY TO CLOSE MODALS ===
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closePendenciesModal();
        closeStatusModal();
        closeAdmitModal();
        closeBedModal();
        closeTransferModal();
        closeDischargeModal();
        closePendencySuccessModal();
        closePendencyDeleteModal();
    }
});

// === BED ACTION FUNCTIONS ===
function showBedDetails(bedId) {
    const modal = document.getElementById('bed-modal');
    if (modal) {
        document.getElementById('modal-title').textContent = 'Detalhes do Leito';
        document.getElementById('modal-content').innerHTML = '<div class="p-4 text-center">Carregando detalhes...</div>';
        modal.classList.remove('hidden');
        
        // Load bed details via AJAX
        fetch(`/beds/${bedId}/api`)
            .then(response => response.json())
            .then(bed => {
                document.getElementById('modal-title').textContent = `Leito ${bed.number} - ${bed.sector_name}`;
                
                // Get status color based on status
                let statusColor = '#6c757d'; // Default gray
                switch(bed.status) {
                    case 'available': statusColor = '#28a745'; break; // Green
                    case 'occupied': statusColor = '#dc3545'; break;   // Red
                    case 'cleaning': statusColor = '#ffc107'; break;   // Yellow
                    case 'maintenance': statusColor = '#fd7e14'; break; // Orange
                    case 'blocked': statusColor = '#6f42c1'; break;    // Purple
                }
                
                const statusLabels = {
                    'available': 'Disponível',
                    'occupied': 'Ocupado', 
                    'cleaning': 'Limpeza',
                    'maintenance': 'Manutenção',
                    'blocked': 'Bloqueado',
                    'disponivel': 'Disponível',
                    'ocupado': 'Ocupado',
                    'limpeza': 'Limpeza',
                    'manutencao': 'Manutenção',
                    'bloqueado': 'Bloqueado'
                };
                
                document.getElementById('modal-content').innerHTML = `
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="font-medium text-gray-600">Tipo:</label><p>${bed.type}</p></div>
                            <div>
                                <label class="font-medium text-gray-600">Status:</label>
                                <p class="flex items-center">
                                    <div class="w-3 h-3 rounded-full mr-2" style="background-color: ${statusColor}"></div>
                                    <span style="color: ${statusColor}">${statusLabels[bed.status] || bed.status}</span>
                                </p>
                            </div>
                            <div><label class="font-medium text-gray-600">Setor:</label><p>${bed.sector_name}</p></div>
                            <div><label class="font-medium text-gray-600">Unidade:</label><p>${bed.unit_name}</p></div>
                        </div>
                    </div>
                `;
            })
            .catch(() => {
                document.getElementById('modal-content').innerHTML = '<div class="p-4 text-red-600">Erro ao carregar detalhes</div>';
            });
    }
}

function closeBedModal() {
    const modal = document.getElementById('bed-modal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

function showAdmitModal(bedId) {
    console.log('=== ADMIT: Trying to open admit modal for bed', bedId);
    const modal = document.getElementById('admit-modal');
    if (modal) {
        console.log('=== ADMIT: Modal found, opening');
        
        // Clear previous patient selection
        currentPatientForAdmit = null;
        
        // Store bed ID for later use
        const bedIdInput = document.getElementById('admit_bed_id');
        if (bedIdInput) {
            bedIdInput.value = bedId;
        }
        
        // Clear patient info
        const patientInfo = document.getElementById('admit-patient-info');
        if (patientInfo) {
            patientInfo.innerHTML = '<div class="text-gray-500 text-center py-4">Nenhum paciente selecionado</div>';
        }
        
        // Clear patient search
        const patientSearch = document.getElementById('admit_patient_search');
        if (patientSearch) {
            patientSearch.value = '';
        }
        
        // Load available beds
        if (typeof loadAvailableBeds === 'function') {
            loadAvailableBeds('admit_bed_id');
        }
        
        modal.classList.remove('hidden');
    } else {
        console.error('=== ADMIT: Modal admit-modal not found');
    }
}

function closeAdmitModal() {
    const modal = document.getElementById('admit-modal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

function showTransferModal(patientId) {
    const modal = document.getElementById('transfer-modal');
    if (modal) {
        modal.classList.remove('hidden');
        
        // Load patient info and set global variable
        console.log(`=== TRANSFER: Loading patient ${patientId}`);
        fetch(`/patients/${patientId}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => {
                console.log('=== TRANSFER: Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(patient => {
                console.log('=== TRANSFER: Patient data loaded:', patient);
                // Set global variable for the transfer modal
                currentPatientForTransfer = patient;
                
                // Call the existing openTransferModal function from the included file
                if (typeof openTransferModal === 'function') {
                    console.log('=== TRANSFER: Calling openTransferModal');
                    openTransferModal();
                } else {
                    console.log('=== TRANSFER: openTransferModal not found, using fallback');
                    // Fallback - populate info directly
                    const info = document.getElementById('transfer-patient-info');
                    if (info) {
                        info.innerHTML = `
                            <div class="text-sm">
                                <div class="font-medium">${patient.name}</div>
                                <div class="text-gray-500">CPF: ${patient.cpf} | ${patient.age} anos</div>
                                <div class="text-gray-500">Internado há ${patient.days_of_stay}</div>
                            </div>
                        `;
                    }
                }
            })
            .catch(error => {
                console.error('=== TRANSFER: Error loading patient:', error);
                showError('Erro', 'Não foi possível carregar os dados do paciente: ' + error.message);
                modal.classList.add('hidden');
            });
    }
}

function closeTransferModal() {
    const modal = document.getElementById('transfer-modal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

function showDischargeModal(patientId) {
    const modal = document.getElementById('discharge-modal');
    if (modal) {
        modal.classList.remove('hidden');
        
        // Load patient info and set global variable
        console.log(`=== DISCHARGE: Loading patient ${patientId}`);
        fetch(`/patients/${patientId}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => {
                console.log('=== DISCHARGE: Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(patient => {
                console.log('=== DISCHARGE: Patient data loaded:', patient);
                // Set global variable for the discharge modal
                currentPatientForDischarge = patient;
                
                // Call the existing openDischargeModal function from the included file
                if (typeof openDischargeModal === 'function') {
                    console.log('=== DISCHARGE: Calling openDischargeModal');
                    openDischargeModal();
                } else {
                    console.log('=== DISCHARGE: openDischargeModal not found, using fallback');
                    // Fallback - populate info directly
                    const info = document.getElementById('discharge-patient-info');
                    if (info) {
                        info.innerHTML = `
                            <div class="text-sm">
                                <div class="font-medium">${patient.name}</div>
                                <div class="text-gray-500">CPF: ${patient.cpf} | ${patient.age} anos</div>
                            </div>
                        `;
                    }
                }
            })
            .catch(error => {
                console.error('=== DISCHARGE: Error loading patient:', error);
                showError('Erro', 'Não foi possível carregar os dados do paciente: ' + error.message);
                modal.classList.add('hidden');
            });
    }
}

function closeDischargeModal() {
    const modal = document.getElementById('discharge-modal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

let currentBedForStatus = null;

function showStatusModal(bedId, currentStatus) {
    console.log('=== STATUS: Trying to open status modal for bed', bedId, 'status', currentStatus);
    currentBedForStatus = bedId;
    
    const modal = document.getElementById('status-modal');
    if (modal) {
        console.log('=== STATUS: Modal found, opening');
        
        // Set current status in select
        const statusSelect = document.getElementById('status');
        if (statusSelect) {
            // Map current status to form values
            const statusMap = {
                'available': 'disponivel',
                'occupied': 'ocupado', 
                'cleaning': 'limpeza',
                'maintenance': 'manutencao',
                'blocked': 'bloqueado',
                'disponivel': 'disponivel',
                'ocupado': 'ocupado',
                'limpeza': 'limpeza', 
                'manutencao': 'manutencao',
                'bloqueado': 'bloqueado'
            };
            statusSelect.value = statusMap[currentStatus] || currentStatus;
        }
        
        modal.classList.remove('hidden');
    } else {
        console.error('=== STATUS: Modal status-modal not found');
    }
}

function closeStatusModal() {
    const modal = document.getElementById('status-modal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

// === PENDENCY SUCCESS MODAL ===
function showPendencySuccessModal(message = 'Pendência criada com sucesso') {
    const modal = document.getElementById('pendency-success-modal');
    const messageElement = document.getElementById('pendency-success-message');
    
    if (modal && messageElement) {
        messageElement.textContent = message;
        modal.classList.remove('hidden');
        
        // Auto close after 3 seconds
        setTimeout(() => {
            closePendencySuccessModal();
        }, 3000);
    }
}

function closePendencySuccessModal() {
    const modal = document.getElementById('pendency-success-modal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

// === PENDENCY DELETE MODAL ===
let pendencyToDelete = null;

function showPendencyDeleteModal(pendencyId) {
    pendencyToDelete = pendencyId;
    const modal = document.getElementById('pendency-delete-modal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

function closePendencyDeleteModal() {
    const modal = document.getElementById('pendency-delete-modal');
    if (modal) {
        modal.classList.add('hidden');
    }
    pendencyToDelete = null;
}

function confirmDeletePendency() {
    if (pendencyToDelete) {
        // Close confirmation modal
        closePendencyDeleteModal();
        
        // Delete pendency
        fetch(`/pendencies/${pendencyToDelete}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(result => {
            if (result.status === 'success') {
                // Show success modal
                showPendencySuccessModal('Pendência excluída com sucesso!');
                
                // Reload pendencies list
                loadPatientPendencies(currentPatientForPendencies);
            } else {
                showError('Erro', 'Não foi possível excluir a pendência. Tente novamente.');
            }
        })
        .catch(error => {
            showError('Erro', 'Não foi possível excluir a pendência. Tente novamente.');
        });
    }
}
</script>
@endsection
