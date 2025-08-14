@extends('layouts.network')

@section('title', 'Criar Nova Unidade - Sistema de Gestão de Leitos')
@section('page-title', 'Criar Nova Unidade')
@section('page-description', 'Adicionar uma nova unidade à rede hospitalar')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
        <!-- Header -->
        <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Nova Unidade</h1>
                    <p class="text-gray-600 mt-1">Adicionar nova unidade à {{ $network->name }}</p>
                </div>
                <a href="{{ route('dashboard.network') }}" 
                   class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </a>
            </div>
        </div>

        <!-- Create Form -->
        <form action="{{ route('units.store') }}" method="POST" class="p-8">
            @csrf
            
            <!-- Network Info (Hidden) -->
            <input type="hidden" name="network_id" value="{{ $network->id }}">
            
            <div class="space-y-6">
                <!-- Unit Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nome da Unidade *
                    </label>
                    <input type="text" name="name" id="name" required 
                           value="{{ old('name') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Ex: UPA Vila Madalena">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Unit Type -->
                <div>
                    <label for="unit_type" class="block text-sm font-medium text-gray-700 mb-2">
                        Tipo da Unidade *
                    </label>
                    <select name="unit_type" id="unit_type" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Selecione o tipo</option>
                        @php $unitTypes = \App\Models\UnitType::active()->get(); @endphp
                        @foreach($unitTypes as $type)
                            <option value="{{ $type->code }}" 
                                    data-icon="{{ $type->icon }}" 
                                    data-color="{{ $type->color }}"
                                    {{ old('unit_type') == $type->code ? 'selected' : '' }}>
                                {{ $type->display_name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-sm text-gray-500">Escolha o tipo que melhor representa sua unidade</p>
                    @error('unit_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        Endereço *
                    </label>
                    <textarea name="address" id="address" required rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Endereço completo da unidade">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- City and State -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-700 mb-2">
                            Cidade *
                        </label>
                        <input type="text" name="city" id="city" required 
                               value="{{ old('city') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="São Paulo">
                        @error('city')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="state" class="block text-sm font-medium text-gray-700 mb-2">
                            Estado *
                        </label>
                        <select name="state" id="state" required 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="MA" {{ old('state', 'MA') == 'MA' ? 'selected' : '' }}>MA - Maranhão</option>
                        </select>
                        @error('state')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div>
                    <label for="active" class="block text-sm font-medium text-gray-700 mb-2">
                        Status
                    </label>
                    <select name="active" id="active" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="1" {{ old('active', '1') == '1' ? 'selected' : '' }}>Ativa</option>
                        <option value="0" {{ old('active') == '0' ? 'selected' : '' }}>Inativa</option>
                    </select>
                    @error('active')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Info Box -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                        <div class="text-sm text-blue-700">
                            <p class="font-medium">Informações automáticas:</p>
                            <ul class="mt-1 text-blue-600">
                                <li>• Código será gerado automaticamente</li>
                                <li>• Capacidade padrão: 50 leitos</li>
                                <li>• Rede: {{ $network->name }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-8 flex items-center justify-between pt-6 border-t border-gray-200">
                <a href="{{ route('dashboard.network') }}" 
                   class="text-gray-600 hover:text-gray-800 font-medium transition-colors">
                    ← Voltar ao Dashboard
                </a>
                
                <div class="flex space-x-4">
                    <button type="button" onclick="history.back()" 
                            class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition-colors">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        Criar Unidade
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Show unit type preview
document.getElementById('unit_type').addEventListener('change', function(e) {
    const selectedOption = e.target.selectedOptions[0];
    if (selectedOption) {
        const icon = selectedOption.dataset.icon;
        const color = selectedOption.dataset.color;
        
        // Visual feedback could be added here
        console.log('Selected type:', {
            icon: icon,
            color: color
        });
    }
});
</script>
@endsection