<!-- Discharge Patient Modal -->
<div id="discharge-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-lg w-full">
            <form id="discharge-form" method="POST" action="{{ route('patients.discharge', $patient ?? 0) }}">
                @csrf
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Dar Alta ao Paciente</h3>
                        <button type="button" onclick="closeDischargeModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <!-- Patient Info Display -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900 mb-2">Paciente</h4>
                            <div id="discharge-patient-info">
                                <!-- Will be populated by JavaScript -->
                            </div>
                        </div>

                        <!-- Current Stay Info -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-medium text-blue-900 mb-2">Internação Atual</h4>
                            <div id="discharge-stay-info">
                                <!-- Will be populated by JavaScript -->
                            </div>
                        </div>

                        <!-- Discharge Type -->
                        <div>
                            <label for="discharge_type" class="block text-sm font-medium text-gray-700 mb-1">Tipo de Alta *</label>
                            <select id="discharge_type" name="discharge_type" required onchange="updateDischargeForm()"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Selecione o tipo de alta...</option>
                                <option value="alta">Alta Médica</option>
                                <option value="obito">Óbito</option>
                                <option value="evasao">Evasão</option>
                            </select>
                        </div>

                        <!-- Discharge Destination (only for transfers) -->
                        <div id="discharge-destination" class="hidden">
                            <label for="destination" class="block text-sm font-medium text-gray-700 mb-1">Destino da Transferência</label>
                            <input type="text" id="destination" name="destination" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   placeholder="Nome do hospital ou instituição...">
                        </div>

                        <!-- Medical Condition (for medical discharge) -->
                        <div id="discharge-condition" class="hidden">
                            <label for="medical_condition" class="block text-sm font-medium text-gray-700 mb-1">Condição de Alta</label>
                            <select id="medical_condition" name="medical_condition" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="curado">Curado</option>
                                <option value="melhorado">Melhorado</option>
                                <option value="estavel">Estável</option>
                                <option value="sem_alteracao">Sem Alteração</option>
                                <option value="piorado">Piorado</option>
                            </select>
                        </div>

                        <!-- Death Cause (only for death) -->
                        <div id="discharge-death" class="hidden">
                            <label for="death_cause" class="block text-sm font-medium text-gray-700 mb-1">Causa do Óbito</label>
                            <textarea id="death_cause" name="death_cause" rows="2" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Descreva a causa do óbito..."></textarea>
                        </div>

                        <!-- Reason (only for specific types) -->
                        <div id="discharge-reason-field" class="hidden">
                            <label for="discharge_reason" class="block text-sm font-medium text-gray-700 mb-1">
                                <span id="reason-label">Motivo</span> *
                            </label>
                            <textarea id="discharge_reason" name="reason" rows="3" required
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Descreva o motivo..."></textarea>
                        </div>

                        <!-- Observations -->
                        <div>
                            <label for="discharge_observations" class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
                            <textarea id="discharge_observations" name="observations" rows="2" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Observações adicionais..."></textarea>
                        </div>

                        <!-- Authorization -->
                        <div class="bg-red-50 p-4 rounded-lg">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input id="discharge_auth" name="authorization" type="checkbox" required
                                           class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                                </div>
                                <div class="ml-3">
                                    <label for="discharge_auth" class="text-sm font-medium text-red-800">
                                        Autorização para Alta
                                    </label>
                                    <p class="text-sm text-red-700">
                                        Confirmo que a alta foi devidamente autorizada e documentada
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="px-6 py-3 bg-gray-50 flex justify-end space-x-3">
                    <button type="button" onclick="closeDischargeModal();" 
                            class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button type="button" onclick="console.log('TEST: Direct button click'); alert('Botão clicado diretamente!');"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        TESTE
                    </button>
                    <button type="button" id="discharge-submit-btn"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500"
                            onclick="processDischargeDirectly();">
                        <span class="submit-text">Dar Alta</span>
                        <span class="loading-text hidden">Processando...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Custom Confirmation Modal -->
<div id="discharge-confirm-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 text-center mb-4" id="confirm-title">Confirmar Ação</h3>
                <p class="text-gray-600 text-center mb-6" id="confirm-message">Tem certeza que deseja prosseguir?</p>
                <div class="flex space-x-4">
                    <button type="button" onclick="closeConfirmModal()" 
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Não, Cancelar
                    </button>
                    <button type="button" onclick="confirmDischarge()" 
                            class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-colors" id="confirm-btn">
                        <i class="fas fa-check mr-2"></i>
                        Sim, Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
console.log('=== DISCHARGE DEBUG: Script loaded ===');
let currentPatientForDischarge = null;

// Test immediate console log
console.log('JavaScript funcionando - teste básico');

