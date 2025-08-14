@extends('layouts.app')

@section('title', 'Pacientes')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Gerenciar Pacientes</h2>
        <a href="{{ route('patients.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Novo Paciente
        </a>
    </div>

    <!-- Filters -->
    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
        <form method="GET" class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Nome ou CPF..." 
                       class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Todos</option>
                    <option value="cadastrado" {{ request('status') == 'cadastrado' ? 'selected' : '' }}>Cadastrado</option>
                    <option value="internado" {{ request('status') == 'internado' ? 'selected' : '' }}>Internado</option>
                    <option value="alta" {{ request('status') == 'alta' ? 'selected' : '' }}>Alta</option>
                    <option value="obito" {{ request('status') == 'obito' ? 'selected' : '' }}>Óbito</option>
                    <option value="transferencia_externa" {{ request('status') == 'transferencia_externa' ? 'selected' : '' }}>Transferência Externa</option>
                    <option value="evasao" {{ request('status') == 'evasao' ? 'selected' : '' }}>Evasão</option>
                </select>
            </div>
            <div>
                <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md">
                    Filtrar
                </button>
                <a href="{{ route('patients.index') }}" class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md">
                    Limpar
                </a>
            </div>
        </form>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-blue-50 p-4 rounded-lg">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-full">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-gray-600">Total</p>
                    <p class="text-xl font-bold text-gray-900">{{ $patients->total() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-green-50 p-4 rounded-lg">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-gray-600">Internados</p>
                    <p class="text-xl font-bold text-gray-900">{{ $patients->where('status', 'internado')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-yellow-50 p-4 rounded-lg">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-full">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.96-.833-2.73 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-gray-600">Críticos</p>
                    <p class="text-xl font-bold text-gray-900">
                        {{ $patients->filter(function($p) { return $p->status === 'internado' && $p->days_of_stay > 10; })->count() }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-red-50 p-4 rounded-lg">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-full">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-gray-600">Sem Leito</p>
                    <p class="text-xl font-bold text-gray-900">
                        {{ $patients->where('status', 'internado')->whereNull('current_bed_id')->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Patients Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full table-auto">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paciente</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Idade</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Leito</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Admissão</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dias</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($patients as $patient)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $patient->name }}</div>
                                <div class="text-sm text-gray-500">CPF: {{ $patient->formatted_cpf }}</div>
                                @if($patient->main_diagnosis_cid10)
                                    <div class="text-xs text-gray-400">{{ $patient->main_diagnosis_cid10 }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $patient->age }} anos
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                        @if($patient->currentBed)
                            <div class="text-sm font-medium">{{ $patient->currentBed->sector->name }}</div>
                            <div class="text-xs text-gray-400">Leito {{ $patient->currentBed->number }}</div>
                        @else
                            <span class="text-red-500">Sem leito</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $patient->admission_date ? $patient->admission_date->format('d/m/Y H:i') : '-' }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                        @if($patient->status === 'internado' && $patient->admission_date)
                            <span class="font-medium {{ $patient->days_of_stay > 10 ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $patient->stay_duration }}
                            </span>
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                              style="background-color: {{ $patient->status_color }}20; color: {{ $patient->status_color }}">
                            {{ ucfirst($patient->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <a href="{{ route('patients.show', $patient) }}" 
                           class="text-blue-600 hover:text-blue-900">Ver</a>
                        <a href="{{ route('patients.edit', $patient) }}" 
                           class="text-indigo-600 hover:text-indigo-900">Editar</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                        Nenhum paciente encontrado.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($patients->hasPages())
        <div class="mt-6">
            {{ $patients->links() }}
        </div>
    @endif
</div>
@endsection