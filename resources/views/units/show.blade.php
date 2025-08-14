@extends('layouts.network')

@section('title', $unit->name . ' - Detalhes da Unidade')
@section('page-title', 'Detalhes da Unidade')
@section('page-description', 'Informações completas e estatísticas da ' . $unit->name)

@section('content')
<div class="space-y-8">
    <!-- Context Alert for Admins -->
    @if(auth()->user()->hasAnyRole(['super_admin', 'admin']))
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-info-circle text-blue-600"></i>
            </div>
            <div>
                <p class="text-blue-800 font-medium">Visualizando detalhes da unidade</p>
                <p class="text-blue-600 text-sm">
                    Para gerenciar esta unidade, acesse o 
                    <a href="{{ route('dashboard.unit', $unit) }}" class="font-medium underline hover:no-underline">Dashboard da Unidade</a>
                </p>
            </div>
        </div>
    </div>
    @endif

    <!-- Unit Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-8 text-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-6">
                @php 
                    $unitType = \App\Models\UnitType::where('code', $unit->unit_type)->first();
                    $typeColor = $unitType->color ?? '#3B82F6';
                    $typeIcon = $unitType->icon ?? 'fas fa-hospital';
                @endphp
                <div class="w-20 h-20 rounded-2xl flex items-center justify-center text-white font-bold text-3xl bg-white/20 backdrop-blur">
                    <i class="{{ $typeIcon }}"></i>
                </div>
                <div>
                    <div class="flex items-center space-x-3 mb-2">
                        <h1 class="text-4xl font-bold">{{ $unit->name }}</h1>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white/20 text-white">
                            {{ $unitType->display_name ?? 'Unidade' }}
                        </span>
                    </div>
                    <p class="text-blue-100 text-lg mb-2">{{ $unit->code }} • {{ $unit->description ?? 'Sem descrição' }}</p>
                    <div class="flex items-center space-x-6 text-blue-100">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>{{ $unit->city }}, {{ $unit->state }}</span>
                        </div>
                        @if($unit->phone)
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-phone"></i>
                            <span>{{ $unit->phone }}</span>
                        </div>
                        @endif
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 rounded-full {{ $unit->active ? 'bg-green-400' : 'bg-red-400' }} animate-pulse"></div>
                            <span>{{ $unit->active ? 'Ativa' : 'Inativa' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-right">
                <div class="bg-white/10 backdrop-blur rounded-xl p-6">
                    @php 
                        $stats = $unit->occupancy_stats ?? [];
                        $occupancyRate = $stats['occupancy_rate'] ?? 0;
                    @endphp
                    <div class="text-center">
                        <div class="text-5xl font-bold">{{ $occupancyRate }}%</div>
                        <div class="text-blue-100 text-sm mt-1">Taxa de Ocupação</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('units.index') }}" 
               class="text-gray-600 hover:text-gray-800 font-medium transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Voltar às Unidades
            </a>
        </div>
        <div class="flex space-x-4">
            <a href="{{ route('dashboard.unit', $unit) }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                <i class="fas fa-tachometer-alt mr-2"></i>
                Dashboard da Unidade
            </a>
            @can('units.edit')
            <a href="{{ route('units.edit', $unit) }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                <i class="fas fa-edit mr-2"></i>
                Editar
            </a>
            @endcan
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-bed text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['total_beds'] ?? 0 }}</div>
                    <div class="text-sm text-gray-600">Total de Leitos</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-lg">
                    <i class="fas fa-user-injured text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['occupied_beds'] ?? 0 }}</div>
                    <div class="text-sm text-gray-600">Leitos Ocupados</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['available_beds'] ?? 0 }}</div>
                    <div class="text-sm text-gray-600">Leitos Disponíveis</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i class="fas fa-users text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $unit->patients->where('status', 'active')->count() }}</div>
                    <div class="text-sm text-gray-600">Pacientes Ativos</div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Unit Information -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Basic Information -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
                <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900">Informações da Unidade</h2>
                </div>
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Dados Básicos</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Nome</label>
                                    <div class="text-lg font-semibold text-gray-900">{{ $unit->name }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Código</label>
                                    <div class="text-lg font-semibold text-gray-900">{{ $unit->code }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Tipo</label>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-4 h-4 rounded" style="background-color: {{ $typeColor }}"></div>
                                        <span class="text-lg font-semibold text-gray-900">{{ $unitType->display_name ?? 'Não definido' }}</span>
                                    </div>
                                </div>
                                @if($unit->cnes)
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">CNES</label>
                                    <div class="text-lg font-semibold text-gray-900">{{ $unit->cnes }}</div>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Contato</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Endereço</label>
                                    <div class="text-gray-900">{{ $unit->address }}</div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600 mb-1">Cidade</label>
                                        <div class="text-gray-900">{{ $unit->city }}</div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600 mb-1">Estado</label>
                                        <div class="text-gray-900">{{ $unit->state }}</div>
                                    </div>
                                </div>
                                @if($unit->zip_code)
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">CEP</label>
                                    <div class="text-gray-900">{{ $unit->zip_code }}</div>
                                </div>
                                @endif
                                @if($unit->phone)
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Telefone</label>
                                    <div class="text-gray-900">{{ $unit->phone }}</div>
                                </div>
                                @endif
                                @if($unit->email)
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">E-mail</label>
                                    <div class="text-gray-900">
                                        <a href="mailto:{{ $unit->email }}" class="text-blue-600 hover:text-blue-800">{{ $unit->email }}</a>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sectors Overview -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
                <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-gray-900">Setores ({{ $unit->sectors->count() }})</h2>
                        <a href="{{ route('dashboard.unit', $unit) }}" 
                           class="text-blue-600 hover:text-blue-800 font-medium">
                            Ver Dashboard →
                        </a>
                    </div>
                </div>
                <div class="p-8">
                    @if($unit->sectors->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($unit->sectors as $sector)
                                @php 
                                    $sectorStats = $sector->occupancy_stats ?? [];
                                @endphp
                                <div class="border border-gray-200 rounded-xl p-6">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-4 h-4 rounded" style="background-color: {{ $sector->color }}"></div>
                                            <h3 class="font-semibold text-gray-900">{{ $sector->name }}</h3>
                                        </div>
                                        <span class="text-sm text-gray-500">{{ $sector->code }}</span>
                                    </div>
                                    
                                    <div class="grid grid-cols-3 gap-4 mb-4">
                                        <div class="text-center">
                                            <div class="text-xl font-bold text-blue-600">{{ $sectorStats['total_beds'] ?? 0 }}</div>
                                            <div class="text-xs text-gray-600">Total</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-xl font-bold text-red-600">{{ $sectorStats['occupied_beds'] ?? 0 }}</div>
                                            <div class="text-xs text-gray-600">Ocupados</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-xl font-bold text-green-600">{{ $sectorStats['available_beds'] ?? 0 }}</div>
                                            <div class="text-xs text-gray-600">Livres</div>
                                        </div>
                                    </div>

                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="h-2 rounded-full transition-all duration-300" 
                                             style="width: {{ $sectorStats['occupancy_rate'] ?? 0 }}%; background-color: {{ $sector->color }}"></div>
                                    </div>
                                    <div class="text-center mt-2">
                                        <span class="text-sm font-medium text-gray-700">{{ $sectorStats['occupancy_rate'] ?? 0 }}% ocupação</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-bed text-gray-400 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Nenhum setor cadastrado</h3>
                            <p class="text-gray-600">Esta unidade ainda não possui setores configurados.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-8">
            <!-- Network Information -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Rede</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-network-wired text-indigo-600 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $unit->network->name }}</h4>
                            <p class="text-sm text-gray-600">{{ $unit->network->code }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-700">{{ $unit->network->description }}</p>
                </div>
            </div>

            <!-- Configuration -->
            @if($unit->configuration)
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Configurações</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Capacidade Total</label>
                        <div class="text-lg font-semibold text-gray-900">{{ $stats['total_beds'] ?? 0 }} leitos cadastrados</div>
                    </div>
                    
                    @if(isset($unit->configuration['specialties']))
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-2">Especialidades</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($unit->configuration['specialties'] as $specialty)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ ucfirst(str_replace('_', ' ', $specialty)) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(isset($unit->configuration['ui']['primary_color']))
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Cor Primária</label>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded border border-gray-300" style="background-color: {{ $unit->configuration['ui']['primary_color'] }}"></div>
                            <code class="text-sm text-gray-700">{{ $unit->configuration['ui']['primary_color'] }}</code>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Ações Rápidas</h3>
                </div>
                <div class="p-6 space-y-3">
                    <a href="{{ route('dashboard.unit', $unit) }}" 
                       class="w-full bg-blue-50 text-blue-700 text-center py-3 rounded-lg font-medium hover:bg-blue-100 transition-colors block">
                        <i class="fas fa-tachometer-alt mr-2"></i>
                        Dashboard da Unidade
                    </a>
                    
                    @can('units.edit')
                    <a href="{{ route('units.edit', $unit) }}" 
                       class="w-full bg-gray-50 text-gray-700 text-center py-3 rounded-lg font-medium hover:bg-gray-100 transition-colors block">
                        <i class="fas fa-edit mr-2"></i>
                        Editar Unidade
                    </a>
                    @endcan

                    <a href="{{ route('units.index') }}" 
                       class="w-full bg-gray-50 text-gray-700 text-center py-3 rounded-lg font-medium hover:bg-gray-100 transition-colors block">
                        <i class="fas fa-list mr-2"></i>
                        Listar Unidades
                    </a>

                    <a href="{{ route('dashboard.network') }}" 
                       class="w-full bg-indigo-50 text-indigo-700 text-center py-3 rounded-lg font-medium hover:bg-indigo-100 transition-colors block">
                        <i class="fas fa-network-wired mr-2"></i>
                        Dashboard da Rede
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection