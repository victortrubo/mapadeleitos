@extends('layouts.network')

@section('title', 'Detalhes do Usuário - Sistema de Gestão de Leitos')
@section('page-title', 'Detalhes do Usuário')
@section('page-description', 'Informações completas do usuário')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                    {{ substr($user->name, 0, 2) }}
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                    <p class="text-gray-600 mt-1">{{ $user->email }}</p>
                    <div class="flex items-center mt-2 space-x-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $user->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            <div class="w-2 h-2 rounded-full {{ $user->active ? 'bg-green-400' : 'bg-red-400' }} mr-2"></div>
                            {{ $user->active ? 'Ativo' : 'Inativo' }}
                        </span>
                        @if($user->unit)
                            <span class="text-sm text-gray-600">
                                <i class="fas fa-hospital mr-1"></i>
                                {{ $user->unit->name }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex space-x-4">
                @can('users.edit')
                    <a href="{{ route('users.edit', $user) }}" 
                       class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        <i class="fas fa-edit mr-2"></i>
                        Editar Usuário
                    </a>
                @endcan
                <a href="{{ route('users.index') }}" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Voltar à Lista
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Information -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Personal Information -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8">
                <div class="pb-4 border-b border-gray-200 mb-6">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-user text-blue-600 mr-3"></i>
                        Informações Pessoais
                    </h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-500">Nome Completo</label>
                        <p class="text-gray-900 font-semibold text-lg">{{ $user->name }}</p>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-500">E-mail</label>
                        <p class="text-gray-900 flex items-center">
                            <i class="fas fa-envelope text-gray-400 mr-2"></i>
                            {{ $user->email }}
                        </p>
                    </div>

                    @if($user->cpf)
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-500">CPF</label>
                            <p class="text-gray-900 flex items-center">
                                <i class="fas fa-id-card text-gray-400 mr-2"></i>
                                {{ $user->cpf }}
                            </p>
                        </div>
                    @endif

                    @if($user->phone)
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-500">Telefone</label>
                            <p class="text-gray-900 flex items-center">
                                <i class="fas fa-phone text-gray-400 mr-2"></i>
                                {{ $user->phone }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Professional Information -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8">
                <div class="pb-4 border-b border-gray-200 mb-6">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-user-md text-green-600 mr-3"></i>
                        Informações Profissionais
                    </h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($user->unit)
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-500">Unidade</label>
                            <p class="text-gray-900 flex items-center">
                                <i class="fas fa-hospital text-gray-400 mr-2"></i>
                                {{ $user->unit->name }} ({{ $user->unit->code }})
                            </p>
                        </div>
                    @endif

                    @if($user->department)
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-500">Departamento</label>
                            <p class="text-gray-900 flex items-center">
                                <i class="fas fa-building text-gray-400 mr-2"></i>
                                {{ $user->department }}
                            </p>
                        </div>
                    @endif

                    @if($user->crm)
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-500">CRM</label>
                            <p class="text-gray-900 flex items-center">
                                <i class="fas fa-user-md text-gray-400 mr-2"></i>
                                {{ $user->crm }}
                            </p>
                        </div>
                    @endif

                    @if($user->coren)
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-500">COREN</label>
                            <p class="text-gray-900 flex items-center">
                                <i class="fas fa-user-nurse text-gray-400 mr-2"></i>
                                {{ $user->coren }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Access Information -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8">
                <div class="pb-4 border-b border-gray-200 mb-6">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-clock text-purple-600 mr-3"></i>
                        Informações de Acesso
                    </h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-500">Data de Cadastro</label>
                        <p class="text-gray-900 flex items-center">
                            <i class="fas fa-calendar-plus text-gray-400 mr-2"></i>
                            {{ $user->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-500">Última Atualização</label>
                        <p class="text-gray-900 flex items-center">
                            <i class="fas fa-edit text-gray-400 mr-2"></i>
                            {{ $user->updated_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-500">Último Login</label>
                        <p class="text-gray-900 flex items-center">
                            <i class="fas fa-sign-in-alt text-gray-400 mr-2"></i>
                            {{ $user->last_login ? $user->last_login->format('d/m/Y H:i') : 'Nunca' }}
                        </p>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-500">E-mail Verificado</label>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $user->email_verified_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            <i class="fas {{ $user->email_verified_at ? 'fa-check-circle' : 'fa-exclamation-triangle' }} mr-2"></i>
                            {{ $user->email_verified_at ? 'Verificado' : 'Pendente' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Roles and Permissions -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8">
                <div class="pb-4 border-b border-gray-200 mb-6">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-user-shield text-red-600 mr-3"></i>
                        Permissões e Acessos
                    </h3>
                </div>
                
                <div class="space-y-6">
                    @foreach($user->roles as $role)
                        <div class="border-2 border-gray-200 rounded-xl p-6 hover:border-blue-300 transition-colors">
                            <div class="flex items-start space-x-4 mb-4">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl" 
                                     style="background-color: {{ str_contains($role->badge_color, 'red') ? '#FEE2E2' : (str_contains($role->badge_color, 'blue') ? '#DBEAFE' : (str_contains($role->badge_color, 'green') ? '#D1FAE5' : (str_contains($role->badge_color, 'purple') ? '#F3E8FF' : '#F3F4F6'))) }}">
                                    {{ $role->icon }}
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <h4 class="text-lg font-bold text-gray-900">{{ $role->display_name }}</h4>
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                                            {{ $role->permissions->count() }} permissões
                                        </span>
                                    </div>
                                    <p class="text-gray-600 mt-1">{{ $role->description }}</p>
                                </div>
                            </div>
                            
                            @if($role->permissions->count() > 0)
                                <div class="mt-6 pt-6 border-t border-gray-200">
                                    <h5 class="text-sm font-semibold text-gray-700 mb-4 flex items-center">
                                        <i class="fas fa-key text-gray-400 mr-2"></i>
                                        Permissões Incluídas:
                                    </h5>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach($role->permissions->groupBy('category') as $category => $permissions)
                                            <div class="bg-gray-50 rounded-lg p-4">
                                                <h6 class="text-sm font-semibold text-gray-800 uppercase tracking-wide mb-3 flex items-center">
                                                    <i class="fas fa-folder text-gray-500 mr-2"></i>
                                                    {{ ucfirst(str_replace('_', ' ', $category)) }}
                                                </h6>
                                                <div class="space-y-2">
                                                    @foreach($permissions as $permission)
                                                        <div class="flex items-center space-x-2 text-sm">
                                                            <span class="text-green-600">{{ $permission->icon ?? '✓' }}</span>
                                                            <span class="text-gray-700">{{ $permission->display_name }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach

                    @if($user->roles->count() === 0)
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-user-slash text-gray-400 text-2xl"></i>
                            </div>
                            <p class="text-gray-500 font-medium">Nenhuma permissão atribuída</p>
                            <p class="text-gray-400 text-sm mt-1">Este usuário não possui permissões de acesso</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-8">
            <!-- User Statistics -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                <h3 class="text-lg font-semibold mb-6 flex items-center">
                    <i class="fas fa-chart-bar text-indigo-600 mr-2"></i>
                    Resumo de Atividade
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-shield-alt text-white text-sm"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Total de Permissões</span>
                        </div>
                        <span class="text-lg font-bold text-blue-600">{{ $user->getAllPermissions()->count() }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-users-cog text-white text-sm"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Permissões Atribuídas</span>
                        </div>
                        <span class="text-lg font-bold text-purple-600">{{ $user->roles->count() }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-white text-sm"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Conta Desde</span>
                        </div>
                        <span class="text-sm font-semibold text-green-600">{{ $user->created_at->diffForHumans() }}</span>
                    </div>
                    
                    @if($user->last_login)
                        <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-yellow-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-sign-in-alt text-white text-sm"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Último Acesso</span>
                            </div>
                            <span class="text-sm font-semibold text-yellow-600">{{ $user->last_login->diffForHumans() }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Role Summary -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                <h3 class="text-lg font-semibold mb-6 flex items-center">
                    <i class="fas fa-user-tag text-green-600 mr-2"></i>
                    Resumo de Permissões
                </h3>
                <div class="space-y-3">
                    @forelse($user->roles as $role)
                        <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-lg" 
                                 style="background-color: {{ str_contains($role->badge_color, 'red') ? '#FEE2E2' : (str_contains($role->badge_color, 'blue') ? '#DBEAFE' : (str_contains($role->badge_color, 'green') ? '#D1FAE5' : (str_contains($role->badge_color, 'purple') ? '#F3E8FF' : '#F3F4F6'))) }}">
                                {{ $role->icon }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-900 truncate">{{ $role->display_name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $role->permissions->count() }} permissões</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="fas fa-user-slash text-gray-300 text-2xl mb-2"></i>
                            <p class="text-gray-500 text-sm">Nenhuma permissão atribuída</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Quick Actions -->
            @can('users.edit')
                @if($user->id !== auth()->id())
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold mb-6 flex items-center">
                            <i class="fas fa-bolt text-yellow-600 mr-2"></i>
                            Ações Rápidas
                        </h3>
                        <div class="space-y-3">
                            <button onclick="resetPassword({{ $user->id }})" 
                                    class="w-full bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 flex items-center justify-center space-x-2 shadow-md hover:shadow-lg">
                                <i class="fas fa-key"></i>
                                <span>Redefinir Senha</span>
                            </button>
                            
                            <button onclick="toggleUserStatus({{ $user->id }})" 
                                    class="w-full {{ $user->active ? 'bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700' : 'bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700' }} text-white px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 flex items-center justify-center space-x-2 shadow-md hover:shadow-lg">
                                <i class="fas {{ $user->active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                <span>{{ $user->active ? 'Desativar' : 'Ativar' }} Usuário</span>
                            </button>
                            
                            @can('users.delete')
                                <form method="POST" action="{{ route('users.destroy', $user) }}" 
                                      onsubmit="return confirm('ATENÇÃO: Esta ação é irreversível!\n\nTem certeza que deseja excluir este usuário e todos os seus dados?\n\nEsta ação não pode ser desfeita!')"
                                      class="w-full">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 flex items-center justify-center space-x-2 shadow-md hover:shadow-lg">
                                        <i class="fas fa-trash-alt"></i>
                                        <span>Excluir Usuário</span>
                                    </button>
                                </form>
                            @endcan
                        </div>
                        
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <p class="text-xs text-gray-500 text-center">
                                <i class="fas fa-info-circle mr-1"></i>
                                Estas ações só podem ser realizadas por administradores
                            </p>
                        </div>
                    </div>
                @else
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-user-shield text-blue-600 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Seu Perfil</h3>
                            <p class="text-gray-600 text-sm mb-4">Este é o seu próprio perfil de usuário</p>
                            <a href="{{ route('users.profile') }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                                <i class="fas fa-edit mr-2"></i>
                                Editar Meu Perfil
                            </a>
                        </div>
                    </div>
                @endif
            @endcan
        </div>
    </div>
</div>

<script>
// Reset password function
function resetPassword(userId) {
    if (confirm('Tem certeza que deseja redefinir a senha deste usuário? Uma nova senha temporária será gerada.')) {
        fetch(`/api/users/${userId}/reset-password`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`Senha redefinida com sucesso!\n\nNova senha temporária: ${data.temporary_password}\n\nIMPORTANTE: Anote esta senha e entregue ao usuário. Ele deve alterá-la no primeiro login.`);
            } else {
                alert(data.error || 'Erro ao redefinir senha');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro ao redefinir senha');
        });
    }
}

// Toggle user status function
function toggleUserStatus(userId) {
    const user = {{ Js::from($user) }};
    const action = user.active ? 'desativar' : 'ativar';
    
    if (confirm(`Tem certeza que deseja ${action} este usuário?`)) {
        fetch(`/users/${userId}/toggle-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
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
</script>
@endsection