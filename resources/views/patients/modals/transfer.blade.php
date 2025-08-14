<!-- Transfer Patient Modal -->
<div id="transfer-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-lg w-full">
            <form id="transfer-form" method="POST" action="">
                @csrf
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Transferir Paciente</h3>
                        <button type="button" onclick="closeTransferModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <!-- Patient Info Display -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900 mb-2">Paciente</h4>
                            <div id="transfer-patient-info">
                                <!-- Will be populated by JavaScript -->
                            </div>
                        </div>

                        <!-- Current Bed Info -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-medium text-blue-900 mb-2">Leito Atual</h4>
                            <div id="transfer-current-bed">
                                <!-- Will be populated by JavaScript -->
                            </div>
                        </div>

                        <!-- Transfer Type -->
                        <div>
                            <label for="transfer_type" class="block text-sm font-medium text-gray-700 mb-1">Tipo de Transferência *</label>
                            <select id="transfer_type" name="transfer_type" required onchange="updateTransferForm()"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Selecione o tipo...</option>
                                <option value="interna">Transferência Interna</option>
                                <option value="externa">Transferência Externa</option>
                            </select>
                        </div>

                        <!-- New Bed Selection (only for internal transfers) -->
                        <div id="bed-selection" class="hidden">
                            <label for="transfer_bed_id" class="block text-sm font-medium text-gray-700 mb-1">Novo Leito *</label>
                            <select id="transfer_bed_id" name="bed_id" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Carregando leitos disponíveis...</option>
                            </select>
                        </div>

                        <!-- External Destination (only for external transfers) -->
                        <div id="external-destination" class="hidden">
                            <label for="destination_search" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-search text-green-600 mr-1"></i>
                                Buscar Destino da Transferência *
                            </label>
                            <div class="relative">
                                <input type="text" id="destination_search" name="destination"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Digite o nome da unidade ou hospital..."
                                       autocomplete="off" required>
                                <div id="destination-results" class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg hidden max-h-64 overflow-y-auto">
                                </div>
                            </div>
                            
                            <!-- Selected destination display -->
                            <div id="selected-destination" class="hidden mt-3 p-3 bg-green-50 border border-green-200 rounded-md">
                                <h4 class="font-medium text-green-900 mb-2">Destino Selecionado:</h4>
                                <div id="destination-info"></div>
                            </div>
                            
                        </div>

                        <!-- Observations -->
                        <div>
                            <label for="transfer_observations" class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
                            <textarea id="transfer_observations" name="observations" rows="2" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Observações adicionais..."></textarea>
                        </div>

                        <!-- Medical Authorization -->
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input id="medical_auth" name="medical_authorization" type="checkbox" required
                                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                </div>
                                <div class="ml-3">
                                    <label for="medical_auth" class="text-sm font-medium text-yellow-800">
                                        Autorização Médica
                                    </label>
                                    <p class="text-sm text-yellow-700">
                                        Confirmo que a transferência foi autorizada pelo médico responsável
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="px-6 py-3 bg-gray-50 flex justify-end space-x-3">
                    <button type="button" onclick="closeTransferModal()" 
                            class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <span class="submit-text">Transferir Paciente</span>
                        <span class="loading-text hidden">Transferindo...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentPatientForTransfer = null;

function openTransferModal() {
    if (!currentPatientForTransfer) {
        alert('Erro: Dados do paciente não encontrados');
        return;
    }
    
    // Update form action
    const form = document.getElementById('transfer-form');
    form.action = `/patients/${currentPatientForTransfer.id}/transfer`;
    
    // Show patient info
    document.getElementById('transfer-patient-info').innerHTML = `
        <div class="text-sm">
            <div class="font-medium">${currentPatientForTransfer.name}</div>
            <div class="text-gray-500">CPF: ${currentPatientForTransfer.cpf} | ${currentPatientForTransfer.age} anos</div>
            <div class="text-gray-500">Internado há ${currentPatientForTransfer.days_of_stay}</div>
        </div>
    `;
    
    // Show current bed info
    if (currentPatientForTransfer.current_bed) {
        document.getElementById('transfer-current-bed').innerHTML = `
            <div class="text-sm text-blue-900">
                <div class="font-medium">${currentPatientForTransfer.current_bed.sector_name}</div>
                <div>Leito ${currentPatientForTransfer.current_bed.number} - ${currentPatientForTransfer.current_bed.type}</div>
            </div>
        `;
    }
    
    
    // Show modal
    document.getElementById('transfer-modal').classList.remove('hidden');
}

function closeTransferModal() {
    document.getElementById('transfer-modal').classList.add('hidden');
    document.getElementById('transfer-form').reset();
    updateTransferForm(); // Reset field visibility
    
    // Clear destination selection
    clearDestinationSelection();
    document.getElementById('destination-results').classList.add('hidden');
    
    currentPatientForTransfer = null;
}

