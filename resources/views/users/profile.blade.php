@extends('layouts.app')

@section('title', 'Meu Perfil - Sistema de Gestão de Leitos')
@section('page-title', 'Meu Perfil')
@section('page-description', 'Visualize e edite suas informações pessoais')

@section('content')
<div class="space-y-8">
    <!-- Profile Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-8 text-white">
        <div class="flex items-center space-x-6">
            <div class="w-24 h-24 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center text-white font-bold text-3xl">
                {{ substr($user->name, 0, 2) }}
            </div>
            <div>
                <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
                <p class="text-blue-100 text-lg">{{ $user->email }}</p>
                <div class="flex items-center space-x-4 mt-3">
                    @if($user->crm)
                        <div class="bg-white/20 px-3 py-1 rounded-full text-sm">
                            <i class="fas fa-user-md mr-2"></i>CRM: {{ $user->crm }}
                        </div>
                    @elseif($user->coren)
                        <div class="bg-white/20 px-3 py-1 rounded-full text-sm">
                            <i class="fas fa-user-nurse mr-2"></i>COREN: {{ $user->coren }}
                        </div>
                    @endif
                    @if($user->phone)
                        <div class="bg-white/20 px-3 py-1 rounded-full text-sm">
                            <i class="fas fa-phone mr-2"></i>{{ $user->phone }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Information -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Basic Information -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
                <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-gray-900">Informações Pessoais</h2>
                        <button onclick="editProfile()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                            <i class="fas fa-edit mr-2"></i>
                            Editar Perfil
                        </button>
                    </div>
                </div>
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Nome Completo</label>
                            <div class="text-lg font-semibold text-gray-900">{{ $user->name }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">E-mail</label>
                            <div class="text-lg font-semibold text-gray-900">{{ $user->email }}</div>
                        </div>
                        @if($user->cpf)
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">CPF</label>
                            <div class="text-lg font-semibold text-gray-900">{{ $user->cpf }}</div>
                        </div>
                        @endif
                        @if($user->phone)
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Telefone</label>
                            <div class="text-lg font-semibold text-gray-900">{{ $user->phone }}</div>
                        </div>
                        @endif
                        @if($user->department)
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Departamento</label>
                            <div class="text-lg font-semibold text-gray-900">{{ $user->department }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Roles and Permissions -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
                <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900">Roles e Permissões</h2>
                </div>
                <div class="p-8">
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-600 mb-3">Suas Roles</label>
                        <div class="flex flex-wrap gap-3">
                            @foreach($user->roles as $role)
                                <div class="flex items-center space-x-3 bg-gray-50 rounded-xl p-4">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl" style="background-color: {{ str_contains($role->badge_color, 'red') ? '#FEE2E2' : (str_contains($role->badge_color, 'blue') ? '#DBEAFE' : (str_contains($role->badge_color, 'green') ? '#D1FAE5' : '#F3F4F6')) }}">
                                        {{ $role->icon }}
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">{{ $role->display_name }}</h3>
                                        <p class="text-sm text-gray-600">{{ $role->description }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if($user->roles->count() > 0)
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-3">Suas Permissões</label>
                            @php
                                $allPermissions = collect();
                                foreach($user->roles as $role) {
                                    $allPermissions = $allPermissions->merge($role->permissions);
                                }
                                $groupedPermissions = $allPermissions->unique('id')->groupBy('category');
                            @endphp
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach($groupedPermissions as $category => $permissions)
                                    <div class="border border-gray-200 rounded-xl p-4">
                                        <h4 class="font-semibold text-gray-900 mb-3 flex items-center">
                                            {{ $permissions->first()->icon }}
                                            <span class="ml-2">{{ ucfirst(str_replace('_', ' ', $category)) }}</span>
                                        </h4>
                                        <ul class="space-y-2">
                                            @foreach($permissions as $permission)
                                                <li class="flex items-center text-sm text-gray-600">
                                                    <i class="fas fa-check text-green-500 w-4 mr-2"></i>
                                                    {{ $permission->display_name }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-8">
            <!-- Unit Information -->
            @if($user->unit)
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Minha Unidade</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-3 mb-4">
                        @php 
                            $unitType = \App\Models\UnitType::where('code', $user->unit->unit_type)->first();
                            $typeColor = $unitType->color ?? '#3B82F6';
                            $typeIcon = $unitType->icon ?? 'fas fa-hospital';
                        @endphp
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white text-lg" style="background-color: {{ $typeColor }}">
                            <i class="{{ $typeIcon }}"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $user->unit->name }}</h4>
                            <p class="text-sm text-gray-600">{{ $user->unit->code }}</p>
                        </div>
                    </div>
                    <div class="space-y-2 text-sm text-gray-600">
                        <p><i class="fas fa-map-marker-alt w-4"></i> {{ $user->unit->city }}, {{ $user->unit->state }}</p>
                        @if($user->unit->phone)
                        <p><i class="fas fa-phone w-4"></i> {{ $user->unit->phone }}</p>
                        @endif
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('dashboard.unit', $user->unit) }}" 
                           class="w-full bg-blue-50 text-blue-700 text-center py-3 rounded-lg font-medium hover:bg-blue-100 transition-colors block">
                            <i class="fas fa-tachometer-alt mr-2"></i>
                            Dashboard da Unidade
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Account Status -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Status da Conta</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Status</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $user->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $user->active ? 'Ativa' : 'Inativa' }}
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Último Login</span>
                        <span class="text-sm text-gray-900">
                            @if($user->last_login)
                                {{ $user->last_login->format('d/m/Y H:i') }}
                            @else
                                Nunca
                            @endif
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Membro desde</span>
                        <span class="text-sm text-gray-900">{{ $user->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Ações Rápidas</h3>
                </div>
                <div class="p-6 space-y-3">
                    <button onclick="changePassword()" 
                            class="w-full bg-yellow-50 text-yellow-700 text-center py-3 rounded-lg font-medium hover:bg-yellow-100 transition-colors">
                        <i class="fas fa-key mr-2"></i>
                        Alterar Senha
                    </button>
                    
                    @if($user->unit)
                    <a href="{{ route('dashboard.unit', $user->unit) }}" 
                       class="w-full bg-blue-50 text-blue-700 text-center py-3 rounded-lg font-medium hover:bg-blue-100 transition-colors block">
                        <i class="fas fa-tachometer-alt mr-2"></i>
                        Meu Dashboard
                    </a>
                    @endif

                    @if($user->hasAnyRole(['super_admin', 'admin']))
                    <a href="{{ route('users.index') }}" 
                       class="w-full bg-purple-50 text-purple-700 text-center py-3 rounded-lg font-medium hover:bg-purple-100 transition-colors block">
                        <i class="fas fa-users mr-2"></i>
                        Gerenciar Usuários
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div id="edit-profile-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-2xl w-full mx-4 max-h-96 overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-900">Editar Perfil</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form method="POST" action="{{ route('users.profile.update') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-2">Nome Completo</label>
                    <input type="text" name="name" id="edit_name" value="{{ $user->name }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           required>
                </div>
                
                <div>
                    <label for="edit_email" class="block text-sm font-medium text-gray-700 mb-2">E-mail</label>
                    <input type="email" name="email" id="edit_email" value="{{ $user->email }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           required>
                </div>
                
                <div>
                    <label for="edit_phone" class="block text-sm font-medium text-gray-700 mb-2">Telefone</label>
                    <input type="text" name="phone" id="edit_phone" value="{{ $user->phone }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>
            
            <div class="flex items-center justify-end space-x-4 mt-8">
                <button type="button" onclick="closeEditModal()" 
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancelar
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Salvar Alterações
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Change Password Modal -->
<div id="change-password-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-900">Alterar Senha</h3>
            <button onclick="closePasswordModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form method="POST" action="{{ route('users.profile.update') }}">
            @csrf
            <div class="space-y-6">
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Senha Atual</label>
                    <input type="password" name="current_password" id="current_password"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           required>
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Nova Senha</label>
                    <input type="password" name="password" id="password"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           required>
                </div>
                
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirmar Nova Senha</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           required>
                </div>
            </div>
            
            <div class="flex items-center justify-end space-x-4 mt-8">
                <button type="button" onclick="closePasswordModal()" 
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancelar
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Alterar Senha
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function editProfile() {
    document.getElementById('edit-profile-modal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('edit-profile-modal').classList.add('hidden');
}

function changePassword() {
    document.getElementById('change-password-modal').classList.remove('hidden');
}

function closePasswordModal() {
    document.getElementById('change-password-modal').classList.add('hidden');
}

// Close modals on escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeEditModal();
        closePasswordModal();
    }
});

// Close modals on background click
document.getElementById('edit-profile-modal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeEditModal();
    }
});

document.getElementById('change-password-modal').addEventListener('click', function(event) {
    if (event.target === this) {
        closePasswordModal();
    }
});
</script>
@endsection