// Define functions directly without window
function closeDischargeModal() {
    console.log('Closing discharge modal');
    document.getElementById('discharge-modal').classList.add('hidden');
    document.getElementById('discharge-form').reset();
    currentPatientForDischarge = null;
}

function updateDischargeForm() {
    console.log('Updating discharge form');
    const dischargeType = document.getElementById('discharge_type').value;
    const submitBtn = document.getElementById('discharge-submit-btn');
    const conditionField = document.getElementById('discharge-condition');
    const deathField = document.getElementById('discharge-death');
    const reasonField = document.getElementById('discharge-reason-field');
    
    // Hide all conditional fields
    if (conditionField) conditionField.classList.add('hidden');
    if (deathField) deathField.classList.add('hidden');
    if (reasonField) reasonField.classList.add('hidden');
    
    // Show appropriate fields based on discharge type
    switch(dischargeType) {
        case 'alta':
            if (conditionField) conditionField.classList.remove('hidden');
            if (submitBtn) submitBtn.querySelector('.submit-text').textContent = 'Dar Alta';
            break;
        case 'obito':
            if (deathField) deathField.classList.remove('hidden');
            if (reasonField) reasonField.classList.remove('hidden');
            if (submitBtn) submitBtn.querySelector('.submit-text').textContent = 'Registrar Óbito';
            break;
        case 'evasao':
            if (reasonField) reasonField.classList.remove('hidden');
            if (submitBtn) submitBtn.querySelector('.submit-text').textContent = 'Registrar Evasão';
            break;
    }
}

// Simple discharge function that works with onclick
function processDischargeDirectly() {
    console.log('=== DISCHARGE: Direct onclick function called ===');
    
    // Get form values directly
    const dischargeType = document.getElementById('discharge_type').value;
    const medicalCondition = document.getElementById('medical_condition').value;
    const observations = document.getElementById('discharge_observations').value;
    const authorization = document.getElementById('discharge_auth').checked;
    
    console.log('Form values:', {
        dischargeType,
        medicalCondition,
        observations,
        authorization
    });
    
    // Validate
    if (!dischargeType) {
        alert('Por favor, selecione o tipo de alta');
        return;
    }
    
    if (!authorization) {
        alert('Por favor, confirme a autorização para alta');
        return;
    }
    
    if (!currentPatientForDischarge) {
        alert('Erro: Dados do paciente não encontrados');
        return;
    }
    
    // Show confirmation
    const confirmMsg = dischargeType === 'alta' ? 'Confirma a alta médica deste paciente?' : 
                      dischargeType === 'obito' ? 'Confirma o registro de óbito deste paciente?' :
                      'Confirma o registro de evasão deste paciente?';
    
    if (!confirm(confirmMsg)) {
        return;
    }
    
    console.log('User confirmed, proceeding with discharge');
    
    // Prepare form data
    const formData = new FormData();
    formData.append('discharge_type', dischargeType);
    formData.append('medical_condition', medicalCondition);
    formData.append('observations', observations);
    formData.append('authorization', authorization ? '1' : '0');
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    
    // Submit
    const url = `/patients/${currentPatientForDischarge.id}/discharge`;
    console.log('Submitting to URL:', url);
    
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Response:', response);
        if (response.ok) {
            alert('Alta processada com sucesso!');
            window.location.href = '/beds';
        } else {
            return response.text().then(text => {
                console.error('Error response:', text);
                alert('Erro ao processar alta: ' + response.status);
            });
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        alert('Erro de conexão: ' + error.message);
    });
}

// Test function
function testDischargeJS() {
    alert('Função JavaScript de teste funcionando!');
}

// Simple function to populate modal when patient data is loaded
function openDischargeModal() {
    console.log('openDischargeModal called');
    if (!currentPatientForDischarge) {
        console.log('No patient data found');
        return;
    }
    
    // Update form action
    const form = document.getElementById('discharge-form');
    if (form) {
        form.action = `/patients/${currentPatientForDischarge.id}/discharge`;
    }
    
    // Show patient info
    const patientInfo = document.getElementById('discharge-patient-info');
    if (patientInfo && currentPatientForDischarge) {
        patientInfo.innerHTML = `
            <div class="text-sm">
                <div class="font-medium">${currentPatientForDischarge.name}</div>
                <div class="text-gray-500">CPF: ${currentPatientForDischarge.cpf} | ${currentPatientForDischarge.age} anos</div>
            </div>
        `;
    }
    
    // Show stay info
    const stayInfo = document.getElementById('discharge-stay-info');
    if (stayInfo && currentPatientForDischarge) {
        stayInfo.innerHTML = `
            <div class="text-sm text-blue-900">
                <div>Internado desde: ${currentPatientForDischarge.admission_date || 'N/A'}</div>
                <div>Tempo de internação: ${currentPatientForDischarge.days_of_stay || 0} dias</div>
            </div>
        `;
    }
}