function updateTransferForm() {
    const transferType = document.getElementById('transfer_type').value;
    const bedSelection = document.getElementById('bed-selection');
    const externalDestination = document.getElementById('external-destination');
    const bedSelect = document.getElementById('transfer_bed_id');
    const destinationInput = document.getElementById('destination_search');
    
    // Hide all conditional fields
    bedSelection.classList.add('hidden');
    externalDestination.classList.add('hidden');
    
    // Remove required attributes
    bedSelect.required = false;
    if (destinationInput) {
        destinationInput.required = false;
    }
    
    // Show appropriate fields based on transfer type
    if (transferType === 'interna') {
        bedSelection.classList.remove('hidden');
        bedSelect.required = true;
        
        // Load available beds if not already loaded
        if (currentPatientForTransfer && bedSelect.children.length <= 1) {
            loadAvailableBeds('transfer_bed_id', currentPatientForTransfer.current_bed_id, currentPatientForTransfer.unit_id);
        }
    } else if (transferType === 'externa') {
        externalDestination.classList.remove('hidden');
        if (destinationInput) {
            destinationInput.required = true;
        }
    }
}

// Destination search functionality
let destinationSearchTimeout;

document.getElementById('destination_search').addEventListener('input', function(e) {
    const query = e.target.value.trim();
    const resultsContainer = document.getElementById('destination-results');
    
    clearTimeout(destinationSearchTimeout);
    
    if (query.length < 2) {
        resultsContainer.classList.add('hidden');
        return;
    }
    
    destinationSearchTimeout = setTimeout(() => {
        searchDestinations(query);
    }, 300);
});

function searchDestinations(query) {
    const resultsContainer = document.getElementById('destination-results');
    
    resultsContainer.innerHTML = '<div class="p-3 text-gray-500">Buscando...</div>';
    resultsContainer.classList.remove('hidden');
    
    fetch(`/api/transfer-destinations/search?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(destinations => {
            if (destinations.length === 0) {
                resultsContainer.innerHTML = '<div class="p-3 text-gray-500">Nenhum destino encontrado</div>';
                return;
            }
            
            // Group results by category
            const grouped = {};
            destinations.forEach(dest => {
                if (!grouped[dest.category]) {
                    grouped[dest.category] = [];
                }
                grouped[dest.category].push(dest);
            });
            
            let html = '';
            Object.keys(grouped).forEach(category => {
                html += `<div class="px-3 py-2 bg-gray-100 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase">${category}</div>`;
                
                grouped[category].forEach(destination => {
                    html += `
                        <div class="p-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0" 
                             onclick="selectDestination('${destination.id}', '${destination.name.replace(/'/g, "\\'")}', '${destination.type}', '${destination.address ? destination.address.replace(/'/g, "\\'") : ''}', '${destination.full_display.replace(/'/g, "\\'")}')">
                            <div class="font-medium text-gray-900">${destination.name}</div>
                            <div class="text-sm text-gray-600">${destination.type}</div>
                            ${destination.address ? `<div class="text-xs text-gray-500">${destination.address}</div>` : ''}
                        </div>`;
                });
            });
            
            resultsContainer.innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            resultsContainer.innerHTML = '<div class="p-3 text-red-500">Erro ao buscar destinos</div>';
        });
}

function selectDestination(id, name, type, address, fullDisplay) {
    // Hide search results
    document.getElementById('destination-results').classList.add('hidden');
    
    // Set the destination field value - use fullDisplay for better description
    document.getElementById('destination_search').value = fullDisplay || name;
    
    // Show selected destination
    const selectedContainer = document.getElementById('selected-destination');
    const destinationInfo = document.getElementById('destination-info');
    
    destinationInfo.innerHTML = `
        <div class="text-sm">
            <div class="font-medium text-green-900">${name}</div>
            <div class="text-green-700">${type}</div>
            ${address ? `<div class="text-green-600">${address}</div>` : ''}
        </div>
        <button type="button" onclick="clearDestinationSelection()" class="mt-2 text-xs text-red-600 hover:text-red-800">
            Remover seleção
        </button>
    `;
    
    selectedContainer.classList.remove('hidden');
}

function clearDestinationSelection() {
    document.getElementById('destination_search').value = '';
    document.getElementById('selected-destination').classList.add('hidden');
}


// Hide search results when clicking outside
document.addEventListener('click', function(event) {
    const searchContainer = document.getElementById('external-destination');
    const resultsContainer = document.getElementById('destination-results');
    
    if (searchContainer && !searchContainer.contains(event.target)) {
        resultsContainer.classList.add('hidden');
    }
});

// Form submission
document.getElementById('transfer-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const submitText = submitBtn.querySelector('.submit-text');
    const loadingText = submitBtn.querySelector('.loading-text');
    
    // Show loading state
    submitBtn.disabled = true;
    submitText.classList.add('hidden');
    loadingText.classList.remove('hidden');
    
    // Submit form
    const formData = new FormData(this);
    
    // Debug form data
    console.log('=== TRANSFER FORM DEBUG ===');
    console.log('Form action:', this.action);
    for (let pair of formData.entries()) {
        console.log(pair[0] + ': ' + pair[1]);
    }
    
    fetch(this.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        },
        body: formData
    })
    .then(response => {
        console.log('Transfer response status:', response.status);
        if (response.ok) {
            return response.text();
        }
        return response.text().then(text => {
            console.error('Transfer error response:', text);
            throw new Error(`HTTP ${response.status}: ${text}`);
        });
    })
    .then(data => {
        console.log('Transfer success:', data);
        // Redirect to patient show page or reload
        window.location.reload();
    })
    .catch(error => {
        console.error('Transfer error:', error);
        alert('Erro ao transferir paciente: ' + error.message);
    })
    .finally(() => {
        // Reset loading state
        submitBtn.disabled = false;
        submitText.classList.remove('hidden');
        loadingText.classList.add('hidden');
    });
});
</script>