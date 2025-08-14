@extends('layouts.app')

@section('title', 'Todas as Pendências')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Todas as Pendências</h2>
                <p class="text-gray-600 mt-1">Gestão centralizada de todas as pendências da unidade</p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('beds.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                    <i class="fas fa-bed mr-2"></i>
                    Voltar para Leitos
                </a>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-list-ul text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['total'] }}</p>
                    <p class="text-sm text-gray-600">Total</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                    <i class="fas fa-clock text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['pending'] }}</p>
                    <p class="text-sm text-gray-600">Pendentes</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-play-circle text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['in_progress'] }}</p>
                    <p class="text-sm text-gray-600">Em Andamento</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check-circle text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['completed'] }}</p>
                    <p class="text-sm text-gray-600">Concluídas</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-exclamation-triangle text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['urgent'] }}</p>
                    <p class="text-sm text-gray-600">Urgentes</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                    <i class="fas fa-star text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['high'] }}</p>
                    <p class="text-sm text-gray-600">Alta Prioridade</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="GET" action="{{ route('pendencies.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md" onchange="this.form.submit()">
                    <option value="">Todos os status</option>
                    <option value="pendente" {{ request('status') === 'pendente' ? 'selected' : '' }}>Pendente</option>
                    <option value="em_andamento" {{ request('status') === 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                    <option value="concluida" {{ request('status') === 'concluida' ? 'selected' : '' }}>Concluída</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Prioridade</label>
                <select name="priority" class="w-full px-3 py-2 border border-gray-300 rounded-md" onchange="this.form.submit()">
                    <option value="">Todas as prioridades</option>
                    <option value="urgente" {{ request('priority') === 'urgente' ? 'selected' : '' }}>Urgente</option>
                    <option value="alta" {{ request('priority') === 'alta' ? 'selected' : '' }}>Alta</option>
                    <option value="media" {{ request('priority') === 'media' ? 'selected' : '' }}>Média</option>
                    <option value="baixa" {{ request('priority') === 'baixa' ? 'selected' : '' }}>Baixa</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Buscar por descrição ou paciente..." 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                    <i class="fas fa-search mr-1"></i> Buscar
                </button>
                <a href="{{ route('pendencies.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                    <i class="fas fa-times mr-1"></i> Limpar
                </a>
            </div>
        </form>
    </div>

    <!-- Pendencies List -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold">
                Lista de Pendências 
                @if($pendencies->total())
                    <span class="text-sm text-gray-500 font-normal">
                        ({{ $pendencies->total() }} {{ $pendencies->total() == 1 ? 'pendência encontrada' : 'pendências encontradas' }})
                    </span>
                @endif
            </h3>
        </div>

        @if($pendencies->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Paciente
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Leito
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Pendência
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Prioridade
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Criada em
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Ações
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($pendencies as $pendency)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $pendency->patient->name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            CPF: {{ $pendency->patient->formatted_cpf }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($pendency->patient->currentBed)
                                    <div class="text-sm text-gray-900">
                                        Leito {{ $pendency->patient->currentBed->number }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $pendency->patient->currentBed->sector->name }}
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400">
                                        Sem leito
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-xs">
                                    {{ $pendency->description }}
                                </div>
                                @if($pendency->notes)
                                    <div class="text-xs text-gray-500 mt-1">
                                        Obs: {{ Str::limit($pendency->notes, 50) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($pendency->priority === 'urgente') bg-red-100 text-red-800
                                    @elseif($pendency->priority === 'alta') bg-orange-100 text-orange-800  
                                    @elseif($pendency->priority === 'media') bg-yellow-100 text-yellow-800
                                    @else bg-green-100 text-green-800 @endif">
                                    {{ ucfirst($pendency->priority) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($pendency->status === 'pendente') bg-orange-100 text-orange-800
                                    @elseif($pendency->status === 'em_andamento') bg-blue-100 text-blue-800
                                    @else bg-green-100 text-green-800 @endif">
                                    @if($pendency->status === 'pendente') Pendente
                                    @elseif($pendency->status === 'em_andamento') Em Andamento  
                                    @else Concluída @endif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div>{{ $pendency->created_at->format('d/m/Y') }}</div>
                                <div class="text-xs">{{ $pendency->created_at->format('H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                @if($pendency->status !== 'concluida')
                                    <button onclick="updatePendencyStatus({{ $pendency->id }}, 'em_andamento')" 
                                            class="text-blue-600 hover:text-blue-900"
                                            title="Marcar em andamento">
                                        <i class="fas fa-play-circle"></i>
                                    </button>
                                    <button onclick="updatePendencyStatus({{ $pendency->id }}, 'concluida')" 
                                            class="text-green-600 hover:text-green-900"
                                            title="Marcar como concluída">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                @endif
                                <a href="{{ route('patients.show', $pendency->patient) }}" 
                                   class="text-indigo-600 hover:text-indigo-900"
                                   title="Ver paciente">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($pendencies->hasPages())
                <div class="px-6 py-3 border-t border-gray-200">
                    {{ $pendencies->links() }}
                </div>
            @endif
        @else
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-clipboard-list text-4xl text-gray-300 mb-4"></i>
                <p class="text-lg font-medium">Nenhuma pendência encontrada</p>
                @if(request()->hasAny(['status', 'priority', 'search']))
                    <p class="mt-2">
                        <a href="{{ route('pendencies.index') }}" class="text-blue-600 hover:text-blue-800">
                            Limpar filtros e ver todas as pendências
                        </a>
                    </p>
                @else
                    <p class="mt-2">Todas as pendências criadas aparecerão aqui.</p>
                @endif
            </div>
        @endif
    </div>
</div>

<script>
function updatePendencyStatus(pendencyId, status) {
    if (!confirm(`Tem certeza que deseja alterar o status desta pendência?`)) {
        return;
    }

    fetch(`/pendencies/${pendencyId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            location.reload();
        } else {
            alert('Erro ao atualizar pendência: ' + (data.message || 'Erro desconhecido'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erro ao atualizar pendência');
    });
}
</script>

@endsection