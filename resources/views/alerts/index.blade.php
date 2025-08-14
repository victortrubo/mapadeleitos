@extends('layouts.app')

@section('title', 'Alertas do Sistema')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Alertas do Sistema</h2>
                <p class="text-gray-600 mt-1">Monitoramento e gestão de alertas críticos</p>
            </div>
            <div class="flex space-x-3">
                <button onclick="checkAlerts()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                    Verificar Alertas
                </button>
                <button onclick="bulkAction()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md">
                    Ações em Lote
                </button>
            </div>
        </div>
    </div>

    <!-- Alert Summary -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['active'] }}</p>
                    <p class="text-gray-600">Alertas Ativos</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['critical'] }}</p>
                    <p class="text-gray-600">Críticos</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    ⏱️
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['prolonged_stay'] }}</p>
                    <p class="text-gray-600">Internação Prolongada</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-pink-100 text-pink-600">
                    📌
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['high_priority_pendencies'] }}</p>
                    <p class="text-gray-600">Pendências Urgentes</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Summary -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    🫁
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['mechanical_ventilation'] }}</p>
                    <p class="text-gray-600">Ventilação Mecânica</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                    📤
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['pending_discharges'] }}</p>
                    <p class="text-gray-600">Altas Pendentes</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    🚨
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['critical_condition'] }}</p>
                    <p class="text-gray-600">Estado Crítico</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['high'] }}</p>
                    <p class="text-gray-600">Alta Prioridade</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
                <select id="type-filter" class="w-full px-3 py-2 border border-gray-300 rounded-md" onchange="filterAlerts()">
                    <option value="">Todos os tipos</option>
                    <option value="prolonged_stay">Internação Prolongada</option>
                    <option value="critical_condition">Estado Crítico</option>
                    <option value="bed_shortage">Escassez de Leitos</option>
                    <option value="high_occupancy">Alta Ocupação</option>
                    <option value="pending_discharge">Alta Pendente</option>
                    <option value="missing_info">Info Incompleta</option>
                    <option value="high_priority_pendencies">Pendências Urgentes</option>
                    <option value="mechanical_ventilation">Ventilação Mecânica</option>
                    <option value="overdue_pendencies">Pendências Vencidas</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Prioridade</label>
                <select id="priority-filter" class="w-full px-3 py-2 border border-gray-300 rounded-md" onchange="filterAlerts()">
                    <option value="">Todas as prioridades</option>
                    <option value="critical">Crítica</option>
                    <option value="high">Alta</option>
                    <option value="medium">Média</option>
                    <option value="low">Baixa</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="status-filter" class="w-full px-3 py-2 border border-gray-300 rounded-md" onchange="filterAlerts()">
                    <option value="">Todos os status</option>
                    <option value="active" selected>Ativo</option>
                    <option value="acknowledged">Reconhecido</option>
                    <option value="resolved">Resolvido</option>
                    <option value="dismissed">Dispensado</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
                <input type="text" id="search-filter" placeholder="Buscar por paciente..." 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md" onkeyup="filterAlerts()">
            </div>
        </div>
    </div>

    <!-- Alerts List -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold">Lista de Alertas</h3>
                <div class="flex items-center space-x-2">
                    <input type="checkbox" id="select-all" onchange="toggleSelectAll()" class="rounded">
                    <label for="select-all" class="text-sm text-gray-600">Selecionar Todos</label>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <div id="alerts-container">
                @forelse($alerts as $alert)
                <div class="alert-item border-b border-gray-200 p-4 hover:bg-gray-50" 
                     data-type="{{ $alert->type }}" 
                     data-priority="{{ $alert->priority }}" 
                     data-status="{{ $alert->status }}">
                    <div class="flex items-start space-x-4">
                        <input type="checkbox" class="alert-checkbox mt-1" value="{{ $alert->id }}">
                        
                        <div class="flex-shrink-0 text-2xl">
                            {{ $alert->type_icon }}
                        </div>
                        
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <h4 class="text-lg font-medium text-gray-900">{{ $alert->title }}</h4>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($alert->priority === 'critical') bg-red-100 text-red-800
                                        @elseif($alert->priority === 'high') bg-orange-100 text-orange-800
                                        @elseif($alert->priority === 'medium') bg-yellow-100 text-yellow-800
                                        @else bg-green-100 text-green-800 @endif">
                                        {{ ucfirst($alert->priority) }}
                                    </span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($alert->status === 'active') bg-blue-100 text-blue-800
                                        @elseif($alert->status === 'acknowledged') bg-yellow-100 text-yellow-800
                                        @elseif($alert->status === 'resolved') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($alert->status) }}
                                    </span>
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $alert->age }}
                                </div>
                            </div>
                            
                            <p class="text-gray-700 mt-1">{{ $alert->message }}</p>
                            
                            @if($alert->patient)
                            <div class="mt-2 text-sm text-gray-600">
                                <strong>Paciente:</strong> {{ $alert->patient->name }}
                                @if($alert->patient->currentBed)
                                    - Leito {{ $alert->patient->currentBed->number }} 
                                    ({{ $alert->patient->currentBed->sector->name }})
                                @endif
                            </div>
                            @endif
                            
                            @if($alert->data)
                            <div class="mt-2 text-sm text-gray-600">
                                @if(isset($alert->data['days_of_stay']))
                                    <span class="mr-4"><strong>Dias de internação:</strong> {{ $alert->data['days_of_stay'] }}</span>
                                @endif
                                @if(isset($alert->data['occupancy_rate']))
                                    <span class="mr-4"><strong>Taxa de ocupação:</strong> {{ $alert->data['occupancy_rate'] }}%</span>
                                @endif
                                @if(isset($alert->data['available_beds']))
                                    <span class="mr-4"><strong>Leitos disponíveis:</strong> {{ $alert->data['available_beds'] }}</span>
                                @endif
                            </div>
                            @endif
                            
                            @if($alert->status === 'active')
                            <div class="mt-3 flex space-x-2">
                                <button onclick="acknowledgeAlert({{ $alert->id }})" 
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                                    Reconhecer
                                </button>
                                <button onclick="resolveAlertModal({{ $alert->id }})" 
                                        class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm">
                                    Resolver
                                </button>
                                <button onclick="dismissAlert({{ $alert->id }})" 
                                        class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded text-sm">
                                    Dispensar
                                </button>
                            </div>
                            @endif
                            
                            @if($alert->resolution_notes)
                            <div class="mt-2 p-3 bg-gray-50 rounded">
                                <p class="text-sm text-gray-700"><strong>Resolução:</strong> {{ $alert->resolution_notes }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Resolvido por {{ $alert->resolved_by }} em {{ $alert->resolved_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-gray-500">
                    <p>Nenhum alerta encontrado.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Pagination -->
        @if($alerts->hasPages())
        <div class="px-6 py-3 border-t border-gray-200">
            {{ $alerts->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Resolve Alert Modal -->
<div id="resolve-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">Resolver Alerta</h3>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Notas de Resolução</label>
                <textarea id="resolution-notes" rows="3" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md" 
                          placeholder="Descreva como o alerta foi resolvido..."></textarea>
            </div>
            <div class="flex justify-end space-x-3">
                <button onclick="closeResolveModal()" 
                        class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded">
                    Cancelar
                </button>
                <button onclick="confirmResolveAlert()" 
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    Resolver
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div id="toast-notification" class="fixed top-4 right-4 z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg border-l-4 p-4 max-w-md">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div id="toast-icon" class="w-5 h-5"></div>
            </div>
            <div class="ml-3 flex-1">
                <div id="toast-title" class="text-sm font-medium"></div>
                <div id="toast-message" class="text-sm text-gray-500 mt-1"></div>
            </div>
            <div class="flex-shrink-0 ml-4">
                <button onclick="hideToast()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div id="loading-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen">
        <div class="bg-white rounded-lg p-6 max-w-sm w-full mx-4">
            <div class="flex items-center space-x-3">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
                <div class="text-gray-900 font-medium">Verificando alertas...</div>
            </div>
            <div class="text-sm text-gray-500 mt-2">Por favor, aguarde enquanto o sistema verifica e cria novos alertas.</div>
        </div>
    </div>
</div>

<script>
let currentAlertId = null;

// Toast Notification Functions
function showToast(type, title, message, duration = 5000) {
    const toast = document.getElementById('toast-notification');
    const icon = document.getElementById('toast-icon');
    const titleEl = document.getElementById('toast-title');
    const messageEl = document.getElementById('toast-message');
    const toastDiv = toast.querySelector('div');
    
    // Set content
    titleEl.textContent = title;
    messageEl.textContent = message;
    
    // Set icon and colors based on type
    if (type === 'success') {
        toastDiv.classList.remove('border-red-500', 'border-yellow-500');
        toastDiv.classList.add('border-green-500');
        icon.innerHTML = `<svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>`;
        titleEl.className = 'text-sm font-medium text-green-800';
    } else if (type === 'error') {
        toastDiv.classList.remove('border-green-500', 'border-yellow-500');
        toastDiv.classList.add('border-red-500');
        icon.innerHTML = `<svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
        </svg>`;
        titleEl.className = 'text-sm font-medium text-red-800';
    } else if (type === 'warning') {
        toastDiv.classList.remove('border-green-500', 'border-red-500');
        toastDiv.classList.add('border-yellow-500');
        icon.innerHTML = `<svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>`;
        titleEl.className = 'text-sm font-medium text-yellow-800';
    }
    
    // Show toast
    toast.classList.remove('hidden');
    
    // Auto hide after duration
    setTimeout(() => {
        hideToast();
    }, duration);
}

function hideToast() {
    document.getElementById('toast-notification').classList.add('hidden');
}

function showLoading() {
    document.getElementById('loading-modal').classList.remove('hidden');
}

function hideLoading() {
    document.getElementById('loading-modal').classList.add('hidden');
}

// Filter alerts
function filterAlerts() {
    const type = document.getElementById('type-filter').value;
    const priority = document.getElementById('priority-filter').value;
    const status = document.getElementById('status-filter').value;
    const search = document.getElementById('search-filter').value.toLowerCase();
    
    const alerts = document.querySelectorAll('.alert-item');
    
    alerts.forEach(alert => {
        const alertType = alert.dataset.type;
        const alertPriority = alert.dataset.priority;
        const alertStatus = alert.dataset.status;
        const alertText = alert.textContent.toLowerCase();
        
        const matchesType = !type || alertType === type;
        const matchesPriority = !priority || alertPriority === priority;
        const matchesStatus = !status || alertStatus === status;
        const matchesSearch = !search || alertText.includes(search);
        
        if (matchesType && matchesPriority && matchesStatus && matchesSearch) {
            alert.style.display = 'block';
        } else {
            alert.style.display = 'none';
        }
    });
}

// Check for new alerts
function checkAlerts() {
    showLoading();
    
    fetch('/api/alerts/check', { 
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            hideLoading();
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                showToast('success', 'Verificação Concluída', data.message);
                setTimeout(() => location.reload(), 2000);
            } else {
                showToast('error', 'Erro', data.message || 'Erro desconhecido');
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            showToast('error', 'Erro', 'Erro ao verificar alertas: ' + error.message);
        });
}

// Acknowledge alert
function acknowledgeAlert(alertId) {
    fetch(`/api/alerts/${alertId}/acknowledge`, { 
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('success', 'Alerta Reconhecido', data.message || 'Alerta reconhecido com sucesso');
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast('error', 'Erro', 'Erro ao reconhecer alerta');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('error', 'Erro', 'Erro ao reconhecer alerta');
        });
}

// Resolve alert modal
function resolveAlertModal(alertId) {
    currentAlertId = alertId;
    document.getElementById('resolve-modal').classList.remove('hidden');
    document.getElementById('resolve-modal').classList.add('flex');
}

function closeResolveModal() {
    currentAlertId = null;
    document.getElementById('resolve-modal').classList.add('hidden');
    document.getElementById('resolve-modal').classList.remove('flex');
    document.getElementById('resolution-notes').value = '';
}

function confirmResolveAlert() {
    const notes = document.getElementById('resolution-notes').value;
    
    fetch(`/api/alerts/${currentAlertId}/resolve`, {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ resolution_notes: notes })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeResolveModal();
            showToast('success', 'Alerta Resolvido', data.message || 'Alerta resolvido com sucesso');
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast('error', 'Erro', 'Erro ao resolver alerta');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('error', 'Erro', 'Erro ao resolver alerta');
    });
}

// Dismiss alert
function dismissAlert(alertId) {
    if (confirm('Tem certeza que deseja dispensar este alerta?')) {
        fetch(`/api/alerts/${alertId}/dismiss`, { 
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('success', 'Alerta Dispensado', data.message || 'Alerta dispensado com sucesso');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast('error', 'Erro', 'Erro ao dispensar alerta');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('error', 'Erro', 'Erro ao dispensar alerta');
            });
    }
}

// Select all checkboxes
function toggleSelectAll() {
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.alert-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}

// Bulk actions
function bulkAction() {
    const selected = Array.from(document.querySelectorAll('.alert-checkbox:checked')).map(cb => cb.value);
    
    if (selected.length === 0) {
        showToast('warning', 'Aviso', 'Selecione pelo menos um alerta');
        return;
    }
    
    const action = prompt('Ação em lote:\n1 - Reconhecer\n2 - Resolver\n3 - Dispensar\n\nDigite o número da ação:');
    
    const actions = { '1': 'acknowledge', '2': 'resolve', '3': 'dismiss' };
    const selectedAction = actions[action];
    
    if (!selectedAction) {
        showToast('warning', 'Aviso', 'Ação inválida');
        return;
    }
    
    let notes = '';
    if (selectedAction === 'resolve') {
        notes = prompt('Notas de resolução (opcional):') || '';
    }
    
    showLoading();
    
    fetch('/api/alerts/bulk', {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            alert_ids: selected,
            action: selectedAction,
            resolution_notes: notes
        })
    })
    .then(response => {
        hideLoading();
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast('success', 'Ação Concluída', data.message);
            setTimeout(() => location.reload(), 2000);
        } else {
            showToast('error', 'Erro', 'Erro na ação em lote');
        }
    })
    .catch(error => {
        hideLoading();
        console.error('Error:', error);
        showToast('error', 'Erro', 'Erro na ação em lote');
    });
}
</script>
@endsection