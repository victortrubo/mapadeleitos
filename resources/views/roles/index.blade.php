@extends('layouts.network')

@section('title', 'Gerenciar Perfis - Sistema de Gestão de Leitos')
@section('page-title', 'Gerenciar Perfis e Permissões')
@section('page-description', 'Visualizar e gerenciar perfis e permissões do sistema')

@section('content')
<div class="space-y-6">
    <!-- Header with Actions -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Perfis e Permissões</h1>
                <p class="text-gray-600 mt-1">{{ $roles->total() }} perfis encontrados</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('roles.create') }}" 
                   class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Novo Perfil
                </a>
                <a href="{{ route('roles.permissions') }}" 
                   class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-key mr-2"></i>
                    Ver Permissões
                </a>
                <a href="{{ route('users.index') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-users mr-2"></i>
                    Gerenciar Usuários
                </a>
                <a href="{{ route('dashboard.network') }}" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                    Buscar
                </label>
                <input type="text" name="search" id="search" 
                       value="{{ request('search') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                       placeholder="Nome ou descrição">
            </div>

            <div>
                <label for="active" class="block text-sm font-medium text-gray-700 mb-2">
                    Status
                </label>
                <select name="active" id="active" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <option value="">Todas</option>
                    <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Ativas</option>
                    <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inativas</option>
                </select>
            </div>

            <div class="flex items-end space-x-2 md:col-span-2">
                <button onclick="clearFilters()" type="button"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Limpar
                </button>
                <button type="submit" 
                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Roles Grid -->
    @if($roles->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($roles as $role)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                <!-- Role Header -->
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl" 
                                 style="background-color: {{ str_contains($role->badge_color, 'red') ? '#FEE2E2' : (str_contains($role->badge_color, 'blue') ? '#DBEAFE' : (str_contains($role->badge_color, 'green') ? '#D1FAE5' : (str_contains($role->badge_color, 'purple') ? '#F3E8FF' : '#F3F4F6'))) }}">
                                {{ $role->icon }}
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $role->display_name }}</h3>
                                <p class="text-sm text-gray-500">{{ $role->name }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 rounded-full {{ $role->active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                            <span class="text-xs font-medium {{ $role->active ? 'text-green-700' : 'text-red-700' }}">
                                {{ $role->active ? 'Ativa' : 'Inativa' }}
                            </span>
                        </div>
                    </div>

                    @if($role->description)
                        <p class="text-sm text-gray-600 mb-4">{{ Str::limit($role->description, 100) }}</p>
                    @endif

                    <!-- Statistics -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center bg-gray-50 rounded-lg p-3">
                            <div class="text-xl font-bold text-blue-600">{{ $role->users_count }}</div>
                            <div class="text-xs text-gray-600">Usuários</div>
                        </div>
                        <div class="text-center bg-gray-50 rounded-lg p-3">
                            <div class="text-xl font-bold text-purple-600">{{ $role->permissions_count }}</div>
                            <div class="text-xs text-gray-600">Permissões</div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="p-6">
                    <div class="flex space-x-2">
                        <a href="{{ route('roles.show', $role) }}" 
                           class="flex-1 bg-gray-50 text-gray-600 text-center py-2 rounded-lg text-sm font-medium hover:bg-gray-100 transition-colors">
                            <i class="fas fa-eye mr-1"></i>
                            Detalhes
                        </a>
                        
                        <a href="{{ route('roles.edit', $role) }}" 
                           class="flex-1 bg-purple-50 text-purple-600 text-center py-2 rounded-lg text-sm font-medium hover:bg-purple-100 transition-colors">
                            <i class="fas fa-edit mr-1"></i>
                            Editar
                        </a>
                        
                        <div class="relative">
                            <button onclick="showRoleActions({{ $role->id }}, '{{ $role->name }}', '{{ $role->display_name }}', {{ $role->active ? 'true' : 'false' }})"
                                    class="px-3 py-2 bg-gray-50 text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-100 transition-colors">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($roles->hasPages())
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            {{ $roles->links() }}
        </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-user-shield text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Nenhum perfil encontrado</h3>
            <p class="text-gray-600 mb-6">
                @if(request()->anyFilled(['search', 'active']))
                    Nenhum perfil corresponde aos filtros aplicados.
                @else
                    Ainda não há perfis cadastrados no sistema.
                @endif
            </p>
            <a href="{{ route('roles.create') }}" 
               class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-colors inline-flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Criar Primeiro Perfil
            </a>
        </div>
    @endif
</div>

<!-- Role Actions Modal -->
<div id="role-actions-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-900">Ações do Perfil</h3>
            <button onclick="closeRoleActionsModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <p class="text-gray-600 mb-6">Selecione uma ação para o perfil <span id="modal-role-name" class="font-medium"></span>:</p>
        
        <div class="space-y-3">
            <button onclick="duplicateRole()" 
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-lg text-left flex items-center space-x-3">
                <i class="fas fa-copy text-xl"></i>
                <div>
                    <div class="font-medium">Duplicar Perfil</div>
                    <div class="text-sm opacity-90">Cria uma cópia deste perfil</div>
                </div>
            </button>
            
            <button onclick="toggleRoleStatus()" 
                    id="toggle-role-status-btn"
                    class="w-full px-4 py-3 rounded-lg text-left flex items-center space-x-3">
                <i id="toggle-role-status-icon" class="text-xl"></i>
                <div>
                    <div class="font-medium" id="toggle-role-status-text"></div>
                    <div class="text-sm opacity-90" id="toggle-role-status-desc"></div>
                </div>
            </button>
            
            <button onclick="deleteRole()" 
                    id="delete-role-btn"
                    class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-3 rounded-lg text-left flex items-center space-x-3">
                <i class="fas fa-trash text-xl"></i>
                <div>
                    <div class="font-medium">Excluir Perfil</div>
                    <div class="text-sm opacity-90">Remove permanentemente do sistema</div>
                </div>
            </button>
        </div>
        
        <div class="flex justify-end space-x-3 mt-8 pt-4 border-t">
            <button onclick="closeRoleActionsModal()" 
                    class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">
                Cancelar
            </button>
        </div>
    </div>
</div>

<script>
let currentRoleId = null;
let currentRoleName = null;
let currentRoleActive = null;

function clearFilters() {
    document.getElementById('search').value = '';
    document.getElementById('active').selectedIndex = 0;
    document.querySelector('form').submit();
}

function showRoleActions(roleId, roleName, roleDisplayName, isActive) {
    currentRoleId = roleId;
    currentRoleName = roleName;
    currentRoleActive = isActive;
    
    document.getElementById('modal-role-name').textContent = roleDisplayName;
    
    // Update toggle status button
    const toggleBtn = document.getElementById('toggle-role-status-btn');
    const toggleIcon = document.getElementById('toggle-role-status-icon');
    const toggleText = document.getElementById('toggle-role-status-text');
    const toggleDesc = document.getElementById('toggle-role-status-desc');
    
    if (isActive) {
        toggleBtn.className = 'w-full bg-red-500 hover:bg-red-600 text-white px-4 py-3 rounded-lg text-left flex items-center space-x-3';
        toggleIcon.className = 'fas fa-ban text-xl';
        toggleText.textContent = 'Desativar Perfil';
        toggleDesc.textContent = 'Impede o uso deste perfil';
    } else {
        toggleBtn.className = 'w-full bg-green-500 hover:bg-green-600 text-white px-4 py-3 rounded-lg text-left flex items-center space-x-3';
        toggleIcon.className = 'fas fa-check-circle text-xl';
        toggleText.textContent = 'Ativar Perfil';
        toggleDesc.textContent = 'Permite o uso deste perfil';
    }
    
    // Hide delete button for system roles
    const deleteBtn = document.getElementById('delete-role-btn');
    if (roleName === 'super_admin' || roleName === 'admin') {
        deleteBtn.style.display = 'none';
    } else {
        deleteBtn.style.display = 'flex';
    }
    
    document.getElementById('role-actions-modal').classList.remove('hidden');
}

function closeRoleActionsModal() {
    document.getElementById('role-actions-modal').classList.add('hidden');
    currentRoleId = null;
    currentRoleName = null;
    currentRoleActive = null;
}

function duplicateRole() {
    if (confirm('Tem certeza que deseja duplicar este perfil?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/roles/${currentRoleId}/duplicate`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').content;
        form.appendChild(csrfToken);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function toggleRoleStatus() {
    const action = currentRoleActive ? 'desativar' : 'ativar';
    
    if (confirm(`Tem certeza que deseja ${action} este perfil?`)) {
        fetch(`/roles/${currentRoleId}/toggle-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                closeRoleActionsModal();
                location.reload();
            } else {
                alert(data.error || 'Erro ao alterar status do perfil');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro ao alterar status do perfil');
        });
    }
}

function deleteRole() {
    if (confirm('ATENÇÃO: Esta ação é irreversível!\n\nTem certeza que deseja excluir este perfil?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/roles/${currentRoleId}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').content;
        form.appendChild(csrfToken);
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Close modal on ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeRoleActionsModal();
    }
});

// Close modal on background click
document.getElementById('role-actions-modal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeRoleActionsModal();
    }
});
</script>
@endsection