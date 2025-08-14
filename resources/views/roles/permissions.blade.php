@extends('layouts.network')

@section('title', 'Permissões do Sistema - Sistema de Gestão de Leitos')
@section('page-title', 'Permissões do Sistema')
@section('page-description', 'Visualizar todas as permissões disponíveis no sistema')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Permissões do Sistema</h1>
                <p class="text-gray-600 mt-1">{{ $permissions->total() }} permissões encontradas organizadas por categoria</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('roles.create') }}" 
                   class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Novo Perfil
                </a>
                <a href="{{ route('roles.index') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-user-shield mr-2"></i>
                    Gerenciar Perfis
                </a>
                <a href="{{ route('dashboard.network') }}" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Categories Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @php
            $categoryIcons = [
                'system' => ['icon' => 'fas fa-cogs', 'color' => 'from-red-500 to-red-600', 'bg' => 'bg-red-50', 'text' => 'text-red-700', 'name' => 'Sistema'],
                'user_management' => ['icon' => 'fas fa-users-cog', 'color' => 'from-blue-500 to-blue-600', 'bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'name' => 'Gerenciamento de Usuários'],
                'patient_management' => ['icon' => 'fas fa-user-injured', 'color' => 'from-green-500 to-green-600', 'bg' => 'bg-green-50', 'text' => 'text-green-700', 'name' => 'Gerenciamento de Pacientes'],
                'bed_management' => ['icon' => 'fas fa-bed', 'color' => 'from-purple-500 to-purple-600', 'bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'name' => 'Gerenciamento de Leitos'],
                'reports' => ['icon' => 'fas fa-chart-bar', 'color' => 'from-yellow-500 to-yellow-600', 'bg' => 'bg-yellow-50', 'text' => 'text-yellow-700', 'name' => 'Relatórios'],
                'alerts' => ['icon' => 'fas fa-exclamation-triangle', 'color' => 'from-orange-500 to-orange-600', 'bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'name' => 'Alertas'],
                'network_management' => ['icon' => 'fas fa-network-wired', 'color' => 'from-indigo-500 to-indigo-600', 'bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'name' => 'Gerenciamento de Redes'],
                'unit_management' => ['icon' => 'fas fa-hospital', 'color' => 'from-teal-500 to-teal-600', 'bg' => 'bg-teal-50', 'text' => 'text-teal-700', 'name' => 'Gerenciamento de Unidades'],
            ];
            $categoryCounts = $permissions->groupBy('category')->map(function($group) { return $group->count(); });
        @endphp

        @foreach($categories as $category)
            @php
                $config = $categoryIcons[$category] ?? ['icon' => 'fas fa-key', 'color' => 'from-gray-500 to-gray-600', 'bg' => 'bg-gray-50', 'text' => 'text-gray-700'];
                $count = $categoryCounts[$category] ?? 0;
            @endphp
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow cursor-pointer" onclick="scrollToCategory('{{ $category }}')">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r {{ $config['color'] }} rounded-xl flex items-center justify-center text-white shadow-lg">
                        <i class="{{ $config['icon'] }}"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900">{{ $config['name'] ?? ucfirst(str_replace('_', ' ', $category)) }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $count }} {{ $count == 1 ? 'permissão' : 'permissões' }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Permissions by Category -->
    @php
        $groupedPermissions = $permissions->getCollection()->groupBy('category');
    @endphp

    @foreach($categories as $category)
        @if(isset($groupedPermissions[$category]))
            @php
                $config = $categoryIcons[$category] ?? ['icon' => 'fas fa-key', 'color' => 'from-gray-500 to-gray-600', 'bg' => 'bg-gray-50', 'text' => 'text-gray-700'];
            @endphp
            <div id="category-{{ $category }}" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="{{ $config['bg'] }} px-8 py-6 border-b border-gray-200">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-r {{ $config['color'] }} rounded-xl flex items-center justify-center text-white shadow-lg">
                            <i class="{{ $config['icon'] }}"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold {{ $config['text'] }}">{{ $config['name'] ?? ucfirst(str_replace('_', ' ', $category)) }}</h2>
                            <p class="text-sm text-gray-600 mt-1">{{ $groupedPermissions[$category]->count() }} permissões nesta categoria</p>
                        </div>
                    </div>
                </div>

                <div class="p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @foreach($groupedPermissions[$category] as $permission)
                            <div class="flex items-start space-x-4 p-4 border border-gray-200 rounded-xl hover:border-gray-300 hover:bg-gray-50 transition-all">
                                <div class="w-10 h-10 bg-gradient-to-r {{ $config['color'] }} rounded-lg flex items-center justify-center text-white text-sm shadow-md">
                                    <i class="fas fa-key"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900">{{ $permission->display_name }}</h3>
                                            <p class="text-sm text-gray-600 mt-1">{{ $permission->description }}</p>
                                            <div class="flex items-center mt-2 space-x-4">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    {{ $permission->name }}
                                                </span>
                                                <div class="flex items-center space-x-1">
                                                    <div class="w-2 h-2 rounded-full {{ $permission->active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                                                    <span class="text-xs {{ $permission->active ? 'text-green-600' : 'text-red-600' }}">
                                                        {{ $permission->active ? 'Ativa' : 'Inativa' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    <!-- Pagination -->
    @if($permissions->hasPages())
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            {{ $permissions->links() }}
        </div>
    @endif
</div>

<script>
function scrollToCategory(category) {
    document.getElementById('category-' + category).scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}

// Add smooth scrolling for better UX
document.addEventListener('DOMContentLoaded', function() {
    // Highlight categories on scroll
    const categories = document.querySelectorAll('[id^="category-"]');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Optional: Add visual feedback when category is in view
                entry.target.style.transform = 'scale(1.01)';
                setTimeout(() => {
                    entry.target.style.transform = 'scale(1)';
                }, 200);
            }
        });
    }, { threshold: 0.1 });

    categories.forEach(category => {
        observer.observe(category);
    });
});
</script>
@endsection