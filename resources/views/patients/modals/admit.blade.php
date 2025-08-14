<!-- Admit Patient Modal -->
<div id="admit-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-4xl w-full max-h-screen overflow-y-auto">
            <form id="admit-form" method="POST" action="{{ route('patients.admit', $patient ?? 0) }}">
                @csrf
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-medium text-gray-900">
                            <i class="fas fa-hospital-user text-blue-600 mr-2"></i>
                            Internar Paciente
                        </h3>
                        <button type="button" onclick="closeAdmitModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="mb-4 p-4 bg-blue-50 border-l-4 border-blue-400">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-blue-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    <strong>Internação:</strong> Preencha os dados médicos para internar o paciente em um leito.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Coluna 1: Informações do Paciente e Leito -->
                        <div class="space-y-6">
                            <!-- Patient Search -->
                            <div>
                                <label for="admit_patient_search" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-search text-green-600 mr-1"></i>
                                    Buscar Paciente por CPF ou Nome *
                                </label>
                                <div class="relative">
                                    <input type="text" id="admit_patient_search" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           placeholder="Digite CPF (000.000.000-00) ou nome do paciente..."
                                           autocomplete="off">
                                    <div id="admit-patient-results" class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg hidden max-h-48 overflow-y-auto">
                                        <!-- Search results will be populated here -->
                                    </div>
                                </div>
                                <input type="hidden" id="admit_selected_patient_id" name="patient_id" required>
                            </div>
                            
                            <!-- Patient Info Display -->
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-medium text-gray-900 mb-3">
                                    <i class="fas fa-user text-gray-600 mr-2"></i>
                                    Dados do Paciente Selecionado
                                </h4>
                                <div id="admit-patient-info">
                                    <p class="text-gray-500 text-sm">Busque e selecione um paciente acima</p>
                                </div>
                            </div>

                            <!-- Bed Information (Fixed) -->
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                <h4 class="font-medium text-gray-900 mb-3">
                                    <i class="fas fa-bed text-blue-600 mr-2"></i>
                                    Leito Selecionado
                                </h4>
                                <div id="admit-bed-info">
                                    <p class="text-gray-500 text-sm">Carregando informações do leito...</p>
                                </div>
                                <input type="hidden" id="admit_bed_id" name="bed_id" required>
                            </div>

                            <!-- CIL -->
                            <div>
                                <label for="admit_cil" class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-id-card text-green-600 mr-1"></i>
                                    CIL (Cartão de Identificação Local)
                                </label>
                                <input type="text" id="admit_cil" name="cil" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Número do CIL/RG">
                            </div>
                        </div>

                        <!-- Coluna 2: Dados Médicos -->
                        <div class="space-y-6">
                            <!-- Diagnóstico Principal -->
                            <div>
                                <label for="admit_main_diagnosis" class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-stethoscope text-red-600 mr-1"></i>
                                    Diagnóstico Principal (CID-10) *
                                </label>
                                <input type="text" id="admit_main_diagnosis" name="main_diagnosis_cid10" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Ex: J44.1, I10, N18.9">
                            </div>

                            <!-- Médico Responsável -->
                            <div>
                                <label for="admit_responsible_doctor" class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-user-md text-blue-600 mr-1"></i>
                                    Médico Responsável *
                                </label>
                                <input type="text" id="admit_responsible_doctor" name="responsible_doctor" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Nome completo do médico">
                            </div>

                            <!-- Ventilação Mecânica -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">
                                    <i class="fas fa-lungs text-purple-600 mr-1"></i>
                                    Ventilação Mecânica
                                </label>
                                <div class="flex space-x-4">
                                    <label class="flex items-center">
                                        <input type="radio" name="mechanical_ventilation" value="1" 
                                               class="mr-2 text-blue-600 focus:ring-blue-500">
                                        <span class="text-sm font-medium text-green-700">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Sim
                                        </span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="mechanical_ventilation" value="0" checked
                                               class="mr-2 text-blue-600 focus:ring-blue-500">
                                        <span class="text-sm font-medium text-gray-700">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Não
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Campos de largura completa -->
                    <div class="mt-6 space-y-4">
                        <!-- Comorbidades -->
                        <div>
                            <label for="admit_comorbidities" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-notes-medical text-orange-600 mr-1"></i>
                                Comorbidades
                            </label>
                            <textarea id="admit_comorbidities" name="comorbidities" rows="3" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Ex: Hipertensão arterial, Diabetes mellitus tipo 2, Insuficiência cardíaca..."></textarea>
                        </div>

                        <!-- Observações -->
                        <div>
                            <label for="admit_observations" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-clipboard-list text-gray-600 mr-1"></i>
                                Observações e Pendências
                            </label>
                            <textarea id="admit_observations" name="observations" rows="3" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Observações médicas, pendências, cuidados especiais..."></textarea>
                        </div>

                        <!-- Motivo da Internação -->
                        <div>
                            <label for="admit_reason" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-file-medical text-indigo-600 mr-1"></i>
                                Motivo da Internação
                            </label>
                            <textarea id="admit_reason" name="reason" rows="2" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Descreva o motivo da internação...">Admissão hospitalar</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                    <button type="button" onclick="closeAdmitModal()" 
                            class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
                        <i class="fas fa-hospital-user mr-2"></i>
                        <span class="submit-text">Internar Paciente</span>
                        <span class="loading-text hidden">Internando...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentPatientForAdmit = null;

