<!-- Simple Discharge Modal -->
<div id="discharge-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-lg w-full">
            <form id="discharge-form" method="POST">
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
                        <!-- Patient Info -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900 mb-2">Paciente</h4>
                            <div id="discharge-patient-info">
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

                        <!-- Discharge Date/Time -->
                        <div>
                            <label for="discharge_datetime" class="block text-sm font-medium text-gray-700 mb-1">Data e Hora da Alta/Óbito/Evasão *</label>
                            <input type="datetime-local" id="discharge_datetime" name="discharge_datetime" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <p class="text-xs text-gray-500 mt-1">Informe quando a alta/óbito/evasão ocorreu</p>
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

                        <!-- Reason (for specific types) -->
                        <div id="discharge-reason-field" class="hidden">
                            <label for="discharge_reason" class="block text-sm font-medium text-gray-700 mb-1">Motivo *</label>
                            <textarea id="discharge_reason" name="reason" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Descreva o motivo..."></textarea>
                        </div>

                        <!-- Observations -->
                        <div id="discharge-observations-field">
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
                    <button type="button" onclick="closeDischargeModal()" 
                            class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button type="button" id="discharge-submit-btn" onclick="submitDischarge()"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Dar Alta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Custom Confirmation Modal -->
<div id="confirmation-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-question-circle text-yellow-600 text-3xl"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 text-center mb-4">Confirmação</h3>
                <p class="text-gray-600 text-center mb-6" id="confirmation-message"></p>
                <div class="flex space-x-3">
                    <button type="button" onclick="closeConfirmationModal()" 
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium">
                        <i class="fas fa-times mr-2"></i>Cancelar
                    </button>
                    <button type="button" onclick="confirmAction()" 
                            class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                        <i class="fas fa-check mr-2"></i>Sim
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="success-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 text-3xl"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 text-center mb-4">Sucesso!</h3>
                <p class="text-gray-600 text-center mb-6" id="success-message"></p>
                <div class="flex justify-center">
                    <button type="button" onclick="closeSuccessModal()" 
                            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                        <i class="fas fa-check mr-2"></i>OK
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div id="error-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-circle text-red-600 text-3xl"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 text-center mb-4">Erro</h3>
                <p class="text-gray-600 text-center mb-6" id="error-message"></p>
                <div class="flex justify-center">
                    <button type="button" onclick="closeErrorModal()" 
                            class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium">
                        <i class="fas fa-times mr-2"></i>OK
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Global variables
let currentPatientForDischarge = null;

// Function to close modal
function closeDischargeModal() {
    console.log('Closing discharge modal');
    document.getElementById('discharge-modal').classList.add('hidden');
    document.getElementById('discharge-form').reset();
    updateDischargeForm();
    currentPatientForDischarge = null;
}

// Function to update form based on discharge type
function updateDischargeForm() {
    console.log('Updating discharge form');
    const dischargeType = document.getElementById('discharge_type').value;
    const submitBtn = document.getElementById('discharge-submit-btn');
    const conditionField = document.getElementById('discharge-condition');
    const deathField = document.getElementById('discharge-death');
    const reasonField = document.getElementById('discharge-reason-field');
    const observationsField = document.getElementById('discharge-observations-field');
    
    // Hide all conditional fields
    if (conditionField) conditionField.classList.add('hidden');
    if (deathField) deathField.classList.add('hidden');
    if (reasonField) reasonField.classList.add('hidden');
    
    // Show/hide observations based on discharge type
    if (observationsField) {
        if (dischargeType === 'alta') {
            observationsField.classList.remove('hidden');
        } else {
            observationsField.classList.add('hidden');
        }
    }
    
    // Show appropriate fields based on discharge type
    switch(dischargeType) {
        case 'alta':
            if (conditionField) conditionField.classList.remove('hidden');
            if (submitBtn) submitBtn.textContent = 'Dar Alta';
            break;
        case 'obito':
            if (deathField) deathField.classList.remove('hidden');
            if (reasonField) reasonField.classList.remove('hidden');
            if (submitBtn) submitBtn.textContent = 'Registrar Óbito';
            break;
        case 'evasao':
            if (reasonField) reasonField.classList.remove('hidden');
            if (submitBtn) submitBtn.textContent = 'Registrar Evasão';
            break;
        default:
            if (submitBtn) submitBtn.textContent = 'Dar Alta';
    }
}

