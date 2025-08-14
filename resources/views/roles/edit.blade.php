@extends('layouts.network')

@section('title', 'Editar ' . $role->display_name . ' - Sistema de Gestão de Leitos')
@section('page-title', 'Editar Perfil')
@section('page-description', 'Alterar informações e permissões do perfil ' . $role->display_name)

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-edit"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Editar Perfil: {{ $role->display_name }}</h1>
                    <p class="text-gray-600 mt-1">Altere as informações e permissões do perfil</p>
                </div>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('roles.show', $role) }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-eye mr-2"></i>
                    Visualizar
                </a>
                <a href="{{ route('roles.index') }}" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Voltar à Lista
                </a>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
        <form method="POST" action="{{ route('roles.update', $role) }}" class="p-8">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="pb-6 border-b border-gray-200 mb-8">
                <h3 class="text-xl font-bold text-gray-900 flex items-center mb-6">
                    <i class="fas fa-user-shield text-purple-600 mr-3"></i>
                    Informações Básicas
                </h3>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nome Interno *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('name') border-red-500 @enderror"
                               placeholder="ex: manager_assistant"
                               pattern="[a-z_]+"
                               title="Apenas letras minúsculas e underscore">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-2 text-xs text-gray-500">Apenas letras minúsculas e underscore. Ex: manager_assistant</p>
                    </div>

                    <div>
                        <label for="display_name" class="block text-sm font-medium text-gray-700 mb-2">Nome de Exibição *</label>
                        <input type="text" name="display_name" id="display_name" value="{{ old('display_name', $role->display_name) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('display_name') border-red-500 @enderror"
                               placeholder="ex: Assistente de Gerência">
                        @error('display_name')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Descrição</label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('description') border-red-500 @enderror"
                              placeholder="Descreva as responsabilidades deste perfil...">{{ old('description', $role->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                        <input type="checkbox" name="active" id="active" value="1" {{ old('active', $role->active) ? 'checked' : '' }}
                               class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                        <label for="active" class="ml-3 text-sm text-gray-700">
                            <span class="font-medium">Perfil ativo</span>
                            <span class="block text-xs text-gray-500">Permitir o uso deste perfil no sistema</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Current Permission Summary -->
            <div class="mb-8 p-4 bg-blue-50 rounded-lg border border-blue-200">
                <div class="flex items-center space-x-2 mb-2">
                    <i class="fas fa-info-circle text-blue-600"></i>
                    <h4 class="font-medium text-blue-900">Resumo Atual de Permissões</h4>
                </div>
                <p class="text-blue-800 text-sm">
                    Este perfil possui atualmente <strong>{{ $role->permissions->count() }}</strong> permissões 
                    distribuídas em <strong>{{ $role->permissions->groupBy('category')->count() }}</strong> categorias.
                </p>
            </div>

            <!-- Permissions Selection -->
            <div class="space-y-8">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-key text-indigo-600 mr-3"></i>
                        Permissões
                    </h3>
                    <div class="flex space-x-2">
                        <button type="button" onclick="selectAllPermissions()" 
                                class="px-3 py-2 bg-green-100 text-green-700 rounded-lg text-sm font-medium hover:bg-green-200 transition-colors">
                            <i class="fas fa-check-double mr-1"></i>
                            Selecionar Todas
                        </button>
                        <button type="button" onclick="clearAllPermissions()" 
                                class="px-3 py-2 bg-red-100 text-red-700 rounded-lg text-sm font-medium hover:bg-red-200 transition-colors">
                            <i class="fas fa-times mr-1"></i>
                            Limpar Todas
                        </button>
                    </div>
                </div>

                @php
                    $categoryIcons = [
                        'system' => ['icon' => 'fas fa-cogs', 'color' => 'from-red-500 to-red-600', 'bg' => 'bg-red-50', 'text' => 'text-red-700', 'border' => 'border-red-200', 'name' => 'Sistema'],
                        'user_management' => ['icon' => 'fas fa-users-cog', 'color' => 'from-blue-500 to-blue-600', 'bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200', 'name' => 'Gerenciamento de Usuários'],
                        'patient_management' => ['icon' => 'fas fa-user-injured', 'color' => 'from-green-500 to-green-600', 'bg' => 'bg-green-50', 'text' => 'text-green-700', 'border' => 'border-green-200', 'name' => 'Gerenciamento de Pacientes'],
                        'bed_management' => ['icon' => 'fas fa-bed', 'color' => 'from-purple-500 to-purple-600', 'bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'border' => 'border-purple-200', 'name' => 'Gerenciamento de Leitos'],
                        'reports' => ['icon' => 'fas fa-chart-bar', 'color' => 'from-yellow-500 to-yellow-600', 'bg' => 'bg-yellow-50', 'text' => 'text-yellow-700', 'border' => 'border-yellow-200', 'name' => 'Relatórios'],
                        'alerts' => ['icon' => 'fas fa-exclamation-triangle', 'color' => 'from-orange-500 to-orange-600', 'bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'border' => 'border-orange-200', 'name' => 'Alertas'],
                        'network_management' => ['icon' => 'fas fa-network-wired', 'color' => 'from-indigo-500 to-indigo-600', 'bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'border' => 'border-indigo-200', 'name' => 'Gerenciamento de Redes'],
                        'unit_management' => ['icon' => 'fas fa-hospital', 'color' => 'from-teal-500 to-teal-600', 'bg' => 'bg-teal-50', 'text' => 'text-teal-700', 'border' => 'border-teal-200', 'name' => 'Gerenciamento de Unidades'],
                    ];
                    $rolePermissionIds = $role->permissions->pluck('id')->toArray();
                @endphp

                @foreach($permissions as $category => $categoryPermissions)
                    @php
                        $config = $categoryIcons[$category] ?? ['icon' => 'fas fa-key', 'color' => 'from-gray-500 to-gray-600', 'bg' => 'bg-gray-50', 'text' => 'text-gray-700', 'border' => 'border-gray-200'];
                    @endphp
                    <div class="border-2 {{ $config['border'] }} rounded-xl overflow-hidden">
                        <div class="{{ $config['bg'] }} px-6 py-4 border-b {{ $config['border'] }}">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r {{ $config['color'] }} rounded-lg flex items-center justify-center text-white shadow-md">
                                        <i class="{{ $config['icon'] }}"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold {{ $config['text'] }}">{{ $config['name'] ?? ucfirst(str_replace('_', ' ', $category)) }}</h4>
                                        <p class="text-sm text-gray-600">{{ $categoryPermissions->count() }} permissões disponíveis</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button type="button" onclick="toggleCategoryPermissions('{{ $category }}')" 
                                            class="px-3 py-1 bg-white {{ $config['text'] }} border {{ $config['border'] }} rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
                                        <i class="fas fa-toggle-on mr-1"></i>
                                        Alternar Categoria
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($categoryPermissions as $permission)
                                    <div class="relative">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" id="permission_{{ $permission->id }}"
                                               {{ in_array($permission->id, array_merge(old('permissions', []), $rolePermissionIds)) ? 'checked' : '' }}
                                               class="sr-only peer category-{{ $category }}">
                                        <label for="permission_{{ $permission->id }}" 
                                               class="flex items-start space-x-3 p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 peer-checked:{{ $config['border'] }} peer-checked:{{ $config['bg'] }} transition-all">
                                            <div class="w-8 h-8 rounded-lg bg-gradient-to-r {{ $config['color'] }} flex items-center justify-center text-white text-sm shadow-sm">
                                                <i class="fas fa-key"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h5 class="font-medium text-gray-900">{{ $permission->display_name }}</h5>
                                                <p class="text-sm text-gray-600 mt-1">{{ $permission->description }}</p>
                                                <span class="inline-block mt-2 px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full">
                                                    {{ $permission->name }}
                                                </span>
                                            </div>
                                            <div class="absolute top-3 right-3">
                                                <div class="w-5 h-5 border-2 border-gray-300 rounded peer-checked:{{ $config['border'] }} peer-checked:bg-gradient-to-r peer-checked:{{ $config['color'] }} peer-checked:after:content-['✓'] peer-checked:after:text-white peer-checked:after:text-xs peer-checked:after:flex peer-checked:after:items-center peer-checked:after:justify-center"></div>
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach

                @error('permissions')
                    <p class="mt-4 text-sm text-red-600 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-4 mt-8 pt-8 border-t border-gray-200">
                <a href="{{ route('roles.show', $role) }}" 
                   class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-medium transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Atualizar Perfil
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Auto-generate name from display_name (only if name field is empty or was auto-generated)
document.getElementById('display_name').addEventListener('input', function(e) {
    const displayName = e.target.value;
    const nameInput = document.getElementById('name');
    
    // Only auto-generate if name field appears to be auto-generated or empty
    if (!nameInput.dataset.userModified) {
        const generatedName = displayName
            .toLowerCase()
            .replace(/[^a-z0-9\s]/g, '')
            .replace(/\s+/g, '_')
            .replace(/_{2,}/g, '_')
            .replace(/^_|_$/g, '');
        nameInput.value = generatedName;
    }
});

// Mark name as manually modified when user types in it
document.getElementById('name').addEventListener('input', function(e) {
    e.target.dataset.userModified = 'true';
});

// Select all permissions
function selectAllPermissions() {
    const checkboxes = document.querySelectorAll('input[name="permissions[]"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = true;
    });
    updatePermissionCount();
}

// Clear all permissions
function clearAllPermissions() {
    const checkboxes = document.querySelectorAll('input[name="permissions[]"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    updatePermissionCount();
}

// Toggle category permissions
function toggleCategoryPermissions(category) {
    const checkboxes = document.querySelectorAll(`.category-${category}`);
    const anyChecked = Array.from(checkboxes).some(cb => cb.checked);
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = !anyChecked;
    });
    updatePermissionCount();
}

// Show permission counter
function updatePermissionCount() {
    const selectedPermissions = document.querySelectorAll('input[name="permissions[]"]:checked').length;
    const totalPermissions = document.querySelectorAll('input[name="permissions[]"]').length;
    
    // Update counter display if you want to add it
    console.log(`${selectedPermissions}/${totalPermissions} permissions selected`);
}

// Update counter when permissions change
document.addEventListener('change', function(e) {
    if (e.target.name === 'permissions[]') {
        updatePermissionCount();
    }
});

// Initial count
document.addEventListener('DOMContentLoaded', function() {
    updatePermissionCount();
});
</script>
@endsection