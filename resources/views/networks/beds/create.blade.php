@extends('layouts.network')

@section('title', 'Cadastrar Leitos - Sistema de Gestão de Leitos')
@section('page-title', 'Cadastrar Alas e Leitos')
@section('page-description', 'Criar alas (setores) e configurar leitos para as unidades da rede')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
        <!-- Header -->
        <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Cadastrar Alas e Leitos</h1>
                    <p class="text-gray-600 mt-1">Crie alas (setores) e configure os leitos para as unidades da rede</p>
                </div>
                <a href="{{ route('dashboard.network') }}" 
                   class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </a>
            </div>
        </div>

        <!-- Success Messages -->
        @if(session('success'))
            <div class="mx-8 mt-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-3"></i>
                    <div>
                        <p class="font-medium text-green-800">{{ session('success') }}</p>
                        @if(session('details'))
                            <ul class="mt-2 text-sm text-green-700">
                                @foreach(session('details') as $detail)
                                    <li>• {{ $detail }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('networks.beds.store') }}" method="POST" class="p-8">
            @csrf
            
            <div id="bed-configurations">
                <div class="bed-config-item mb-8" data-index="0">
                    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 p-6 bg-gray-50 rounded-lg border">
                        <!-- Unit Selection -->
                        <div class="lg:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Unidade *
                            </label>
                            <select name="beds[0][unit_id]" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent unit-select">
                                <option value="">Selecione</option>
                                @foreach($units as $unit)
                                    <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                @endforeach
                            </select>
                            @error('beds.0.unit_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Wing/Sector Name -->
                        <div class="lg:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nome da Ala/Setor *
                            </label>
                            <input type="text" name="beds[0][sector_name]" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Ex: Ala Vermelha">
                            @error('beds.0.sector_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Wing/Sector Color -->
                        <div class="lg:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Cor da Ala/Setor *
                            </label>
                            <input type="color" name="beds[0][sector_color]" value="#3B82F6" required 
                                   class="w-full h-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('beds.0.sector_color')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Bed Type -->
                        <div class="lg:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Tipo de Leito *
                            </label>
                            <select name="beds[0][type]" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="standard">Padrão</option>
                                <option value="icu">UTI</option>
                                <option value="isolation">Isolamento</option>
                            </select>
                            @error('beds.0.type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Quantity -->
                        <div class="lg:col-span-1 flex items-end">
                            <div class="w-full">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Quantidade *
                                </label>
                                <div class="flex">
                                    <input type="number" name="beds[0][quantity]" min="1" max="100" value="5" required 
                                           class="flex-1 px-4 py-3 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <button type="button" class="remove-bed-config px-3 py-3 bg-red-500 text-white rounded-r-lg hover:bg-red-600 transition-colors" style="display: none;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                @error('beds.0.quantity')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add More Button -->
            <div class="mb-8">
                <button type="button" id="add-bed-config" 
                        class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Adicionar Mais Alas/Setores
                </button>
            </div>

            <!-- Info Box -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                    <div class="text-sm text-blue-700">
                        <p class="font-medium">Como funciona - Cadastro de Alas e Leitos:</p>
                        <ul class="mt-1 text-blue-600">
                            <li>• <strong>Escolha a unidade</strong> onde será criada a ala/setor</li>
                            <li>• <strong>Nome da ala</strong>: Digite o nome (ex: Ala Vermelha, Ala Amarela, UTI)</li>
                            <li>• <strong>Cor da ala</strong>: Escolha uma cor para identificar no mapa</li>
                            <li>• <strong>Tipo e quantidade</strong>: Defina o tipo de leito e quantos serão criados</li>
                            <li>• <strong>Sistema automático</strong>: A ala será criada junto com os leitos numerados (01, 02, 03...)</li>
                            <li>• <strong>Múltiplas alas</strong>: Use o botão "+" para cadastrar várias alas de uma vez</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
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
                        <i class="fas fa-plus-square mr-2"></i>
                        Criar Alas e Leitos
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
let bedConfigIndex = 1;
const units = @json($units);

document.getElementById('add-bed-config').addEventListener('click', function() {
    const container = document.getElementById('bed-configurations');
    const newConfig = createBedConfigItem(bedConfigIndex);
    container.appendChild(newConfig);
    bedConfigIndex++;
    updateRemoveButtons();
});

function createBedConfigItem(index) {
    const div = document.createElement('div');
    div.className = 'bed-config-item mb-8';
    div.setAttribute('data-index', index);
    
    div.innerHTML = `
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 p-6 bg-gray-50 rounded-lg border">
            <!-- Unit Selection -->
            <div class="lg:col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Unidade *
                </label>
                <select name="beds[${index}][unit_id]" required 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent unit-select">
                    <option value="">Selecione</option>
                    ${units.map(unit => `<option value="${unit.id}">${unit.name}</option>`).join('')}
                </select>
            </div>

            <!-- Wing/Sector Name -->
            <div class="lg:col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nome da Ala/Setor *
                </label>
                <input type="text" name="beds[${index}][sector_name]" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Ex: Ala Amarela">
            </div>

            <!-- Wing/Sector Color -->
            <div class="lg:col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Cor da Ala/Setor *
                </label>
                <input type="color" name="beds[${index}][sector_color]" value="#10B981" required 
                       class="w-full h-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- Bed Type -->
            <div class="lg:col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Tipo de Leito *
                </label>
                <select name="beds[${index}][type]" required 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="standard">Padrão</option>
                    <option value="icu">UTI</option>
                    <option value="isolation">Isolamento</option>
                </select>
            </div>

            <!-- Quantity -->
            <div class="lg:col-span-1 flex items-end">
                <div class="w-full">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Quantidade *
                    </label>
                    <div class="flex">
                        <input type="number" name="beds[${index}][quantity]" min="1" max="100" value="5" required 
                               class="flex-1 px-4 py-3 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <button type="button" class="remove-bed-config px-3 py-3 bg-red-500 text-white rounded-r-lg hover:bg-red-600 transition-colors">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Add event listener to remove button
    div.querySelector('.remove-bed-config').addEventListener('click', function() {
        div.remove();
        updateRemoveButtons();
    });
    
    return div;
}

function updateRemoveButtons() {
    const configs = document.querySelectorAll('.bed-config-item');
    configs.forEach((config, index) => {
        const removeBtn = config.querySelector('.remove-bed-config');
        if (configs.length > 1) {
            removeBtn.style.display = 'block';
        } else {
            removeBtn.style.display = 'none';
        }
    });
}

// Initialize remove buttons
updateRemoveButtons();
</script>
@endsection