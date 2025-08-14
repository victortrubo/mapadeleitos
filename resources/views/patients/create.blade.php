@extends('layouts.app')

@section('title', 'Cadastrar Paciente')

@section('content')
<!-- Modal para paciente existente -->
<div id="existing-patient-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-md w-full">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Paciente já cadastrado</h3>
                    <button type="button" onclick="closeExistingPatientModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                
                <div class="mb-4">
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-blue-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    Este paciente já está cadastrado em outra unidade da rede.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div id="existing-patient-info" class="space-y-2 text-sm">
                    <!-- Patient info will be populated here -->
                </div>
                
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeExistingPatientModal()" 
                            class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button type="button" onclick="linkToCurrentUnit()" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Vincular a esta unidade
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Cadastrar Novo Paciente</h2>
            <a href="{{ route('patients.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                Voltar
            </a>
        </div>

        <div class="mb-4 p-4 bg-blue-50 border-l-4 border-blue-400">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700">
                        <strong>Novo fluxo:</strong> Cadastre apenas os dados básicos do paciente. 
                        Os dados médicos (CID, diagnóstico, ventilação mecânica, etc.) serão preenchidos 
                        quando o paciente for internado em um leito.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('patients.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Dados Básicos do Paciente -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">Dados Básicos</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nome Completo *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cpf" class="block text-sm font-medium text-gray-700 mb-1">CPF *</label>
                        <input type="text" id="cpf" name="cpf" value="{{ old('cpf') }}" required maxlength="14"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="000.000.000-00">
                        <div id="cpf-status" class="mt-1 text-sm hidden">
                            <!-- Status will be shown here -->
                        </div>
                        @error('cpf')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Sexo *</label>
                        <select id="gender" name="gender" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Selecione...</option>
                            <option value="masculino" {{ old('gender') == 'masculino' ? 'selected' : '' }}>Masculino</option>
                            <option value="feminino" {{ old('gender') == 'feminino' ? 'selected' : '' }}>Feminino</option>
                            <option value="outro" {{ old('gender') == 'outro' ? 'selected' : '' }}>Outro</option>
                        </select>
                        @error('gender')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-1">Data de Nascimento *</label>
                        <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('birth_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="(11) 99999-9999">
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Endereço Completo</label>
                    <textarea id="address" name="address" rows="2"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Rua, número, complemento, bairro, cidade - UF, CEP">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Contato de Emergência -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">
                    <i class="fas fa-phone-alt text-red-500 mr-2"></i>
                    Contato de Emergência
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="emergency_contact" class="block text-sm font-medium text-gray-700 mb-1">Nome do Contato</label>
                        <input type="text" id="emergency_contact" name="emergency_contact" value="{{ old('emergency_contact') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Nome completo do responsável">
                        @error('emergency_contact')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="emergency_phone" class="block text-sm font-medium text-gray-700 mb-1">Telefone do Contato</label>
                        <input type="text" id="emergency_phone" name="emergency_phone" value="{{ old('emergency_phone') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="(11) 99999-9999">
                        @error('emergency_phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t">
                <a href="{{ route('patients.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-user-plus mr-2"></i>
                    Cadastrar Paciente
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let existingPatientData = null;
    let cpfCheckTimeout = null;

    // Format CPF input with mask and check for existing patient
    document.getElementById('cpf').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length <= 11) {
            value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
            e.target.value = value;
            
            // Check for existing patient when CPF is complete
            if (value.replace(/\D/g, '').length === 11) {
                clearTimeout(cpfCheckTimeout);
                cpfCheckTimeout = setTimeout(() => {
                    checkExistingPatient(value);
                }, 500);
            } else {
                hideCpfStatus();
            }
        }
    });

    function checkExistingPatient(cpf) {
        const statusDiv = document.getElementById('cpf-status');
        statusDiv.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-600"></i> Verificando CPF...';
        statusDiv.classList.remove('hidden');
        
        fetch(`/api/patients/check-cpf?cpf=${encodeURIComponent(cpf)}`)
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    if (data.linked_to_current_unit) {
                        showCpfStatus('error', data.message);
                    } else {
                        showCpfStatus('warning', 'Paciente já cadastrado no sistema. Clique para ver detalhes e vincular.');
                        existingPatientData = data.patient;
                        statusDiv.innerHTML += ' <button type="button" onclick="showExistingPatientModal()" class="text-blue-600 underline ml-2">Ver detalhes</button>';
                    }
                } else {
                    showCpfStatus('success', 'CPF disponível para cadastro');
                }
            })
            .catch(error => {
                console.error('Erro ao verificar CPF:', error);
                hideCpfStatus();
            });
    }

    function showCpfStatus(type, message) {
        const statusDiv = document.getElementById('cpf-status');
        const colors = {
            success: 'text-green-600',
            warning: 'text-yellow-600', 
            error: 'text-red-600'
        };
        const icons = {
            success: 'fa-check-circle',
            warning: 'fa-exclamation-triangle',
            error: 'fa-times-circle'
        };
        
        statusDiv.innerHTML = `<i class="fas ${icons[type]} ${colors[type]}"></i> ${message}`;
        statusDiv.classList.remove('hidden');
    }

    function hideCpfStatus() {
        document.getElementById('cpf-status').classList.add('hidden');
        existingPatientData = null;
    }

    function showExistingPatientModal() {
        if (!existingPatientData) return;
        
        const infoDiv = document.getElementById('existing-patient-info');
        infoDiv.innerHTML = `
            <div class="bg-gray-50 p-3 rounded">
                <div><strong>Nome:</strong> ${existingPatientData.name}</div>
                <div><strong>CPF:</strong> ${existingPatientData.cpf}</div>
                <div><strong>Idade:</strong> ${existingPatientData.age} anos</div>
                <div><strong>Sexo:</strong> ${existingPatientData.gender}</div>
                <div><strong>Telefone:</strong> ${existingPatientData.phone || 'Não informado'}</div>
                <div><strong>Unidade de origem:</strong> ${existingPatientData.original_unit}</div>
                <div><strong>Vinculado às unidades:</strong> ${existingPatientData.linked_units || 'Apenas unidade de origem'}</div>
                <div><strong>Status:</strong> <span class="capitalize">${existingPatientData.status}</span></div>
            </div>
            <div class="mt-3 p-2 bg-blue-50 rounded text-sm text-blue-700">
                <i class="fas fa-info-circle mr-1"></i>
                Ao vincular, este paciente ficará disponível para atendimento nesta unidade.
            </div>
        `;
        
        document.getElementById('existing-patient-modal').classList.remove('hidden');
    }

    function closeExistingPatientModal() {
        document.getElementById('existing-patient-modal').classList.add('hidden');
    }

    function linkToCurrentUnit() {
        if (!existingPatientData) return;
        
        // Show loading state
        const linkButton = event.target;
        linkButton.disabled = true;
        linkButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Vinculando...';
        
        // Send AJAX request to link patient
        fetch(`/patients/${existingPatientData.id}/link-to-unit`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success || response.ok) {
                closeExistingPatientModal();
                showSuccessMessage('Paciente vinculado com sucesso! Redirecionando...');
                setTimeout(() => {
                    window.location.href = '{{ route("patients.index") }}';
                }, 1500);
            } else {
                throw new Error(data.message || 'Erro ao vincular paciente');
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao vincular paciente: ' + error.message);
            linkButton.disabled = false;
            linkButton.innerHTML = 'Vincular a esta unidade';
        });
    }
    
    function showSuccessMessage(message) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
        messageDiv.innerHTML = `<i class="fas fa-check-circle mr-2"></i>${message}`;
        document.body.appendChild(messageDiv);
        
        setTimeout(() => {
            messageDiv.remove();
        }, 3000);
    }

    // Format phone inputs with mask
    ['phone', 'emergency_phone'].forEach(id => {
        document.getElementById(id).addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                if (value.length <= 10) {
                    value = value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
                } else {
                    value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
                }
                e.target.value = value;
            }
        });
    });

    // Set max date for birth_date to today
    document.getElementById('birth_date').max = new Date().toISOString().split('T')[0];
</script>
@endsection