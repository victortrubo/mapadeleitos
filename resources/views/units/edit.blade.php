@extends('layouts.network')

@section('title', 'Editar ' . $unit->name . ' - Sistema de Gestão de Leitos')
@section('page-title', 'Editar Unidade')
@section('page-description', 'Alterar informações da ' . $unit->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
        <!-- Header -->
        <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Editar Unidade</h1>
                    <p class="text-gray-600 mt-1">Alterar informações da {{ $unit->name }}</p>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('units.show', $unit) }}" 
                       class="text-gray-500 hover:text-gray-700 transition-colors">
                        <i class="fas fa-eye mr-2"></i>
                        Visualizar
                    </a>
                    <a href="{{ route('units.index') }}" 
                       class="text-gray-500 hover:text-gray-700 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <form action="{{ route('units.update', $unit) }}" method="POST" class="p-8">
            @csrf
            @method('PUT')
            
            <!-- Network Info (Hidden) -->
            <input type="hidden" name="network_id" value="{{ $unit->network_id }}">

            <div class="space-y-6">
                <!-- Unit Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nome da Unidade *
                    </label>
                    <input type="text" name="name" id="name" required 
                           value="{{ old('name', $unit->name) }}"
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
                                    {{ $unit->unit_type == $type->code ? 'selected' : '' }}>
                                {{ $type->display_name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-sm text-gray-500">Escolha o tipo que melhor representa sua unidade</p>
                    @error('unit_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Unit Code (Read-only) -->
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                        Código da Unidade
                    </label>
                    <input type="text" name="code" id="code" readonly
                           value="{{ $unit->code }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed">
                    <p class="mt-1 text-sm text-gray-500">O código não pode ser alterado após a criação</p>
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        Endereço *
                    </label>
                    <textarea name="address" id="address" required rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Endereço completo da unidade">{{ old('address', $unit->address) }}</textarea>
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
                               value="{{ old('city', $unit->city) }}"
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
                            <option value="MA" {{ ($unit->state ?? 'MA') == 'MA' ? 'selected' : '' }}>MA - Maranhão</option>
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
                        <option value="1" {{ $unit->active ? 'selected' : '' }}>Ativa</option>
                        <option value="0" {{ !$unit->active ? 'selected' : '' }}>Inativa</option>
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
                            <p class="font-medium">Informações da unidade:</p>
                            <ul class="mt-1 text-blue-600">
                                <li>• Código: {{ $unit->code }}</li>
                                <li>• Capacidade: {{ $unit->getConfig('max_beds', 50) }} leitos</li>
                                <li>• Rede: {{ $unit->network->name }}</li>
                                <li>• Criada em: {{ $unit->created_at->format('d/m/Y') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-8 flex items-center justify-between pt-6 border-t border-gray-200">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('units.show', $unit) }}" 
                       class="text-gray-600 hover:text-gray-800 font-medium transition-colors">
                        ← Voltar aos Detalhes
                    </a>
                    <a href="{{ route('units.index') }}" 
                       class="text-gray-600 hover:text-gray-800 font-medium transition-colors">
                        Listar Unidades
                    </a>
                </div>
                
                <div class="flex space-x-4">
                    <button type="button" onclick="history.back()" 
                            class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition-colors">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        Salvar Alterações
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