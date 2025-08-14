@extends('layouts.app')

@section('title', 'Gerenciar Perfis e Permissões')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Gerenciar Perfis e Permissões</h2>
                <p class="text-gray-600 mt-1">Configure os perfis de acesso e suas permissões</p>
            </div>
            <div class="flex space-x-3">
                <button onclick="showCreateRoleModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                    Novo Perfil
                </button>
                <a href="{{ route('users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md">
                    Voltar aos Usuários
                </a>
            </div>
        </div>
    </div>

    <!-- Roles Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($roles as $role)
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4" style="border-color: {{ $role->name === 'super_admin' ? '#dc2626' : ($role->name === 'admin' ? '#7c3aed' : '#3b82f6') }}">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <span class="text-2xl">{{ $role->icon }}</span>
                        <div>
                            <h3 class="text-lg font-semibold">{{ $role->display_name }}</h3>
                            <p class="text-sm text-gray-600">{{ $role->description }}</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $role->badge_color }}">
                        {{ $role->users->count() }} usuários
                    </span>
                </div>

                <div class="mb-4">
                    <p class="text-sm text-gray-600 mb-2">{{ $role->permissions->count() }} permissões:</p>
                    <div class="flex flex-wrap gap-1">
                        @foreach($role->permissions->groupBy('category')->take(3) as $category => $permissions)
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">
                                {{ ucfirst(str_replace('_', ' ', $category)) }} ({{ $permissions->count() }})
                            </span>
                        @endforeach
                        @if($role->permissions->groupBy('category')->count() > 3)
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-gray-200 text-gray-600">
                                +{{ $role->permissions->groupBy('category')->count() - 3 }} mais
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex space-x-2">
                    <button onclick="showRoleDetails({{ $role->id }})" 
                            class="flex-1 bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-2 rounded text-sm">
                        Ver Detalhes
                    </button>
                    @if(!in_array($role->name, ['super_admin']))
                        <button onclick="editRole({{ $role->id }})" 
                                class="flex-1 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 px-3 py-2 rounded text-sm">
                            Editar
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Permissions Overview -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold mb-4">Todas as Permissões Disponíveis</h3>
        
        @php
            $permissionsByCategory = \App\Models\Permission::active()->get()->groupBy('category');
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($permissionsByCategory as $category => $permissions)
                <div class="border rounded-lg p-4">
                    <div class="flex items-center space-x-2 mb-3">
                        <span class="text-lg">{{ $permissions->first()->icon }}</span>
                        <h4 class="font-semibold">{{ ucfirst(str_replace('_', ' ', $category)) }}</h4>
                        <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">{{ $permissions->count() }}</span>
                    </div>
                    
                    <div class="space-y-1 text-sm">
                        @foreach($permissions as $permission)
                            <div class="flex items-center justify-between">
                                <span class="text-gray-700">{{ $permission->display_name }}</span>
                                <span class="text-xs text-gray-500">{{ $permission->roles->count() }} perfis</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Users by Role -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold mb-4">Usuários por Perfil</h3>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Perfil</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total de Usuários</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usuários Ativos</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Últimos Usuários</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($roles as $role)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-3">
                                    <span class="text-lg">{{ $role->icon }}</span>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $role->display_name }}</div>
                                        <div class="text-sm text-gray-500">{{ $role->permissions->count() }} permissões</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900">{{ $role->users->count() }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900">{{ $role->users->where('active', true)->count() }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex -space-x-2">
                                    @foreach($role->users->take(3) as $user)
                                        <div class="inline-block h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center text-xs font-medium text-gray-700 border-2 border-white"
                                             title="{{ $user->name }}">
                                            {{ substr($user->name, 0, 2) }}
                                        </div>
                                    @endforeach
                                    @if($role->users->count() > 3)
                                        <div class="inline-block h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-medium text-gray-600 border-2 border-white">
                                            +{{ $role->users->count() - 3 }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Role Details Modal -->
<div id="role-details-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-4xl max-h-96 overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Detalhes do Perfil</h3>
            <button onclick="closeRoleDetailsModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div id="role-details-content">
            <!-- Content will be loaded here -->
        </div>
    </div>
</div>

<!-- Create/Edit Role Modal -->
<div id="role-form-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-2xl max-h-96 overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold" id="role-form-title">Criar Novo Perfil</h3>
            <button onclick="closeRoleFormModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <form id="role-form" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome do Perfil *</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome de Exibição *</label>
                    <input type="text" name="display_name" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                <textarea name="description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md"></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <div class="flex items-center">
                    <input type="checkbox" name="active" value="1" checked class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <span class="ml-2 text-sm text-gray-700">Perfil ativo</span>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <button type="button" onclick="closeRoleFormModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md">
                    Cancelar
                </button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                    Salvar Perfil
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showRoleDetails(roleId) {
    fetch(`/api/roles/${roleId}`)
        .then(response => response.json())
        .then(data => {
            const content = document.getElementById('role-details-content');
            content.innerHTML = `
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <span class="text-2xl">${data.icon}</span>
                        <div>
                            <h4 class="text-lg font-semibold">${data.display_name}</h4>
                            <p class="text-gray-600">${data.description}</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h5 class="font-semibold mb-2">Permissões (${data.permissions.length})</h5>
                            <div class="space-y-2 max-h-48 overflow-y-auto">
                                ${Object.entries(data.permissions_by_category).map(([category, permissions]) => `
                                    <div>
                                        <h6 class="text-sm font-medium text-gray-700">${category.replace('_', ' ').toUpperCase()}</h6>
                                        <div class="ml-2 space-y-1">
                                            ${permissions.map(p => `<div class="text-sm text-gray-600">• ${p.display_name}</div>`).join('')}
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                        
                        <div>
                            <h5 class="font-semibold mb-2">Usuários (${data.users.length})</h5>
                            <div class="space-y-2 max-h-48 overflow-y-auto">
                                ${data.users.map(user => `
                                    <div class="flex items-center space-x-2">
                                        <div class="h-6 w-6 rounded-full bg-gray-300 flex items-center justify-center text-xs">
                                            ${user.name.substring(0, 2)}
                                        </div>
                                        <span class="text-sm">${user.name}</span>
                                        <span class="text-xs text-gray-500">${user.department || ''}</span>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('role-details-modal').classList.remove('hidden');
            document.getElementById('role-details-modal').classList.add('flex');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro ao carregar detalhes do perfil');
        });
}

function closeRoleDetailsModal() {
    document.getElementById('role-details-modal').classList.add('hidden');
    document.getElementById('role-details-modal').classList.remove('flex');
}

function showCreateRoleModal() {
    document.getElementById('role-form-title').textContent = 'Criar Novo Perfil';
    document.getElementById('role-form').reset();
    document.getElementById('role-form-modal').classList.remove('hidden');
    document.getElementById('role-form-modal').classList.add('flex');
}

function editRole(roleId) {
    // Fetch role data and populate form
    fetch(`/api/roles/${roleId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('role-form-title').textContent = 'Editar Perfil';
            
            // Populate form fields
            const form = document.getElementById('role-form');
            form.querySelector('[name="name"]').value = data.name;
            form.querySelector('[name="name"]').disabled = true; // Don't allow changing role name
            form.querySelector('[name="display_name"]').value = data.display_name;
            form.querySelector('[name="description"]').value = data.description || '';
            
            // Set form action for update
            form.setAttribute('data-role-id', roleId);
            form.setAttribute('data-method', 'PUT');
            
            // Show modal
            document.getElementById('role-form-modal').classList.remove('hidden');
            document.getElementById('role-form-modal').classList.add('flex');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro ao carregar dados do perfil');
        });
}

function closeRoleFormModal() {
    document.getElementById('role-form-modal').classList.add('hidden');
    document.getElementById('role-form-modal').classList.remove('flex');
    
    // Reset form
    document.getElementById('role-form').reset();
    document.getElementById('role-form').removeAttribute('data-role-id');
    document.getElementById('role-form').removeAttribute('data-method');
    document.getElementById('role-form').querySelector('[name="name"]').disabled = false;
    document.getElementById('role-form-title').textContent = 'Criar Novo Perfil';
}

// Handle form submission
document.getElementById('role-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    // Set active checkbox value
    data.active = form.querySelector('[name="active"]').checked;
    
    const roleId = form.getAttribute('data-role-id');
    const method = form.getAttribute('data-method') || 'POST';
    const url = roleId ? `/roles/${roleId}` : '/roles';
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeRoleFormModal();
            location.reload();
        } else {
            alert(data.message || 'Erro ao salvar perfil');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erro ao salvar perfil');
    });
});

// Close modals on ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeRoleDetailsModal();
        closeRoleFormModal();
    }
});
</script>
@endsection