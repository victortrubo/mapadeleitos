@extends('layouts.network')

@section('title', 'Gerenciar Usuários - Sistema de Gestão de Leitos')
@section('page-title', 'Gerenciar Usuários')
@section('page-description', 'Visualizar e gerenciar todos os usuários do sistema')

@section('content')
<div class="space-y-6">
    <!-- Header with Actions -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Usuários</h1>
                <p class="text-gray-600 mt-1">{{ $users->total() }} usuários encontrados</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('users.create') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Novo Usuário
                </a>
                <a href="{{ route('roles.index') }}" 
                   class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-user-shield mr-2"></i>
                    Gerenciar Permissões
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
        <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                    Buscar
                </label>
                <input type="text" name="search" id="search" 
                       value="{{ request('search') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Nome, email ou CPF">
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                    Permissão
                </label>
                <select name="role" id="role" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todas as permissões</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>
                            {{ $role->display_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="unit_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Unidade
                </label>
                <select name="unit_id" id="unit_id" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todas as unidades</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}" {{ request('unit_id') == $unit->id ? 'selected' : '' }}>
                            {{ $unit->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="department" class="block text-sm font-medium text-gray-700 mb-2">
                    Departamento
                </label>
                <select name="department" id="department" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todos os departamentos</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>
                            {{ $dept }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                    Status
                </label>
                <select name="status" id="status" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todos</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Ativos</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inativos</option>
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button onclick="clearFilters()" type="button"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Limpar
                </button>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Users List -->
    @if($users->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Usuário
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Unidade
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Permissões
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Departamento
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Último Login
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Ações
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($users as $user)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                        {{ substr($user->name, 0, 2) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                        @if($user->crm)
                                            <div class="text-xs text-blue-600">CRM: {{ $user->crm }}</div>
                                        @elseif($user->coren)
                                            <div class="text-xs text-green-600">COREN: {{ $user->coren }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($user->unit)
                                    <div class="text-sm text-gray-900">{{ $user->unit->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $user->unit->code }}</div>
                                @else
                                    <span class="text-sm text-gray-400">Não definida</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($user->roles as $role)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $role->badge_color }}">
                                            {{ $role->icon }} {{ $role->display_name }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $user->department ?: 'Não definido' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 rounded-full mr-2 {{ $user->active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                                    <span class="text-sm font-medium {{ $user->active ? 'text-green-700' : 'text-red-700' }}">
                                        {{ $user->active ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($user->last_login)
                                    {{ $user->last_login->format('d/m/Y H:i') }}
                                @else
                                    Nunca
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('users.show', $user) }}" 
                                       class="text-gray-600 hover:text-gray-900 transition-colors"
                                       title="Ver detalhes">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('users.edit', $user) }}" 
                                       class="text-blue-600 hover:text-blue-900 transition-colors"
                                       title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if(auth()->user()->hasAnyRole(['super_admin', 'admin']))
                                        <button onclick="toggleUserStatus({{ $user->id }}, {{ $user->active ? 'false' : 'true' }})"
                                                class="text-{{ $user->active ? 'red' : 'green' }}-600 hover:text-{{ $user->active ? 'red' : 'green' }}-900 transition-colors"
                                                title="{{ $user->active ? 'Desativar' : 'Ativar' }}">
                                            <i class="fas fa-{{ $user->active ? 'ban' : 'check-circle' }}"></i>
                                        </button>
                                    @endif
                                    
                                    @can('users.delete')
                                        @if(!$user->active && $user->id !== auth()->id())
                                            <button onclick="deleteUser({{ $user->id }}, '{{ $user->name }}')"
                                                    class="text-red-600 hover:text-red-900 transition-colors ml-2"
                                                    title="Excluir usuário inativo">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            {{ $users->links() }}
        </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-users text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Nenhum usuário encontrado</h3>
            <p class="text-gray-600 mb-6">
                @if(request()->anyFilled(['search', 'role', 'unit_id', 'department', 'status']))
                    Nenhum usuário corresponde aos filtros aplicados.
                @else
                    Ainda não há usuários cadastrados no sistema.
                @endif
            </p>
            <a href="{{ route('users.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors inline-flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Criar Primeiro Usuário
            </a>
        </div>
    @endif
</div>

<script>
function clearFilters() {
    // Clear all form inputs
    document.getElementById('search').value = '';
    document.getElementById('role').selectedIndex = 0;
    document.getElementById('unit_id').selectedIndex = 0;
    document.getElementById('department').selectedIndex = 0;
    document.getElementById('status').selectedIndex = 0;
    
    // Submit the form to clear filters
    document.querySelector('form').submit();
}

function toggleUserStatus(userId, newStatus) {
    if (confirm('Tem certeza que deseja alterar o status deste usuário?')) {
        fetch(`/users/${userId}/toggle-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.error || 'Erro ao alterar status do usuário');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro ao alterar status do usuário');
        });
    }
}

function deleteUser(userId, userName) {
    if (confirm(`ATENÇÃO: Esta ação é irreversível!\n\nTem certeza que deseja excluir o usuário "${userName}"?\n\nEsta ação não pode ser desfeita!`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/users/${userId}`;
        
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
</script>
@endsection