@extends('layouts.app')

@section('title', 'Editar Paciente')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Editar Paciente</h2>
        <a href="{{ route('patients.index') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Voltar
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($patient->status === 'obito')
        <div class="mb-6 bg-gray-100 border border-gray-300 text-gray-700 px-4 py-3 rounded">
            <div class="flex items-center">
                <i class="fas fa-ban text-gray-600 mr-2"></i>
                <span class="font-medium">Este paciente possui status de óbito e não pode ter seus dados alterados.</span>
            </div>
        </div>
        <div class="text-center py-8">
            <a href="{{ route('patients.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-md">
                <i class="fas fa-arrow-left mr-2"></i>
                Voltar para Lista de Pacientes
            </a>
        </div>
    @else
        <form method="POST" action="{{ route('patients.update', $patient) }}">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Coluna 1: Dados Pessoais -->
            <div class="space-y-4">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-2">Dados Pessoais</h3>
                
                <!-- Nome -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-user text-blue-600 mr-1"></i>
                        Nome Completo *
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $patient->name) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- CPF -->
                <div>
                    <label for="cpf" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-id-card text-green-600 mr-1"></i>
                        CPF *
                    </label>
                    <input type="text" id="cpf" name="cpf" value="{{ old('cpf', $patient->formatted_cpf) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="000.000.000-00" maxlength="14">
                </div>

                <!-- Sexo -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-venus-mars text-purple-600 mr-1"></i>
                        Sexo *
                    </label>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" name="gender" value="masculino" 
                                   {{ old('gender', $patient->gender) == 'masculino' ? 'checked' : '' }}
                                   class="mr-2 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm">Masculino</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="gender" value="feminino" 
                                   {{ old('gender', $patient->gender) == 'feminino' ? 'checked' : '' }}
                                   class="mr-2 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm">Feminino</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="gender" value="outro" 
                                   {{ old('gender', $patient->gender) == 'outro' ? 'checked' : '' }}
                                   class="mr-2 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm">Outro</span>
                        </label>
                    </div>
                </div>

                <!-- Data de Nascimento -->
                <div>
                    <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-birthday-cake text-pink-600 mr-1"></i>
                        Data de Nascimento *
                    </label>
                    <input type="date" id="birth_date" name="birth_date" 
                           value="{{ old('birth_date', $patient->birth_date?->format('Y-m-d')) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Telefone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-phone text-blue-600 mr-1"></i>
                        Telefone
                    </label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $patient->phone) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="(00) 00000-0000">
                </div>

                <!-- Endereço -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-map-marker-alt text-red-600 mr-1"></i>
                        Endereço
                    </label>
                    <textarea id="address" name="address" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Endereço completo...">{{ old('address', $patient->address) }}</textarea>
                </div>
            </div>

            <!-- Coluna 2: Contatos de Emergência -->
            <div class="space-y-4">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-2">Contatos de Emergência</h3>

                <!-- Contato de Emergência -->
                <div>
                    <label for="emergency_contact" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-phone-alt text-red-600 mr-1"></i>
                        Contato de Emergência
                    </label>
                    <input type="text" id="emergency_contact" name="emergency_contact" 
                           value="{{ old('emergency_contact', $patient->emergency_contact) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Nome e parentesco">
                </div>

                <!-- Telefone de Emergência -->
                <div>
                    <label for="emergency_phone" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-phone text-red-600 mr-1"></i>
                        Telefone de Emergência
                    </label>
                    <input type="text" id="emergency_phone" name="emergency_phone" 
                           value="{{ old('emergency_phone', $patient->emergency_phone) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="(00) 00000-0000">
                </div>
            </div>
        </div>


        <!-- Botões -->
        <div class="mt-8 flex justify-end space-x-3">
            <a href="{{ route('patients.index') }}" 
               class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                <i class="fas fa-times mr-2"></i>
                Cancelar
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                <i class="fas fa-save mr-2"></i>
                Salvar Alterações
            </button>
        </div>
    </form>
</div>

<script>
// CPF Mask
document.getElementById('cpf').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    let formattedValue = '';
    
    if (value.length > 0) {
        if (value.length <= 3) {
            formattedValue = value;
        } else if (value.length <= 6) {
            formattedValue = value.slice(0, 3) + '.' + value.slice(3);
        } else if (value.length <= 9) {
            formattedValue = value.slice(0, 3) + '.' + value.slice(3, 6) + '.' + value.slice(6);
        } else {
            formattedValue = value.slice(0, 3) + '.' + value.slice(3, 6) + '.' + value.slice(6, 9) + '-' + value.slice(9, 11);
        }
    }
    
    e.target.value = formattedValue;
});

// Phone Mask
function phoneMask(input) {
    input.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        let formattedValue = '';
        
        if (value.length > 0) {
            if (value.length <= 2) {
                formattedValue = '(' + value;
            } else if (value.length <= 7) {
                formattedValue = '(' + value.slice(0, 2) + ') ' + value.slice(2);
            } else {
                formattedValue = '(' + value.slice(0, 2) + ') ' + value.slice(2, 7) + '-' + value.slice(7, 11);
            }
        }
        
        e.target.value = formattedValue;
    });
}

phoneMask(document.getElementById('phone'));
phoneMask(document.getElementById('emergency_phone'));
</script>
@endif
@endsection