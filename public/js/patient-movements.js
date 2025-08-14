// Patient Movements JavaScript Functions

/**
 * Load available beds for selection
 * @param {string} selectElementId - ID of the select element
 * @param {number|null} excludeBedId - Bed ID to exclude from results
 * @param {string|null} bedType - Filter by bed type
 * @param {number|null} sectorId - Filter by sector
 */
function loadAvailableBeds(selectElementId, excludeBedId = null, bedType = null, sectorId = null) {
    const selectElement = document.getElementById(selectElementId);
    selectElement.innerHTML = '<option value="">Carregando leitos...</option>';
    
    let url = '/beds/api/available?';
    const params = new URLSearchParams();
    
    if (bedType) params.append('bed_type', bedType);
    if (sectorId) params.append('sector_id', sectorId);
    
    url += params.toString();
    
    fetch(url)
        .then(response => response.json())
        .then(beds => {
            selectElement.innerHTML = '<option value="">Selecione um leito...</option>';
            
            if (beds.length === 0) {
                selectElement.innerHTML = '<option value="">Nenhum leito disponível</option>';
                return;
            }
            
            // Group beds by sector
            const bedsBySector = beds.reduce((groups, bed) => {
                if (excludeBedId && bed.id == excludeBedId) return groups;
                
                const sector = bed.sector;
                if (!groups[sector]) {
                    groups[sector] = [];
                }
                groups[sector].push(bed);
                return groups;
            }, {});
            
            // Add options grouped by sector
            Object.keys(bedsBySector).sort().forEach(sectorName => {
                const optgroup = document.createElement('optgroup');
                optgroup.label = sectorName;
                
                bedsBySector[sectorName].forEach(bed => {
                    const option = document.createElement('option');
                    option.value = bed.id;
                    option.textContent = `Leito ${bed.number} - ${bed.type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())}`;
                    
                    // Add equipment info if available
                    if (bed.equipment && Object.keys(bed.equipment).length > 0) {
                        const equipmentList = Object.keys(bed.equipment).filter(eq => bed.equipment[eq]).join(', ');
                        option.textContent += ` (${equipmentList})`;
                    }
                    
                    optgroup.appendChild(option);
                });
                
                selectElement.appendChild(optgroup);
            });
        })
        .catch(error => {
            console.error('Error loading beds:', error);
            selectElement.innerHTML = '<option value="">Erro ao carregar leitos</option>';
        });
}

/**
 * Search patients by name or CPF
 * @param {string} query - Search query
 * @param {function} callback - Callback function to handle results
 */
