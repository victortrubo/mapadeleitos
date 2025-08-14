@extends('layouts.network')

@section('title', 'Novo Destino de Transferência')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Novo Destino de Transferência</h2>
        <a href="{{ route('transfer-destinations.index') }}" 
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

    <form method="POST" action="{{ route('transfer-destinations.store') }}">
        @csrf
        
        <div class="space-y-4">
            <h3 class="text-lg font-medium text-gray-900 border-b pb-2">Informações do Destino</h3>
                
                <!-- Nome -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-hospital text-blue-600 mr-1"></i>
                        Nome da Instituição *
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Nome completo da instituição">
                </div>

                <!-- Tipo -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-tags text-green-600 mr-1"></i>
                        Tipo de Instituição *
                    </label>
                    <select id="type" name="type" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Selecione o tipo...</option>
                        <option value="hospital" {{ old('type') == 'hospital' ? 'selected' : '' }}>Hospital</option>
                        <option value="upa" {{ old('type') == 'upa' ? 'selected' : '' }}>UPA</option>
                        <option value="clinica" {{ old('type') == 'clinica' ? 'selected' : '' }}>Clínica</option>
                        <option value="posto_saude" {{ old('type') == 'posto_saude' ? 'selected' : '' }}>Posto de Saúde</option>
                        <option value="centro_especializado" {{ old('type') == 'centro_especializado' ? 'selected' : '' }}>Centro Especializado</option>
                        <option value="home_care" {{ old('type') == 'home_care' ? 'selected' : '' }}>Home Care</option>
                        <option value="outro" {{ old('type') == 'outro' ? 'selected' : '' }}>Outro</option>
                    </select>
                </div>

                <!-- Endereço -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-map-marker-alt text-red-600 mr-1"></i>
                        Endereço Completo
                    </label>
                    <textarea id="address" name="address" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Endereço completo da instituição">{{ old('address') }}</textarea>
                </div>

                <!-- Status -->
                <div>
                    <label class="flex items-center">
                        <input type="hidden" name="active" value="0">
                        <input type="checkbox" name="active" value="1" {{ old('active', true) ? 'checked' : '' }}
                               class="mr-2 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-700">Ativo</span>
                    </label>
        </div>

        <!-- Botões -->
        <div class="mt-8 flex justify-end space-x-3">
            <a href="{{ route('transfer-destinations.index') }}" 
               class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                <i class="fas fa-times mr-2"></i>
                Cancelar
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                <i class="fas fa-save mr-2"></i>
                Salvar Destino
            </button>
        </div>
    </form>
</div>

<script>
// No additional JavaScript needed
</script>
@endsection