function openAdmitModal() {
    // The modal can now open without a patient pre-selected
    // Patient will be selected through the search functionality
    
    // Load available beds
    if (typeof loadAvailableBeds === 'function') {
        loadAvailableBeds('admit_bed_id');
    }
    
    // Show modal
    document.getElementById('admit-modal').classList.remove('hidden');
}

// Function to update patient info when a patient is selected
function updateAdmitPatientInfo() {
    if (!currentPatientForAdmit) {
        document.getElementById('admit-patient-info').innerHTML = '<div class="text-gray-500 text-center py-4">Nenhum paciente selecionado</div>';
        document.getElementById('admit-form').action = '{{ route('patients.admit', 0) }}';
        return;
    }
    
    // Update form action
    const form = document.getElementById('admit-form');
    form.action = `/patients/${currentPatientForAdmit.id}/admit`;
    
    // Show patient info
    const age = currentPatientForAdmit.birth_date ? 
        Math.floor((new Date() - new Date(currentPatientForAdmit.birth_date)) / (365.25 * 24 * 60 * 60 * 1000)) : 
        'N/A';
    
    document.getElementById('admit-patient-info').innerHTML = `
        <div class="space-y-2">
            <div class="text-sm">
                <div class="font-medium text-lg">${currentPatientForAdmit.name}</div>
                <div class="text-gray-600 mt-1">
                    <span class="inline-flex items-center mr-4">
                        <i class="fas fa-id-card text-gray-400 mr-1"></i>
                        CPF: ${currentPatientForAdmit.cpf}
                    </span>
                    <span class="inline-flex items-center mr-4">
                        <i class="fas fa-birthday-cake text-gray-400 mr-1"></i>
                        ${age} anos
                    </span>
                    <span class="inline-flex items-center">
                        <i class="fas fa-venus-mars text-gray-400 mr-1"></i>
                        ${currentPatientForAdmit.gender || 'N/A'}
                    </span>
                </div>
                <div class="text-gray-500 text-xs mt-1">
                    Status atual: <span class="px-2 py-1 rounded-full text-xs" style="background-color: #6c757d; color: white;">Cadastrado</span>
                </div>
            </div>
        </div>
    `;
}

function closeAdmitModal() {
    document.getElementById('admit-modal').classList.add('hidden');
    document.getElementById('admit-form').reset();
    document.getElementById('admit-patient-results').classList.add('hidden');
    document.getElementById('admit_selected_patient_id').value = '';
    document.getElementById('admit-patient-info').innerHTML = '<p class="text-gray-500 text-sm">Busque e selecione um paciente acima</p>';
    currentPatientForAdmit = null;
}

// Patient search functionality
let searchTimeout;
document.getElementById('admit_patient_search').addEventListener('input', function() {
    clearTimeout(searchTimeout);
    const query = this.value.trim();
    const resultsDiv = document.getElementById('admit-patient-results');
    
    if (query.length < 2) {
        resultsDiv.classList.add('hidden');
        return;
    }
    
    // Show loading
    resultsDiv.innerHTML = '<div class="p-3 text-sm text-gray-500"><i class="fas fa-spinner fa-spin mr-2"></i>Buscando pacientes...</div>';
    resultsDiv.classList.remove('hidden');
    
    searchTimeout = setTimeout(() => {
        fetch(`/api/patients/search?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(patients => {
                if (patients.length === 0) {
                    resultsDiv.innerHTML = '<div class="p-3 text-sm text-gray-500">Nenhum paciente encontrado</div>';
                    return;
                }
                
                let html = '';
                patients.forEach(patient => {
                    if (patient.already_admitted) {
                        // Show already admitted patients in red with warning
                        html += `
                            <div class="p-3 bg-red-50 border-b last:border-b-0 cursor-not-allowed">
                                <div class="font-medium text-red-900">${patient.name}</div>
                                <div class="text-sm text-red-600">CPF: ${formatCPF(patient.cpf)} • ${patient.age} anos • ${patient.gender}</div>
                                <div class="text-xs text-red-500">Nascimento: ${patient.birth_date}</div>
                                <div class="text-xs text-red-600 font-medium mt-1">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    Paciente já internado no Leito ${patient.bed_number} do Setor ${patient.sector_name} da Unidade ${patient.unit_name}
                                </div>
                            </div>
                        `;
                    } else if (patient.status === 'obito') {
                        // Show deceased patients in gray with warning - not selectable
                        html += `
                            <div class="p-3 bg-gray-100 border-b last:border-b-0 cursor-not-allowed">
                                <div class="font-medium text-gray-700">${patient.name}</div>
                                <div class="text-sm text-gray-600">CPF: ${formatCPF(patient.cpf)} • ${patient.age} anos • ${patient.gender}</div>
                                <div class="text-xs text-gray-500">Nascimento: ${patient.birth_date}</div>
                                <div class="text-xs text-gray-600 font-medium mt-1">
                                    <i class="fas fa-ban mr-1"></i>
                                    Paciente com óbito - não é possível internar
                                </div>
                            </div>
                        `;
                    } else {
                        // Show available patients
                        html += `
                            <div class="p-3 hover:bg-gray-50 cursor-pointer border-b last:border-b-0" onclick="selectPatientForAdmit(${patient.id}, '${patient.name}', '${patient.cpf}', ${patient.age}, '${patient.gender}', '${patient.birth_date}', '${patient.phone || ''}', '${patient.address || ''}', '${patient.emergency_contact || ''}')">
                                <div class="font-medium text-gray-900">${patient.name}</div>
                                <div class="text-sm text-gray-600">CPF: ${formatCPF(patient.cpf)} • ${patient.age} anos • ${patient.gender}</div>
                                <div class="text-xs text-gray-500">Nascimento: ${patient.birth_date}</div>
                                <div class="text-xs text-green-600 font-medium">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Disponível para internação
                                </div>
                            </div>
                        `;
                    }
                });
                resultsDiv.innerHTML = html;
            })
            .catch(error => {
                console.error('Search error:', error);
                resultsDiv.innerHTML = '<div class="p-3 text-sm text-red-500">Erro na busca. Tente novamente.</div>';
            });
    }, 300);
});

function selectPatientForAdmit(id, name, cpf, age, gender, birthDate, phone, address, emergencyContact) {
    // Set the global patient variable
    currentPatientForAdmit = {
        id: id,
        name: name,
        cpf: cpf,
        age: age,
        gender: gender,
        birth_date: birthDate,
        phone: phone,
        address: address,
        emergency_contact: emergencyContact
    };
    
    // Set selected patient ID in hidden input
    document.getElementById('admit_selected_patient_id').value = id;
    
    // Clear search and hide results
    document.getElementById('admit_patient_search').value = name;
    document.getElementById('admit-patient-results').classList.add('hidden');
    
    // Update form action
    const form = document.getElementById('admit-form');
    form.action = `/patients/${id}/admit`;
    
    // Update patient info display
    const patientInfo = document.getElementById('admit-patient-info');
    patientInfo.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
            <div><strong>Nome:</strong> ${name}</div>
            <div><strong>CPF:</strong> ${formatCPF(cpf)}</div>
            <div><strong>Idade:</strong> ${age} anos</div>
            <div><strong>Sexo:</strong> ${gender}</div>
            <div><strong>Nascimento:</strong> ${birthDate}</div>
            <div><strong>Telefone:</strong> ${phone || 'Não informado'}</div>
            <div class="md:col-span-2"><strong>Endereço:</strong> ${address || 'Não informado'}</div>
            <div class="md:col-span-2"><strong>Contato Emergência:</strong> ${emergencyContact || 'Não informado'}</div>
        </div>
    `;
    
    console.log('=== ADMIT: Patient selected:', currentPatientForAdmit);
}

function formatCPF(cpf) {
    return cpf.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
}

// Hide search results when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('#admit_patient_search') && !e.target.closest('#admit-patient-results')) {
        document.getElementById('admit-patient-results').classList.add('hidden');
    }
});

// Form submission
document.getElementById('admit-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const patientId = document.getElementById('admit_selected_patient_id').value;
    if (!patientId) {
        showWarning('Atenção', 'Por favor, selecione um paciente antes de continuar.');
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const submitText = submitBtn.querySelector('.submit-text');
    const loadingText = submitBtn.querySelector('.loading-text');
    
    // Show loading state
    submitBtn.disabled = true;
    submitText.classList.add('hidden');
    loadingText.classList.remove('hidden');
    
    // Update form action with selected patient ID
    this.action = `/patients/${patientId}/admit`;
    
    // Submit form
    const formData = new FormData(this);
    
    console.log('=== ADMIT: Submitting form to:', this.action);
    console.log('=== ADMIT: Form data:', Object.fromEntries(formData.entries()));
    
    fetch(this.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(async response => {
        console.log('=== ADMIT: Response status:', response.status);
        
        let responseData;
        try {
            responseData = await response.json();
        } catch (e) {
            responseData = await response.text();
        }
        
        console.log('=== ADMIT: Response data:', responseData);
        
        if (response.ok) {
            return responseData;
        } else {
            let errorMessage = responseData.message || 'Erro no servidor';
            
            // Handle validation errors
            if (responseData.errors && typeof responseData.errors === 'object') {
                const errorList = Object.values(responseData.errors).flat();
                errorMessage = errorList.join('\n');
            }
            
            throw new Error(`${errorMessage}`);
        }
    })
    .then(data => {
        console.log('=== ADMIT: Success response:', data);
        showSuccess('Sucesso!', 'Paciente internado com sucesso!');
        // Small delay before reload to show the success message
        setTimeout(() => {
            window.location.reload();
        }, 1500);
    })
    .catch(error => {
        console.error('=== ADMIT: Error:', error);
        showError('Erro', 'Não foi possível internar o paciente: ' + error.message);
    })
    .finally(() => {
        // Reset loading state
        submitBtn.disabled = false;
        submitText.classList.remove('hidden');
        loadingText.classList.add('hidden');
    });
});
</script>