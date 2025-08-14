@extends('layouts.app')

@section('title', 'Meu Perfil')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900">Meu Perfil</h2>
        <p class="text-gray-600 mt-1">Gerencie suas informações pessoais e preferências</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Info -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Informações Pessoais</h3>
                
                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nome Completo</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Departamento</label>
                            <input type="text" value="{{ $user->department }}" readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
                        </div>
                    </div>

                    <hr class="my-6">

                    <h4 class="text-md font-semibold mb-4">Alterar Senha</h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Senha Atual</label>
                            <input type="password" name="current_password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md @error('current_password') border-red-500 @enderror">
                            @error('current_password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nova Senha</label>
                            <input type="password" name="password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md @error('password') border-red-500 @enderror">
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar Nova Senha</label>
                            <input type="password" name="password_confirmation" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                            Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- User Info -->
        <div class="space-y-6">
            <!-- User Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="text-center">
                    <div class="mx-auto h-20 w-20 rounded-full bg-gray-300 flex items-center justify-center mb-4">
                        <span class="text-gray-700 font-bold text-xl">{{ substr($user->name, 0, 2) }}</span>
                    </div>
                    <h3 class="text-lg font-semibold">{{ $user->name }}</h3>
                    <p class="text-gray-600">{{ $user->email }}</p>
                    @if($user->cpf)
                        <p class="text-sm text-gray-500">CPF: {{ $user->cpf }}</p>
                    @endif
                    @if($user->crm)
                        <p class="text-sm text-gray-500">CRM: {{ $user->crm }}</p>
                    @elseif($user->coren)
                        <p class="text-sm text-gray-500">COREN: {{ $user->coren }}</p>
                    @endif
                </div>
            </div>

            <!-- Roles -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Perfis de Acesso</h3>
                <div class="space-y-2">
                    @foreach($user->roles as $role)
                        <div class="flex items-center space-x-2">
                            <span class="text-lg">{{ $role->icon }}</span>
                            <div>
                                <p class="font-medium">{{ $role->display_name }}</p>
                                <p class="text-sm text-gray-600">{{ $role->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Login Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Informações de Acesso</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="text-green-600 font-medium">Ativo</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Último login:</span>
                        <span>{{ $user->last_login ? $user->last_login->format('d/m/Y H:i') : 'Nunca' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Cadastrado em:</span>
                        <span>{{ $user->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection