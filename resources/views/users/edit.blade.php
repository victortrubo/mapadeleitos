@extends('layouts.network')

@section('title', 'Editar Usuário - Sistema de Gestão de Leitos')
@section('page-title', 'Editar Usuário')
@section('page-description', 'Atualize as informações do usuário')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Editar Usuário</h1>
                <p class="text-gray-600 mt-1">Atualize as informações de {{ $user->name }}</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('users.show', $user) }}" 
                   class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-eye mr-2"></i>
                    Ver Detalhes
                </a>
                <a href="{{ route('users.index') }}" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Voltar à Lista
                </a>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
        <form method="POST" action="{{ route('users.update', $user) }}" class="p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Personal Information -->
                <div class="space-y-6">
                    <div class="pb-4 border-b border-gray-200">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-user text-blue-600 mr-3"></i>
                            Informações Pessoais
                        </h3>
                    </div>
                    
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nome Completo *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                               placeholder="Digite o nome completo">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">E-mail *</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror"
                               placeholder="usuario@exemplo.com">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="cpf" class="block text-sm font-medium text-gray-700 mb-2">CPF *</label>
                        <input type="text" name="cpf" id="cpf" value="{{ old('cpf', $user->cpf) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('cpf') border-red-500 @enderror"
                               placeholder="000.000.000-00" maxlength="14">
                        @error('cpf')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Telefone</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="(11) 99999-9999" maxlength="15">
                    </div>
                </div>

                <!-- Professional Information -->
                <div class="space-y-6">
                    <div class="pb-4 border-b border-gray-200">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-user-md text-green-600 mr-3"></i>
                            Informações Profissionais
                        </h3>
                    </div>

                    <div>
                        <label for="unit_id" class="block text-sm font-medium text-gray-700 mb-2">Unidade *</label>
                        <select name="unit_id" id="unit_id" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('unit_id') border-red-500 @enderror">
                            <option value="">Selecione uma unidade</option>
                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}" {{ old('unit_id', $user->unit_id) == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->name }} ({{ $unit->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('unit_id')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="crm" class="block text-sm font-medium text-gray-700 mb-2">CRM (Médicos)</label>
                        <input type="text" name="crm" id="crm" value="{{ old('crm', $user->crm) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('crm') border-red-500 @enderror"
                               placeholder="12345-SP">
                        @error('crm')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="coren" class="block text-sm font-medium text-gray-700 mb-2">COREN (Enfermeiros)</label>
                        <input type="text" name="coren" id="coren" value="{{ old('coren', $user->coren) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('coren') border-red-500 @enderror"
                               placeholder="123456-SP">
                        @error('coren')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-700 mb-2">Departamento</label>
                        <select name="department" id="department" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Selecione um departamento</option>
                            <option value="Administração" {{ old('department', $user->department) == 'Administração' ? 'selected' : '' }}>Administração</option>
                            <option value="Emergência" {{ old('department', $user->department) == 'Emergência' ? 'selected' : '' }}>Emergência</option>
                            <option value="UTI" {{ old('department', $user->department) == 'UTI' ? 'selected' : '' }}>UTI</option>
                            <option value="Cardiologia" {{ old('department', $user->department) == 'Cardiologia' ? 'selected' : '' }}>Cardiologia</option>
                            <option value="Neurologia" {{ old('department', $user->department) == 'Neurologia' ? 'selected' : '' }}>Neurologia</option>
                            <option value="Pediatria" {{ old('department', $user->department) == 'Pediatria' ? 'selected' : '' }}>Pediatria</option>
                            <option value="Cirurgia" {{ old('department', $user->department) == 'Cirurgia' ? 'selected' : '' }}>Cirurgia</option>
                            <option value="Recepção" {{ old('department', $user->department) == 'Recepção' ? 'selected' : '' }}>Recepção</option>
                            <option value="Enfermagem" {{ old('department', $user->department) == 'Enfermagem' ? 'selected' : '' }}>Enfermagem</option>
                            <option value="Farmácia" {{ old('department', $user->department) == 'Farmácia' ? 'selected' : '' }}>Farmácia</option>
                            <option value="Laboratório" {{ old('department', $user->department) == 'Laboratório' ? 'selected' : '' }}>Laboratório</option>
                            <option value="Radiologia" {{ old('department', $user->department) == 'Radiologia' ? 'selected' : '' }}>Radiologia</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                            <input type="checkbox" name="active" id="active" value="1" {{ old('active', $user->active) ? 'checked' : '' }}
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="active" class="ml-3 text-sm text-gray-700">
                                <span class="font-medium">Usuário ativo</span>
                                <span class="block text-xs text-gray-500">Permitir que o usuário acesse o sistema</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Change Password Section -->
            <div class="mt-8 pt-8 border-t border-gray-200">
                <div class="pb-4 border-b border-gray-200 mb-6">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-lock text-red-600 mr-3"></i>
                        Alterar Senha
                    </h3>
                    <p class="text-sm text-gray-600 mt-1">Deixe em branco para manter a senha atual</p>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Nova Senha</label>
                        <input type="password" name="password" id="password"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password') border-red-500 @enderror"
                               placeholder="Mínimo 8 caracteres">
                        @error('password')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-2 text-xs text-gray-500">A senha deve ter pelo menos 8 caracteres</p>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirmar Nova Senha</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Digite a senha novamente">
                    </div>
                </div>
            </div>

            <!-- Roles -->
            <div class="mt-8 pt-8 border-t border-gray-200">
                <div class="pb-4 border-b border-gray-200 mb-6">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-user-shield text-purple-600 mr-3"></i>
                        Permissões de Acesso *
                    </h3>
                    <p class="text-sm text-gray-600 mt-1">Selecione pelo menos uma permissão para o usuário</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($roles as $role)
                        <div class="relative">
                            <input type="checkbox" name="roles[]" value="{{ $role->id }}" id="role_{{ $role->id }}"
                                   {{ in_array($role->id, old('roles', $user->roles->pluck('id')->toArray())) ? 'checked' : '' }}
                                   class="sr-only peer">
                            <label for="role_{{ $role->id }}" 
                                   class="flex items-start space-x-4 p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl" 
                                     style="background-color: {{ str_contains($role->badge_color, 'red') ? '#FEE2E2' : (str_contains($role->badge_color, 'blue') ? '#DBEAFE' : (str_contains($role->badge_color, 'green') ? '#D1FAE5' : (str_contains($role->badge_color, 'purple') ? '#F3E8FF' : '#F3F4F6'))) }}">
                                    {{ $role->icon }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-gray-900">{{ $role->display_name }}</h4>
                                    <p class="text-sm text-gray-600 mt-1">{{ $role->description }}</p>
                                </div>
                                <div class="absolute top-3 right-3">
                                    <div class="w-5 h-5 border-2 border-gray-300 rounded peer-checked:border-blue-500 peer-checked:bg-blue-500 peer-checked:after:content-['✓'] peer-checked:after:text-white peer-checked:after:text-xs peer-checked:after:flex peer-checked:after:items-center peer-checked:after:justify-center"></div>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>
                
                @error('roles')
                    <p class="mt-4 text-sm text-red-600 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-4 mt-8 pt-8 border-t border-gray-200">
                <a href="{{ route('users.show', $user) }}" 
                   class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Salvar Alterações
                </button>
            </div>
        </form>
    </div>

</div>
</div>

<script>
// CPF mask
document.getElementById('cpf').addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, '');
    let formattedValue = value.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
    if (value.length <= 11) {
        e.target.value = formattedValue;
    }
});

// Phone mask
document.getElementById('phone').addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, '');
    let formattedValue = value;
    
    if (value.length <= 10) {
        formattedValue = value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
    } else {
        formattedValue = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
    }
    
    e.target.value = formattedValue;
});

// Password confirmation validation
document.getElementById('password_confirmation').addEventListener('input', function(e) {
    const password = document.getElementById('password').value;
    const confirmation = e.target.value;
    
    if (confirmation && password !== confirmation) {
        e.target.classList.add('border-red-500');
    } else {
        e.target.classList.remove('border-red-500');
    }
});
</script>
@endsection