// Function to populate modal when opened
function openDischargeModal() {
    console.log('=== DISCHARGE MODAL: Opening discharge modal');
    if (!currentPatientForDischarge) {
        console.log('=== DISCHARGE MODAL: No patient data found');
        return;
    }
    
    console.log('=== DISCHARGE MODAL: Patient data:', currentPatientForDischarge);
    
    // Update form action
    const form = document.getElementById('discharge-form');
    if (form) {
        form.action = `/patients/${currentPatientForDischarge.id}/discharge`;
        console.log('=== DISCHARGE MODAL: Form action set to:', form.action);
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
        console.log('=== DISCHARGE MODAL: Patient info populated');
    }
    
    // Reset form to default state
    document.getElementById('discharge_type').value = 'alta'; // Default to medical discharge
    
    // Set discharge date/time to current date/time
    const now = new Date();
    const localDateTime = now.getFullYear() + '-' +
        String(now.getMonth() + 1).padStart(2, '0') + '-' +
        String(now.getDate()).padStart(2, '0') + 'T' +
        String(now.getHours()).padStart(2, '0') + ':' +
        String(now.getMinutes()).padStart(2, '0');
    document.getElementById('discharge_datetime').value = localDateTime;
    
    updateDischargeForm();
    console.log('=== DISCHARGE MODAL: Form reset to default state with current datetime');
}

// Main function to process discharge
function processDischarge() {
    console.log('=== DISCHARGE MODAL: Processing discharge');
    
    // Get form values
    const dischargeType = document.getElementById('discharge_type').value;
    const dischargeDatetime = document.getElementById('discharge_datetime').value;
    const medicalCondition = document.getElementById('medical_condition').value;
    const deathCause = document.getElementById('death_cause').value;
    const reason = document.getElementById('discharge_reason').value;
    const observations = document.getElementById('discharge_observations').value;
    const authorization = document.getElementById('discharge_auth').checked;
    
    console.log('=== DISCHARGE MODAL: Form values:', {
        dischargeType, dischargeDatetime, medicalCondition, deathCause, reason, observations, authorization
    });
    
    // Validate required fields
    if (!dischargeType) {
        showErrorModal('Por favor, selecione o tipo de alta');
        return;
    }
    
    if (!dischargeDatetime) {
        showErrorModal('Por favor, informe a data e hora da alta/óbito/evasão');
        return;
    }
    
    if (!authorization) {
        showErrorModal('Por favor, confirme a autorização para alta');
        return;
    }
    
    if (!currentPatientForDischarge) {
        showErrorModal('Erro: Dados do paciente não encontrados');
        return;
    }
    
    // Show confirmation
    const confirmMsg = dischargeType === 'alta' ? 'Confirma a alta médica deste paciente?' : 
                      dischargeType === 'obito' ? 'Confirma o registro de óbito deste paciente?' :
                      'Confirma o registro de evasão deste paciente?';
    
    console.log('=== DISCHARGE MODAL: Showing confirmation:', confirmMsg);
    
    // Show custom confirmation modal instead of browser confirm
    showConfirmationModal(confirmMsg, function() {
        console.log('=== DISCHARGE MODAL: User confirmed first step - now showing full discharge modal');
        // User confirmed - show the full discharge modal instead of directly submitting
        closeConfirmationModal();
        document.getElementById('discharge-modal').classList.remove('hidden');
    });
}

// Function to actually submit the discharge (separated for confirmation flow)
function submitDischarge() {
    console.log('=== SUBMIT DISCHARGE: Starting discharge submission');
    
    const dischargeType = document.getElementById('discharge_type').value;
    const dischargeDatetime = document.getElementById('discharge_datetime').value;
    const medicalCondition = document.getElementById('medical_condition').value;
    const deathCause = document.getElementById('death_cause').value;
    const reason = document.getElementById('discharge_reason').value;
    const observations = document.getElementById('discharge_observations').value;
    const authorization = document.getElementById('discharge_auth').checked;
    
    console.log('=== SUBMIT DISCHARGE: Final form values:', {
        dischargeType, dischargeDatetime, medicalCondition, deathCause, reason, observations, authorization
    });
    
    // Validate required fields
    if (!dischargeType) {
        showErrorModal('Por favor, selecione o tipo de alta');
        return;
    }
    
    if (!dischargeDatetime) {
        showErrorModal('Por favor, informe a data e hora da alta/óbito/evasão');
        return;
    }
    
    if (!authorization) {
        showErrorModal('Por favor, confirme a autorização para alta');
        return;
    }
    
    if (!currentPatientForDischarge) {
        showErrorModal('Erro: Dados do paciente não encontrados');
        return;
    }
    
    // Prepare and send data
    const formData = new FormData();
    formData.append('discharge_type', dischargeType);
    formData.append('discharge_datetime', dischargeDatetime);
    formData.append('medical_condition', medicalCondition);
    formData.append('death_cause', deathCause);
    formData.append('reason', reason);
    formData.append('observations', observations);
    formData.append('authorization', authorization ? '1' : '0');
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    
    const url = `/patients/${currentPatientForDischarge.id}/discharge`;
    console.log('Submitting to:', url);
    
    // Show loading state
    const submitBtn = document.getElementById('discharge-submit-btn');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Processando...';
    
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Response:', response.status);
        if (response.ok) {
            showSuccessModal('Alta processada com sucesso!', function() {
                window.location.href = '/beds';
            });
        } else {
            return response.text().then(text => {
                console.error('Error:', text);
                showErrorModal('Erro ao processar alta: ' + response.status);
            });
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        showErrorModal('Erro de conexão: ' + error.message);
    })
    .finally(() => {
        // Reset button state
        submitBtn.disabled = false;
        updateDischargeForm(); // This will reset button text
    });
}

// Custom modal functions
let confirmationCallback = null;
let successCallback = null;

// Show confirmation modal
function showConfirmationModal(message, callback) {
    console.log('=== CONFIRMATION MODAL: Showing confirmation modal with message:', message);
    console.log('=== CONFIRMATION MODAL: Callback function provided:', typeof callback);
    
    document.getElementById('confirmation-message').textContent = message;
    document.getElementById('confirmation-modal').classList.remove('hidden');
    confirmationCallback = callback;
    
    console.log('=== CONFIRMATION MODAL: Confirmation modal should be visible now');
}

// Close confirmation modal
function closeConfirmationModal() {
    console.log('=== CONFIRMATION MODAL: Closing confirmation modal');
    document.getElementById('confirmation-modal').classList.add('hidden');
    confirmationCallback = null;
}

// Confirm action
function confirmAction() {
    console.log('=== CONFIRMATION MODAL: User clicked confirm button');
    console.log('=== CONFIRMATION MODAL: Callback available:', typeof confirmationCallback);
    
    closeConfirmationModal();
    if (confirmationCallback) {
        console.log('=== CONFIRMATION MODAL: Executing callback');
        confirmationCallback();
    } else {
        console.log('=== CONFIRMATION MODAL: No callback to execute!');
    }
}

// Show success modal
function showSuccessModal(message, callback) {
    document.getElementById('success-message').textContent = message;
    document.getElementById('success-modal').classList.remove('hidden');
    successCallback = callback;
}

// Close success modal
function closeSuccessModal() {
    document.getElementById('success-modal').classList.add('hidden');
    if (successCallback) {
        successCallback();
    }
    successCallback = null;
}

// Show error modal
function showErrorModal(message) {
    document.getElementById('error-message').textContent = message;
    document.getElementById('error-modal').classList.remove('hidden');
}

// Close error modal
function closeErrorModal() {
    document.getElementById('error-modal').classList.add('hidden');
}

// Close modals with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeConfirmationModal();
        closeSuccessModal();
        closeErrorModal();
        closeDischargeModal();
    }
});

console.log('Simple discharge modal with custom alerts loaded successfully');
</script>