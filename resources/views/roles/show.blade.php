@extends('layouts.network')

@section('title', $role->display_name . ' - Detalhes do Perfil')
@section('page-title', 'Detalhes do Perfil')
@section('page-description', 'Informações completas e permissões do perfil ' . $role->display_name)

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-user-shield text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $role->display_name }}</h1>
                    <p class="text-gray-600 mt-1">{{ $role->description ?? 'Nenhuma descrição disponível' }}</p>
                    <div class="flex items-center space-x-4 mt-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            {{ $role->name }}
                        </span>
                        <div class="flex items-center space-x-1">
                            <div class="w-2 h-2 rounded-full {{ $role->active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                            <span class="text-xs {{ $role->active ? 'text-green-600' : 'text-red-600' }}">
                                {{ $role->active ? 'Ativa' : 'Inativa' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('roles.edit', $role) }}" 
                   class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-edit mr-2"></i>
                    Editar Perfil
                </a>
                <a href="{{ route('roles.duplicate', $role) }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-copy mr-2"></i>
                    Duplicar
                </a>
                <a href="{{ route('roles.index') }}" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Voltar à Lista
                </a>
            </div>
        </div>
    </div>

    <!-- Role Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-key text-purple-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">{{ $role->permissions->count() }}</div>
                    <div class="text-sm text-gray-600">{{ $role->permissions->count() == 1 ? 'Permissão' : 'Permissões' }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</div>
                    <div class="text-sm text-gray-600">{{ $totalUsers == 1 ? 'Usuário' : 'Usuários' }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-tags text-green-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">{{ $permissionsByCategory->count() }}</div>
                    <div class="text-sm text-gray-600">{{ $permissionsByCategory->count() == 1 ? 'Categoria' : 'Categorias' }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-{{ $role->active ? 'green' : 'red' }}-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-{{ $role->active ? 'check-circle' : 'times-circle' }} text-{{ $role->active ? 'green' : 'red' }}-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">{{ $role->active ? 'Ativa' : 'Inativa' }}</div>
                    <div class="text-sm text-gray-600">Status do Perfil</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Permissions by Category -->
    @if($permissionsByCategory->count() > 0)
        @php
            $categoryIcons = [
                'system' => ['icon' => 'fas fa-cogs', 'color' => 'from-red-500 to-red-600', 'bg' => 'bg-red-50', 'text' => 'text-red-700', 'name' => 'Sistema'],
                'user_management' => ['icon' => 'fas fa-users-cog', 'color' => 'from-blue-500 to-blue-600', 'bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'name' => 'Gerenciamento de Usuários'],
                'patient_management' => ['icon' => 'fas fa-user-injured', 'color' => 'from-green-500 to-green-600', 'bg' => 'bg-green-50', 'text' => 'text-green-700', 'name' => 'Gerenciamento de Pacientes'],
                'bed_management' => ['icon' => 'fas fa-bed', 'color' => 'from-purple-500 to-purple-600', 'bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'name' => 'Gerenciamento de Leitos'],
                'reports' => ['icon' => 'fas fa-chart-bar', 'color' => 'from-yellow-500 to-yellow-600', 'bg' => 'bg-yellow-50', 'text' => 'text-yellow-700', 'name' => 'Relatórios'],
                'alerts' => ['icon' => 'fas fa-exclamation-triangle', 'color' => 'from-orange-500 to-orange-600', 'bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'name' => 'Alertas'],
                'network_management' => ['icon' => 'fas fa-network-wired', 'color' => 'from-indigo-500 to-indigo-600', 'bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'name' => 'Gerenciamento de Redes'],
                'unit_management' => ['icon' => 'fas fa-hospital', 'color' => 'from-teal-500 to-teal-600', 'bg' => 'bg-teal-50', 'text' => 'text-teal-700', 'name' => 'Gerenciamento de Unidades'],
            ];
        @endphp

        <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-key text-purple-600 mr-3"></i>
                    Permissões do Perfil
                </h2>
                <p class="text-gray-600 mt-1">{{ $role->permissions->count() }} permissões organizadas por categoria</p>
            </div>

            <div class="p-6 space-y-6">
                @foreach($permissionsByCategory as $category => $categoryPermissions)
                    @php
                        $config = $categoryIcons[$category] ?? ['icon' => 'fas fa-key', 'color' => 'from-gray-500 to-gray-600', 'bg' => 'bg-gray-50', 'text' => 'text-gray-700'];
                    @endphp
                    
                    <div class="border-2 border-gray-200 rounded-xl overflow-hidden">
                        <div class="{{ $config['bg'] }} px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-r {{ $config['color'] }} rounded-lg flex items-center justify-center text-white shadow-md">
                                    <i class="{{ $config['icon'] }}"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold {{ $config['text'] }}">{{ $config['name'] ?? ucfirst(str_replace('_', ' ', $category)) }}</h3>
                                    <p class="text-sm text-gray-600">{{ $categoryPermissions->count() }} {{ $categoryPermissions->count() == 1 ? 'permissão' : 'permissões' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($categoryPermissions as $permission)
                                    <div class="flex items-start space-x-3 p-4 border border-gray-200 rounded-lg bg-gray-50">
                                        <div class="w-8 h-8 rounded-lg bg-gradient-to-r {{ $config['color'] }} flex items-center justify-center text-white text-sm shadow-sm">
                                            <i class="fas fa-key"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-medium text-gray-900">{{ $permission->display_name }}</h4>
                                            <p class="text-sm text-gray-600 mt-1">{{ $permission->description }}</p>
                                            <span class="inline-block mt-2 px-2 py-1 bg-white text-gray-700 text-xs rounded-full border">
                                                {{ $permission->name }}
                                            </span>
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-check-circle text-green-500"></i>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Users with this Role -->
    @if($role->users->count() > 0)
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-users text-blue-600 mr-3"></i>
                            Usuários com este Perfil
                        </h2>
                        <p class="text-gray-600 mt-1">{{ $totalUsers }} {{ $totalUsers == 1 ? 'usuário possui' : 'usuários possuem' }} este perfil</p>
                    </div>
                    @if($totalUsers > 10)
                        <a href="{{ route('users.index', ['role' => $role->name]) }}" 
                           class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                            Ver todos os {{ $totalUsers }} usuários →
                        </a>
                    @endif
                </div>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($role->users->take(9) as $user)
                        <div class="flex items-center space-x-3 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-medium">
                                {{ substr($user->name, 0, 1) }}{{ substr(explode(' ', $user->name)[1] ?? '', 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-medium text-gray-900 truncate">{{ $user->name }}</h4>
                                <p class="text-sm text-gray-600 truncate">{{ $user->email }}</p>
                                @if($user->department)
                                    <p class="text-xs text-gray-500">{{ $user->department }}</p>
                                @endif
                            </div>
                            <div class="flex items-center space-x-1">
                                <div class="w-2 h-2 rounded-full {{ $user->active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                                <span class="text-xs {{ $user->active ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $user->active ? 'Ativo' : 'Inativo' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        <!-- No Users State -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-users text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Nenhum usuário com este perfil</h3>
            <p class="text-gray-600 mb-6">Este perfil ainda não foi atribuído a nenhum usuário do sistema.</p>
            <a href="{{ route('users.index') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors inline-flex items-center">
                <i class="fas fa-user-plus mr-2"></i>
                Gerenciar Usuários
            </a>
        </div>
    @endif
</div>
@endsection