console.log('All functions loaded successfully');

let pendingDischargeForm = null;

function showConfirmModal(message, dischargeType) {
    console.log('=== DISCHARGE DEBUG: showConfirmModal called ===');
    console.log('Message:', message);
    console.log('Discharge type:', dischargeType);
    
    const confirmModal = document.getElementById('discharge-confirm-modal');
    const confirmTitle = document.getElementById('confirm-title');
    const confirmMessage = document.getElementById('confirm-message');
    const confirmBtn = document.getElementById('confirm-btn');
    
    console.log('Modal elements found:', {
        confirmModal: !!confirmModal,
        confirmTitle: !!confirmTitle,
        confirmMessage: !!confirmMessage,
        confirmBtn: !!confirmBtn
    });
    
    if (!confirmModal) {
        console.error('ERROR: Confirmation modal not found!');
        alert('Erro: Modal de confirmação não encontrado');
        return;
    }
    
    // Update modal content
    confirmTitle.textContent = 'Confirmar Alta';
    confirmMessage.textContent = message;
    
    // Update button style and text based on discharge type
    switch(dischargeType) {
        case 'alta':
            confirmBtn.className = confirmBtn.className.replace(/bg-\w+-600/, 'bg-green-600').replace(/hover:bg-\w+-700/, 'hover:bg-green-700');
            confirmBtn.innerHTML = '<i class="fas fa-check mr-2"></i>Sim, Dar Alta';
            break;
        case 'obito':
            confirmBtn.className = confirmBtn.className.replace(/bg-\w+-600/, 'bg-gray-600').replace(/hover:bg-\w+-700/, 'hover:bg-gray-700');
            confirmBtn.innerHTML = '<i class="fas fa-cross mr-2"></i>Sim, Registrar Óbito';
            break;
        case 'evasao':
            confirmBtn.className = confirmBtn.className.replace(/bg-\w+-600/, 'bg-orange-600').replace(/hover:bg-\w+-700/, 'hover:bg-orange-700');
            confirmBtn.innerHTML = '<i class="fas fa-running mr-2"></i>Sim, Registrar Evasão';
            break;
        default:
            confirmBtn.className = confirmBtn.className.replace(/bg-\w+-600/, 'bg-red-600').replace(/hover:bg-\w+-700/, 'hover:bg-red-700');
            confirmBtn.innerHTML = '<i class="fas fa-check mr-2"></i>Sim, Confirmar';
    }
    
    console.log('Showing confirmation modal');
    confirmModal.classList.remove('hidden');
    console.log('Modal should now be visible');
}

function closeConfirmModal() {
    document.getElementById('discharge-confirm-modal').classList.add('hidden');
    pendingDischargeForm = null;
}

function confirmDischarge() {
    console.log('=== DISCHARGE DEBUG: confirmDischarge called ===');
    closeConfirmModal();
    console.log('Confirmation modal closed');
    
    if (!pendingDischargeForm) {
        console.error('ERROR: No pending discharge form found!');
        alert('Erro: Formulário não encontrado');
        return;
    }
    
    console.log('Pending form found, proceeding with discharge');
    
    const submitBtn = pendingDischargeForm.querySelector('button[type="submit"]');
    const submitText = submitBtn.querySelector('.submit-text');
    const loadingText = submitBtn.querySelector('.loading-text');
    
    // Show loading state
    submitBtn.disabled = true;
    submitText.classList.add('hidden');
    loadingText.classList.remove('hidden');
    
    // Submit form
    const formData = new FormData(pendingDischargeForm);
    console.log('Form data being sent:');
    for (let pair of formData.entries()) {
        console.log(pair[0] + ': ' + pair[1]);
    }
    
    console.log('Sending POST request to:', pendingDischargeForm.action);
    fetch(pendingDischargeForm.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        },
        body: formData
    })
    .then(response => {
        console.log('Fetch response received:', response);
        console.log('Response status:', response.status);
        console.log('Response ok:', response.ok);
        
        if (response.ok) {
            // Success - redirect to beds page
            window.location.href = '/beds';
            return;
        } else {
            return response.text().then(text => {
                throw new Error(`Erro ${response.status}: ${text.slice(0, 200)}`);
            });
        }
    })
    .catch(error => {
        alert('Erro ao processar alta: ' + error.message);
    })
    .finally(() => {
        // Reset loading state
        submitBtn.disabled = false;
        submitText.classList.remove('hidden');
        loadingText.classList.add('hidden');
    });
});
</script>