@extends('layouts.app')

@section('title', 'Detalhes do Paciente')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $patient->name }}</h2>
                <div class="mt-2 flex items-center space-x-4 text-sm text-gray-600">
                    <span>CPF: {{ $patient->cpf }}</span>
                    @if($patient->cil)
                        <span>CIL: {{ $patient->cil }}</span>
                    @endif
                    <span>{{ $patient->age }} anos</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                          style="background-color: {{ $patient->status_color }}20; color: {{ $patient->status_color }}">
                        {{ ucfirst($patient->status) }}
                    </span>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('patients.edit', $patient) }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                    Editar
                </a>
                <a href="{{ route('patients.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                    Voltar
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Patient Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Dados Pessoais</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Nome Completo</label>
                        <p class="text-gray-900">{{ $patient->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Sexo</label>
                        <p class="text-gray-900">{{ ucfirst($patient->gender) }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Data de Nascimento</label>
                        <p class="text-gray-900">{{ $patient->birth_date->format('d/m/Y') }} ({{ $patient->age }} anos)</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Telefone</label>
                        <p class="text-gray-900">{{ $patient->phone ?: '-' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-600">Endereço</label>
                        <p class="text-gray-900">{{ $patient->address ?: '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Emergency Contact -->
            @if($patient->emergency_contact || $patient->emergency_phone)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Contato de Emergência</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Nome</label>
                        <p class="text-gray-900">{{ $patient->emergency_contact ?: '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Telefone</label>
                        <p class="text-gray-900">{{ $patient->emergency_phone ?: '-' }}</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Clinical Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Dados Clínicos</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Diagnóstico Principal (CID-10)</label>
                        <p class="text-gray-900">{{ $patient->main_diagnosis_cid10 ?: '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Médico Responsável</label>
                        <p class="text-gray-900">{{ $patient->responsible_doctor ?: '-' }}</p>
                    </div>
                    @if($patient->comorbidities)
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Comorbidades</label>
                        <p class="text-gray-900">{{ $patient->comorbidities }}</p>
                    </div>
                    @endif
                    @if($patient->observations)
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Observações</label>
                        <p class="text-gray-900">{{ $patient->observations }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Movement History -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Histórico de Movimentações</h3>
                    <div class="text-sm text-gray-500" id="movements-info">
                        <!-- Will be populated by JavaScript -->
                    </div>
                </div>
                
                <div id="movements-container">
                    @if($movements->count() > 0)
                        <div class="space-y-3" id="movements-list">
                            @foreach($movements as $movement)
                            <div class="border-l-4 pl-4 py-2" style="border-color: {{ $movement->movement_type_color }}">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium text-gray-900">
                                            {{ ucfirst(str_replace('_', ' ', $movement->movement_type)) }}
                                        </p>
                                        <p class="text-sm text-gray-600">
                                            @if($movement->fromBed)
                                                De: {{ $movement->fromBed->sector->name }} - Leito {{ $movement->fromBed->number }}
                                            @endif
                                            @if($movement->toBed)
                                                {{ $movement->fromBed ? ' → ' : '' }}Para: {{ $movement->toBed->sector->name }} - Leito {{ $movement->toBed->number }}
                                            @endif
                                        </p>
                                        @if($movement->reason)
                                            <p class="text-sm text-gray-500">{{ $movement->reason }}</p>
                                        @endif
                                    </div>
                                    <span class="text-sm text-gray-500">
                                        {{ $movement->movement_date->format('d/m/Y H:i') }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Pagination Controls -->
                        <div class="mt-6 flex justify-between items-center">
                            <div class="text-sm text-gray-700">
                                Mostrando <span id="showing-from">{{ $movements->firstItem() }}</span> até <span id="showing-to">{{ $movements->lastItem() }}</span> 
                                de <span id="total-movements">{{ $movements->total() }}</span> movimentações
                            </div>
                            <div class="flex space-x-2" id="pagination-controls">
                                @if($movements->onFirstPage())
                                    <button disabled class="px-3 py-1 text-sm bg-gray-100 text-gray-400 rounded cursor-not-allowed">
                                        Anterior
                                    </button>
                                @else
                                    <button onclick="loadMovements({{ $movements->currentPage() - 1 }})" 
                                            class="px-3 py-1 text-sm bg-blue-500 text-white rounded hover:bg-blue-600">
                                        Anterior
                                    </button>
                                @endif
                                
                                <span class="px-3 py-1 text-sm bg-gray-100 rounded">
                                    Página <span id="current-page">{{ $movements->currentPage() }}</span> de <span id="last-page">{{ $movements->lastPage() }}</span>
                                </span>
                                
                                @if($movements->hasMorePages())
                                    <button onclick="loadMovements({{ $movements->currentPage() + 1 }})" 
                                            class="px-3 py-1 text-sm bg-blue-500 text-white rounded hover:bg-blue-600">
                                        Próxima
                                    </button>
                                @else
                                    <button disabled class="px-3 py-1 text-sm bg-gray-100 text-gray-400 rounded cursor-not-allowed">
                                        Próxima
                                    </button>
                                @endif
                            </div>
                        </div>
                    @else
                        <p class="text-gray-500" id="no-movements">Nenhuma movimentação registrada.</p>
                    @endif
                </div>
                
                <!-- Loading indicator -->
                <div id="movements-loading" class="hidden text-center py-4">
                    <div class="inline-flex items-center">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Carregando movimentações...
                    </div>
                </div>
            </div>
        </div>

        <!-- Current Status & Actions -->
        <div class="space-y-6">
            <!-- Current Bed -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Situação Atual</h3>
                @if($patient->currentBed)
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Leito</label>
                            <p class="text-gray-900 font-medium">{{ $patient->currentBed->sector->name }}</p>
                            <p class="text-sm text-gray-500">Leito {{ $patient->currentBed->number }} - {{ ucfirst(str_replace('_', ' ', $patient->currentBed->type)) }}</p>
                        </div>
                        @if($patient->admission_date)
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Data de Admissão</label>
                            <p class="text-gray-900">{{ $patient->admission_date->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Tempo de Internação</label>
                            <p class="text-gray-900 {{ str_contains($patient->days_of_stay, 'dia') && (int)explode(' ', $patient->days_of_stay)[0] > 10 ? 'text-red-600 font-medium' : '' }}">
                                {{ $patient->days_of_stay }}
                                @if(str_contains($patient->days_of_stay, 'dia') && (int)explode(' ', $patient->days_of_stay)[0] > 10)
                                    <span class="text-xs text-red-500">(Prolongada)</span>
                                @endif
                            </p>
                        </div>
                        @endif
                    </div>
                @else
                    <p class="text-red-600">Paciente sem leito designado</p>
                @endif
            </div>

            <!-- Actions -->
            @if($patient->status === 'internado')
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Ações</h3>
                <div class="space-y-3">
                    @if(!$patient->currentBed)
                        <button onclick="openAdmitModal()" 
                                class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">
                            Internar em Leito
                        </button>
                    @else
                        <button onclick="openTransferModal()" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                            Transferir Leito
                        </button>
                    @endif
                    
                    <button onclick="openDischargeModal()" 
                            class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md">
                        Dar Alta/Óbito
                    </button>
                </div>
            </div>
            @endif

            <!-- Discharge Information -->
            @if($patient->status !== 'internado' && $patient->discharge_date)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Dados da Alta</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Data</label>
                        <p class="text-gray-900">{{ $patient->discharge_date->format('d/m/Y H:i') }}</p>
                    </div>
                    @if($patient->discharge_reason)
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Motivo</label>
                        <p class="text-gray-900">{{ $patient->discharge_reason }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Include Movement Modals -->
@include('patients.modals.admit')
@include('patients.modals.transfer')
@include('patients.modals.discharge-simple')

<!-- Include shared JavaScript -->
<script src="{{ asset('js/patient-movements.js') }}"></script>

<script>
// Initialize patient data for movements
const patientData = {
    id: {{ $patient->id }},
    name: "{{ $patient->name }}",
    cpf: "{{ $patient->cpf }}",
    age: {{ $patient->age }},
    days_of_stay: "{{ $patient->days_of_stay }}",
    admission_date: "{{ $patient->admission_date ? $patient->admission_date->format('d/m/Y H:i') : '' }}",
    main_diagnosis: "{{ $patient->main_diagnosis_cid10 }}",
    responsible_doctor: "{{ $patient->responsible_doctor }}",
    current_bed_id: {{ $patient->current_bed_id ?? 'null' }},
    @if($patient->currentBed)
    current_bed: {
        id: {{ $patient->currentBed->id }},
        number: "{{ $patient->currentBed->number }}",
        type: "{{ $patient->currentBed->type }}",
        sector_name: "{{ $patient->currentBed->sector->name }}"
    }
    @else
    current_bed: null
    @endif
};

// Initialize movement tracking
initializePatientMovements(patientData);

function openAdmitModal() {
    if (patientData.current_bed_id) {
        alert('Paciente já está internado em um leito');
        return;
    }
    
    currentPatientForAdmit = patientData;
    document.getElementById('admit-modal').classList.remove('hidden');
}

function openTransferModal() {
    if (!patientData.current_bed_id) {
        alert('Paciente não está internado em nenhum leito');
        return;
    }
    
    console.log('=== TRANSFER: Opening transfer modal from patient page');
    console.log('=== TRANSFER: Patient data:', patientData);
    
    currentPatientForTransfer = patientData;
    
    // Set form action with correct patient ID
    const transferForm = document.getElementById('transfer-form');
    if (transferForm) {
        transferForm.action = `/patients/${patientData.id}/transfer`;
        console.log('=== TRANSFER: Form action set to:', transferForm.action);
    }
    
    // Populate patient info in modal
    const patientInfo = document.getElementById('transfer-patient-info');
    if (patientInfo) {
        patientInfo.innerHTML = `
            <div class="text-sm">
                <div class="font-medium">${patientData.name}</div>
                <div class="text-gray-500">CPF: ${patientData.cpf} | ${patientData.age} anos</div>
                <div class="text-gray-500">Internado há ${patientData.days_of_stay}</div>
            </div>
        `;
    }
    
    // Show current bed info
    if (patientData.current_bed && document.getElementById('transfer-current-bed')) {
        document.getElementById('transfer-current-bed').innerHTML = `
            <div class="text-sm text-blue-900">
                <div class="font-medium">${patientData.current_bed.sector_name}</div>
                <div>Leito ${patientData.current_bed.number} - ${patientData.current_bed.type}</div>
            </div>
        `;
    }
    
    // Load quick destinations for external transfers
    if (typeof loadQuickDestinations === 'function') {
        loadQuickDestinations();
    }
    
    // Show modal
    document.getElementById('transfer-modal').classList.remove('hidden');
    console.log('=== TRANSFER: Modal should now be visible');
}

// Add missing functions for transfer modal
function updateTransferForm() {
    const transferType = document.getElementById('transfer_type');
    const bedSelection = document.getElementById('bed-selection');
    const externalDestination = document.getElementById('external-destination');
    const bedSelect = document.getElementById('transfer_bed_id');
    const destinationInput = document.getElementById('destination_search');
    
    if (!transferType) return;
    
    const type = transferType.value;
    
    // Hide all conditional fields
    if (bedSelection) bedSelection.classList.add('hidden');
    if (externalDestination) externalDestination.classList.add('hidden');
    
    // Remove required attributes
    if (bedSelect) bedSelect.required = false;
    if (destinationInput) destinationInput.required = false;
    
    // Show appropriate fields based on transfer type
    if (type === 'interna') {
        if (bedSelection) bedSelection.classList.remove('hidden');
        if (bedSelect) bedSelect.required = true;
        
        // Load available beds if not already loaded
        if (currentPatientForTransfer && bedSelect && bedSelect.children.length <= 1) {
            loadAvailableBeds('transfer_bed_id', currentPatientForTransfer.current_bed_id, null, null);
        }
    } else if (type === 'externa') {
        if (externalDestination) externalDestination.classList.remove('hidden');
        if (destinationInput) destinationInput.required = true;
    }
}

function loadQuickDestinations() {
    const quickContainer = document.getElementById('quick-destinations');
    if (!quickContainer) return;
    
    // Show loading
    quickContainer.innerHTML = '<span class="text-xs text-blue-600">Carregando...</span>';
    
    // Load popular destinations (search with empty query to get all)
    fetch('/api/transfer-destinations/search?q=a') // Simple query to get results
        .then(response => response.json())
        .then(destinations => {
            if (destinations.length === 0) {
                quickContainer.innerHTML = '<span class="text-xs text-gray-500">Nenhuma opção disponível</span>';
                return;
            }
            
            // Show first 6 results as quick options
            quickContainer.innerHTML = destinations.slice(0, 6).map(dest => `
                <button type="button" 
                        onclick="selectDestination('${dest.id}', '${dest.name.replace(/'/g, "\\'")}', '${dest.type}', '${dest.address ? dest.address.replace(/'/g, "\\'") : ''}', '${dest.full_display.replace(/'/g, "\\'")}');"
                        class="px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-800 text-xs rounded-full transition-colors">
                    ${dest.name}
                </button>
            `).join('');
        })
        .catch(error => {
            console.error('Error loading quick destinations:', error);
            quickContainer.innerHTML = '<span class="text-xs text-red-500">Erro ao carregar</span>';
        });
}

function openDischargeModal() {
    console.log('=== DISCHARGE: Opening discharge modal from patient page');
    console.log('=== DISCHARGE: Patient data:', patientData);
    
    currentPatientForDischarge = patientData;
    
    // Set form action
    const dischargeForm = document.getElementById('discharge-form');
    if (dischargeForm) {
        dischargeForm.action = `/patients/${patientData.id}/discharge`;
        console.log('=== DISCHARGE: Form action set to:', dischargeForm.action);
    }
    
    // Populate patient info
    const patientInfo = document.getElementById('discharge-patient-info');
    if (patientInfo) {
        patientInfo.innerHTML = `
            <div class="text-sm">
                <div class="font-medium">${patientData.name}</div>
                <div class="text-gray-500">CPF: ${patientData.cpf} | ${patientData.age} anos</div>
            </div>
        `;
    }
    
    // Reset form to default state
    if (document.getElementById('discharge_type')) {
        document.getElementById('discharge_type').value = 'alta';
        updateDischargeForm();
    }
    
    // Show modal
    document.getElementById('discharge-modal').classList.remove('hidden');
    console.log('=== DISCHARGE: Modal should now be visible');
}

// Real-time updates for patient status
function refreshPatientStatus() {
    fetch(`/patients/{{ $patient->id }}`)
        .then(response => response.json())
        .then(data => {
            // Update patient data if needed
            if (data.status !== patientData.status) {
                location.reload(); // Reload if status changed
            }
        })
        .catch(error => console.log('Error refreshing patient status:', error));
}

// Check for status updates every 2 minutes
setInterval(refreshPatientStatus, 120000);

// Movements pagination functions
function loadMovements(page) {
    console.log('Loading movements page:', page);
    
    // Show loading indicator
    document.getElementById('movements-container').classList.add('hidden');
    document.getElementById('movements-loading').classList.remove('hidden');
    
    fetch(`/patients/{{ $patient->id }}/movements?page=${page}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('Movements data received:', data);
        updateMovementsDisplay(data);
    })
    .catch(error => {
        console.error('Error loading movements:', error);
        // Hide loading and show container again
        document.getElementById('movements-loading').classList.add('hidden');
        document.getElementById('movements-container').classList.remove('hidden');
        alert('Erro ao carregar movimentações');
    });
}

function updateMovementsDisplay(data) {
    // Hide loading indicator
    document.getElementById('movements-loading').classList.add('hidden');
    
    const container = document.getElementById('movements-container');
    
    if (data.movements.length === 0) {
        container.innerHTML = '<p class="text-gray-500" id="no-movements">Nenhuma movimentação registrada.</p>';
    } else {
        const movementsList = data.movements.map(movement => {
            const fromBed = movement.from_bed ? `De: ${movement.from_bed.sector.name} - Leito ${movement.from_bed.number}` : '';
            const toBed = movement.to_bed ? `Para: ${movement.to_bed.sector.name} - Leito ${movement.to_bed.number}` : '';
            const bedInfo = fromBed && toBed ? `${fromBed} → ${toBed}` : fromBed || toBed;
            
            return `
                <div class="border-l-4 pl-4 py-2" style="border-color: ${getMovementTypeColor(movement.movement_type)}">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-medium text-gray-900">
                                ${formatMovementType(movement.movement_type)}
                            </p>
                            ${bedInfo ? `<p class="text-sm text-gray-600">${bedInfo}</p>` : ''}
                            ${movement.reason ? `<p class="text-sm text-gray-500">${movement.reason}</p>` : ''}
                        </div>
                        <span class="text-sm text-gray-500">
                            ${formatDate(movement.movement_date)}
                        </span>
                    </div>
                </div>
            `;
        }).join('');
        
        const paginationInfo = `
            <div class="text-sm text-gray-700">
                Mostrando ${data.current_page * 8 - 7} até ${Math.min(data.current_page * 8, data.total)} 
                de ${data.total} movimentações
            </div>
        `;
        
        const paginationControls = `
            <div class="flex space-x-2">
                ${data.current_page > 1 ? 
                    `<button onclick="loadMovements(${data.current_page - 1})" 
                             class="px-3 py-1 text-sm bg-blue-500 text-white rounded hover:bg-blue-600">
                        Anterior
                    </button>` : 
                    `<button disabled class="px-3 py-1 text-sm bg-gray-100 text-gray-400 rounded cursor-not-allowed">
                        Anterior
                    </button>`
                }
                
                <span class="px-3 py-1 text-sm bg-gray-100 rounded">
                    Página ${data.current_page} de ${data.last_page}
                </span>
                
                ${data.current_page < data.last_page ? 
                    `<button onclick="loadMovements(${data.current_page + 1})" 
                             class="px-3 py-1 text-sm bg-blue-500 text-white rounded hover:bg-blue-600">
                        Próxima
                    </button>` : 
                    `<button disabled class="px-3 py-1 text-sm bg-gray-100 text-gray-400 rounded cursor-not-allowed">
                        Próxima
                    </button>`
                }
            </div>
        `;
        
        container.innerHTML = `
            <div class="space-y-3" id="movements-list">
                ${movementsList}
            </div>
            <div class="mt-6 flex justify-between items-center">
                ${paginationInfo}
                <div class="flex space-x-2" id="pagination-controls">
                    ${paginationControls}
                </div>
            </div>
        `;
    }
    
    // Show container
    container.classList.remove('hidden');
}

function getMovementTypeColor(type) {
    const colors = {
        'admissao': '#28a745',
        'transferencia_interna': '#007bff',
        'transferencia_externa': '#ffc107',
        'alta': '#28a745',
        'obito': '#dc3545',
        'evasao': '#fd7e14'
    };
    return colors[type] || '#6c757d';
}

function formatMovementType(type) {
    return type.replace(/_/g, ' ').split(' ').map(word => 
        word.charAt(0).toUpperCase() + word.slice(1)
    ).join(' ');
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('pt-BR') + ' ' + date.toLocaleTimeString('pt-BR', {
        hour: '2-digit',
        minute: '2-digit'
    });
}
</script>
@endsection