function searchPatients(query, callback) {
    if (query.length < 2) {
        callback([]);
        return;
    }
    
    fetch(`/api/patients/search?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(patients => callback(patients))
        .catch(error => {
            console.error('Error searching patients:', error);
            callback([]);
        });
}

/**
 * Format patient data for display
 * @param {Object} patient - Patient object
 * @returns {string} Formatted HTML
 */
function formatPatientInfo(patient) {
    return `
        <div class="text-sm">
            <div class="font-medium">${patient.name}</div>
            <div class="text-gray-500">CPF: ${patient.cpf} | ${patient.age} anos</div>
            ${patient.main_diagnosis_cid10 ? `<div class="text-gray-500">CID: ${patient.main_diagnosis_cid10}</div>` : ''}
            ${patient.responsible_doctor ? `<div class="text-gray-500">Médico: ${patient.responsible_doctor}</div>` : ''}
        </div>
    `;
}

/**
 * Format bed info for display
 * @param {Object} bed - Bed object
 * @returns {string} Formatted HTML
 */
function formatBedInfo(bed) {
    return `
        <div class="text-sm">
            <div class="font-medium">${bed.sector_name}</div>
            <div>Leito ${bed.number} - ${bed.type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())}</div>
            ${bed.equipment ? `<div class="text-gray-500">Equipamentos: ${Object.keys(bed.equipment).filter(eq => bed.equipment[eq]).join(', ')}</div>` : ''}
        </div>
    `;
}

/**
 * Show notification message
 * @param {string} type - Type of notification (success, error, warning, info)
 * @param {string} message - Message to display
 */
function showNotification(type, message) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 max-w-sm w-full z-50 transform transition-all duration-300 translate-x-full`;
    
    const bgColor = {
        success: 'bg-green-100 border-green-400 text-green-700',
        error: 'bg-red-100 border-red-400 text-red-700',
        warning: 'bg-yellow-100 border-yellow-400 text-yellow-700',
        info: 'bg-blue-100 border-blue-400 text-blue-700'
    }[type] || 'bg-gray-100 border-gray-400 text-gray-700';
    
    notification.innerHTML = `
        <div class="border-l-4 p-4 ${bgColor} rounded shadow-lg">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <p class="text-sm font-medium">${message}</p>
                </div>
                <button onclick="this.parentElement.parentElement.parentElement.remove()" 
                        class="ml-3 text-current opacity-70 hover:opacity-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 5000);
}

/**
 * Validate form data before submission
 * @param {string} formType - Type of form (admit, transfer, discharge)
 * @param {FormData} formData - Form data to validate
 * @returns {Object} Validation result {valid: boolean, errors: array}
 */
function validateMovementForm(formType, formData) {
    const errors = [];
    
    switch (formType) {
        case 'admit':
            if (!formData.get('bed_id')) {
                errors.push('Selecione um leito para internação');
            }
            break;
            
        case 'transfer':
            if (!formData.get('bed_id')) {
                errors.push('Selecione o novo leito');
            }
            if (!formData.get('reason') || formData.get('reason').trim().length < 10) {
                errors.push('Motivo da transferência deve ter pelo menos 10 caracteres');
            }
            if (!formData.get('medical_authorization')) {
                errors.push('Autorização médica é obrigatória');
            }
            break;
            
        case 'discharge':
            if (!formData.get('discharge_type')) {
                errors.push('Selecione o tipo de alta');
            }
            if (!formData.get('reason') || formData.get('reason').trim().length < 10) {
                errors.push('Motivo da alta deve ter pelo menos 10 caracteres');
            }
            if (!formData.get('authorization')) {
                errors.push('Autorização é obrigatória');
            }
            
            // Type-specific validations
            const dischargeType = formData.get('discharge_type');
            if (dischargeType === 'transferencia_externa' && !formData.get('destination')) {
                errors.push('Especifique o destino da transferência');
            }
            if (dischargeType === 'obito' && !formData.get('death_cause')) {
                errors.push('Especifique a causa do óbito');
            }
            break;
    }
    
    return {
        valid: errors.length === 0,
        errors: errors
    };
}

/**
 * Format date for display
 * @param {string|Date} date - Date to format
 * @param {boolean} includeTime - Whether to include time
 * @returns {string} Formatted date
 */
function formatDate(date, includeTime = true) {
    const d = new Date(date);
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year = d.getFullYear();
    
    let formatted = `${day}/${month}/${year}`;
    
    if (includeTime) {
        const hours = String(d.getHours()).padStart(2, '0');
        const minutes = String(d.getMinutes()).padStart(2, '0');
        formatted += ` ${hours}:${minutes}`;
    }
    
    return formatted;
}

/**
 * Calculate days between dates
 * @param {string|Date} startDate - Start date
 * @param {string|Date} endDate - End date (default: now)
 * @returns {number} Number of days
 */
function calculateDays(startDate, endDate = new Date()) {
    const start = new Date(startDate);
    const end = new Date(endDate);
    const diffTime = Math.abs(end - start);
    return Math.ceil(diffTime / (1000 * 60 * 60 * 24));
}

/**
 * Initialize movement tracking for a patient
 * @param {Object} patient - Patient data
 */
function initializePatientMovements(patient) {
    // Set global patient data for modals
    currentPatientForAdmit = patient;
    currentPatientForTransfer = patient;
    currentPatientForDischarge = patient;
}

// Event listeners for keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // ESC key closes all modals
    if (e.key === 'Escape') {
        const modals = ['admit-modal', 'transfer-modal', 'discharge-modal'];
        modals.forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (modal && !modal.classList.contains('hidden')) {
                modal.classList.add('hidden');
            }
        });
    }
    
    // Ctrl+S prevents default save and could trigger form submission
    if (e.ctrlKey && e.key === 's') {
        e.preventDefault();
        const activeModal = document.querySelector('.fixed.inset-0:not(.hidden)');
        if (activeModal) {
            const form = activeModal.querySelector('form');
            if (form) {
                form.dispatchEvent(new Event('submit'));
            }
        }
    }
});

// Auto-save form data to localStorage (draft functionality)
function saveFormDraft(formId, data) {
    localStorage.setItem(`draft_${formId}`, JSON.stringify(data));
}

function loadFormDraft(formId) {
    const draft = localStorage.getItem(`draft_${formId}`);
    return draft ? JSON.parse(draft) : null;
}

function clearFormDraft(formId) {
    localStorage.removeItem(`draft_${formId}`);
}