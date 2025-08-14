@extends('layouts.app')

@section('title', 'Tipos de Pendências')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Tipos de Pendências</h2>
                <p class="text-gray-600 mt-1">Gerencie as opções de pendências disponíveis no sistema</p>
            </div>
            <div class="flex items-center space-x-2">
                <button onclick="openCreateModal()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">
                    <i class="fas fa-plus mr-2"></i>
                    Nova Pendência
                </button>
                <a href="{{ route('beds.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                    <i class="fas fa-bed mr-2"></i>
                    Voltar para Leitos
                </a>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4">
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-list text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xl font-bold text-gray-900">{{ $summary['total'] }}</p>
                    <p class="text-xs text-gray-600">Total</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xl font-bold text-gray-900">{{ $summary['active'] }}</p>
                    <p class="text-xs text-gray-600">Ativas</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-times text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xl font-bold text-gray-900">{{ $summary['inactive'] }}</p>
                    <p class="text-xs text-gray-600">Inativas</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-vials text-sm"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xl font-bold text-gray-900">{{ $summary['exame'] }}</p>
                    <p class="text-xs text-gray-600">Exames</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-key text-sm"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xl font-bold text-gray-900">{{ $summary['liberacao'] }}</p>
                    <p class="text-xs text-gray-600">Liberações</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-indigo-100 text-indigo-600">
                    <i class="fas fa-procedures text-sm"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xl font-bold text-gray-900">{{ $summary['procedimento'] }}</p>
                    <p class="text-xs text-gray-600">Procedimentos</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-orange-100 text-orange-600">
                    <i class="fas fa-file-alt text-sm"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xl font-bold text-gray-900">{{ $summary['documentacao'] }}</p>
                    <p class="text-xs text-gray-600">Documentos</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-gray-100 text-gray-600">
                    <i class="fas fa-ellipsis-h text-sm"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xl font-bold text-gray-900">{{ $summary['outros'] }}</p>
                    <p class="text-xs text-gray-600">Outros</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="GET" action="{{ route('pendency-types.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Categoria</label>
                <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-md" onchange="this.form.submit()">
                    <option value="">Todas as categorias</option>
                    <option value="exame" {{ request('category') === 'exame' ? 'selected' : '' }}>Exames</option>
                    <option value="liberacao" {{ request('category') === 'liberacao' ? 'selected' : '' }}>Liberações</option>
                    <option value="procedimento" {{ request('category') === 'procedimento' ? 'selected' : '' }}>Procedimentos</option>
                    <option value="documentacao" {{ request('category') === 'documentacao' ? 'selected' : '' }}>Documentação</option>
                    <option value="outros" {{ request('category') === 'outros' ? 'selected' : '' }}>Outros</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="active" class="w-full px-3 py-2 border border-gray-300 rounded-md" onchange="this.form.submit()">
                    <option value="">Todos os status</option>
                    <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Ativas</option>
                    <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inativas</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Buscar por nome ou descrição..." 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                    <i class="fas fa-search mr-1"></i> Buscar
                </button>
                <a href="{{ route('pendency-types.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                    <i class="fas fa-times mr-1"></i> Limpar
                </a>
            </div>
        </form>
    </div>

    <!-- Pendency Types List -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold">
                Tipos de Pendências Cadastradas
                @if($pendencyTypes->total())
                    <span class="text-sm text-gray-500 font-normal">
                        ({{ $pendencyTypes->total() }} {{ $pendencyTypes->total() == 1 ? 'tipo encontrado' : 'tipos encontrados' }})
                    </span>
                @endif
            </h3>
        </div>

        @if($pendencyTypes->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nome
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Categoria
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Prioridade Padrão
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
                        @foreach($pendencyTypes as $type)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $type->name }}
                                </div>
                                @if($type->description)
                                    <div class="text-sm text-gray-500 max-w-xs">
                                        {{ Str::limit($type->description, 60) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($type->category === 'exame') bg-purple-100 text-purple-800
                                    @elseif($type->category === 'liberacao') bg-yellow-100 text-yellow-800
                                    @elseif($type->category === 'procedimento') bg-indigo-100 text-indigo-800
                                    @elseif($type->category === 'documentacao') bg-orange-100 text-orange-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($type->category) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($type->priority_default === 'urgente') bg-red-100 text-red-800
                                    @elseif($type->priority_default === 'alta') bg-orange-100 text-orange-800  
                                    @elseif($type->priority_default === 'media') bg-yellow-100 text-yellow-800
                                    @else bg-green-100 text-green-800 @endif">
                                    {{ ucfirst($type->priority_default) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($type->active) bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    @if($type->active) Ativa @else Inativa @endif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div>{{ $type->created_at->format('d/m/Y') }}</div>
                                <div class="text-xs">{{ $type->created_at->format('H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <button onclick="editPendencyType({{ $type->id }})" 
                                        class="text-blue-600 hover:text-blue-900"
                                        title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="toggleStatus({{ $type->id }})" 
                                        class="text-yellow-600 hover:text-yellow-900"
                                        title="{{ $type->active ? 'Desativar' : 'Ativar' }}">
                                    <i class="fas {{ $type->active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                </button>
                                @if(!$type->patientPendencies()->exists())
                                <button onclick="deletePendencyType({{ $type->id }})" 
                                        class="text-red-600 hover:text-red-900"
                                        title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($pendencyTypes->hasPages())
                <div class="px-6 py-3 border-t border-gray-200">
                    {{ $pendencyTypes->links() }}
                </div>
            @endif
        @else
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-clipboard-list text-4xl text-gray-300 mb-4"></i>
                <p class="text-lg font-medium">Nenhum tipo de pendência encontrado</p>
                @if(request()->hasAny(['category', 'active', 'search']))
                    <p class="mt-2">
                        <a href="{{ route('pendency-types.index') }}" class="text-blue-600 hover:text-blue-800">
                            Limpar filtros e ver todos os tipos
                        </a>
                    </p>
                @else
                    <p class="mt-2">Clique em "Nova Pendência" para criar o primeiro tipo.</p>
                @endif
            </div>
        @endif
    </div>
</div>

<!-- Create/Edit Modal -->
<div id="pendency-type-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 id="modal-title" class="text-lg font-semibold mb-4">Nova Pendência</h3>
        <form id="pendency-type-form">
            <input type="hidden" id="pendency-type-id" value="">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nome *</label>
                    <input type="text" id="pendency-name" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md" 
                           placeholder="Ex: Resultado de exame de sangue">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Descrição</label>
                    <textarea id="pendency-description" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md" 
                              placeholder="Descrição detalhada (opcional)"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Categoria *</label>
                    <select id="pendency-category" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        <option value="">Selecione a categoria</option>
                        <option value="exame">Exames</option>
                        <option value="liberacao">Liberações</option>
                        <option value="procedimento">Procedimentos</option>
                        <option value="documentacao">Documentação</option>
                        <option value="outros">Outros</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prioridade Padrão *</label>
                    <select id="pendency-priority" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        <option value="">Selecione a prioridade</option>
                        <option value="baixa">Baixa</option>
                        <option value="media">Média</option>
                        <option value="alta">Alta</option>
                        <option value="urgente">Urgente</option>
                    </select>
                </div>

                <div id="active-field" class="hidden">
                    <label class="flex items-center">
                        <input type="checkbox" id="pendency-active" class="rounded">
                        <span class="ml-2 text-sm text-gray-700">Ativa</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeModal()" 
                        class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded">
                    Cancelar
                </button>
                <button type="submit" 
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    Salvar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openCreateModal() {
    document.getElementById('modal-title').textContent = 'Nova Pendência';
    document.getElementById('pendency-type-id').value = '';
    document.getElementById('pendency-type-form').reset();
    document.getElementById('active-field').classList.add('hidden');
    document.getElementById('pendency-type-modal').classList.remove('hidden');
    document.getElementById('pendency-type-modal').classList.add('flex');
}

function closeModal() {
    document.getElementById('pendency-type-modal').classList.add('hidden');
    document.getElementById('pendency-type-modal').classList.remove('flex');
}

function editPendencyType(id) {
    fetch(`/api/pendency-types/${id}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const type = data.data;
            document.getElementById('modal-title').textContent = 'Editar Pendência';
            document.getElementById('pendency-type-id').value = type.id;
            document.getElementById('pendency-name').value = type.name;
            document.getElementById('pendency-description').value = type.description || '';
            document.getElementById('pendency-category').value = type.category;
            document.getElementById('pendency-priority').value = type.priority_default;
            document.getElementById('pendency-active').checked = type.active;
            document.getElementById('active-field').classList.remove('hidden');
            document.getElementById('pendency-type-modal').classList.remove('hidden');
            document.getElementById('pendency-type-modal').classList.add('flex');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erro ao carregar dados da pendência');
    });
}

function toggleStatus(id) {
    fetch(`/pendency-types/${id}/toggle-status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            location.reload();
        } else {
            alert('Erro: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erro ao alterar status');
    });
}

function deletePendencyType(id) {
    if (!confirm('Tem certeza que deseja excluir este tipo de pendência?')) {
        return;
    }

    fetch(`/pendency-types/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            location.reload();
        } else {
            alert('Erro: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erro ao excluir pendência');
    });
}

// Handle form submission
document.getElementById('pendency-type-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('pendency-type-id').value;
    const isEditing = id !== '';
    
    const formData = {
        name: document.getElementById('pendency-name').value,
        description: document.getElementById('pendency-description').value,
        category: document.getElementById('pendency-category').value,
        priority_default: document.getElementById('pendency-priority').value
    };

    if (isEditing) {
        formData.active = document.getElementById('pendency-active').checked;
    }

    const url = isEditing ? `/pendency-types/${id}` : '/pendency-types';
    const method = isEditing ? 'PUT' : 'POST';

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            closeModal();
            location.reload();
        } else {
            alert('Erro: ' + (data.message || 'Erro desconhecido'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erro ao salvar pendência');
    });
});
</script>

@endsection