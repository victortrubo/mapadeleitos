<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Gestão de Leitos')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="bg-gradient-to-b from-blue-900 to-green-800 text-white w-64 min-h-screen transform transition-transform duration-300 ease-in-out relative z-30">
            <!-- Logo Header -->
            <div class="p-6 border-b border-blue-700">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-600 p-2 rounded-lg">
                        <i class="fas fa-hospital text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold">RegulaMais+</h1>
                        <p class="text-green-400 text-xs">Gestão de Leitos</p>
                    </div>
                </div>
            </div>

            <!-- User Info -->
            <div class="p-4 border-b border-blue-700">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                        {{ substr(auth()->user()->name, 0, 2) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                        <div class="flex items-center mt-1">
                            <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-400 ml-1">Online</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Unit Context Indicator (for admins) -->
            @if(auth()->user()->hasAnyRole(['super_admin', 'admin']) && session('current_unit_context'))
                @php
                    $currentUnit = \App\Models\Unit::find(session('current_unit_context'));
                @endphp
                @if($currentUnit)
                <div class="p-4 border-b border-blue-700 bg-blue-800/50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center text-white text-xs">
                                <i class="fas fa-hospital"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-slate-400">Contexto Atual:</p>
                                <p class="text-sm font-medium text-white truncate">{{ $currentUnit->name }}</p>
                            </div>
                        </div>
                        <a href="{{ route('dashboard.network') }}" 
                           class="text-slate-400 hover:text-white text-xs p-1 rounded transition-colors"
                           title="Trocar de unidade">
                            <i class="fas fa-exchange-alt"></i>
                        </a>
                    </div>
                </div>
                @endif
            @endif

            <!-- Navigation Menu -->
            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie w-5"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Patients Section -->
                @can('patients.view')
                <div class="sidebar-section">
                    <div class="sidebar-section-title">
                        <i class="fas fa-users text-blue-400"></i>
                        <span>Pacientes</span>
                    </div>
                    <div class="sidebar-subsection">
                        <div>
                            <a href="{{ route('patients.index') }}" class="sidebar-sublink {{ request()->routeIs('patients.*') ? 'active' : '' }}">
                                <i class="fas fa-list"></i>
                                <span>Lista de Pacientes</span>
                            </a>
                        </div>
                        @can('patients.create')
                        <div>
                            <a href="{{ route('patients.create') }}" class="sidebar-sublink">
                                <i class="fas fa-user-plus"></i>
                                <span>Novo Paciente</span>
                            </a>
                        </div>
                        @endcan
                    </div>
                </div>
                @endcan

                <!-- Beds Section -->
                @can('beds.view')
                <div class="sidebar-section">
                    <div class="sidebar-section-title">
                        <i class="fas fa-bed text-green-400"></i>
                        <span>Leitos</span>
                    </div>
                    <div class="sidebar-subsection">
                        <div>
                            <a href="{{ route('beds.index') }}" class="sidebar-sublink {{ request()->routeIs('beds.index') ? 'active' : '' }}">
                                <i class="fas fa-th-list"></i>
                                <span>Lista de Leitos</span>
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('beds.map') }}" class="sidebar-sublink {{ request()->routeIs('beds.map') ? 'active' : '' }}">
                                <i class="fas fa-map"></i>
                                <span>Mapa Visual</span>
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('pendencies.index') }}" class="sidebar-sublink {{ request()->routeIs('pendencies.*') && !request()->routeIs('pendency-types.*') ? 'active' : '' }}">
                                <i class="fas fa-clipboard-list"></i>
                                <span>Todas as Pendências</span>
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('pendency-types.index') }}" class="sidebar-sublink {{ request()->routeIs('pendency-types.*') ? 'active' : '' }}">
                                <i class="fas fa-cogs"></i>
                                <span>Tipos de Pendências</span>
                            </a>
                        </div>
                    </div>
                </div>
                @endcan

                <!-- Movements Section -->
                <div class="sidebar-section">
                    <div class="sidebar-section-title">
                        <i class="fas fa-exchange-alt text-purple-400"></i>
                        <span>Movimentações</span>
                    </div>
                    <div class="sidebar-subsection">
                        <div>
                            <a href="{{ route('movements.index') }}" class="sidebar-sublink {{ request()->routeIs('movements.*') ? 'active' : '' }}">
                                <i class="fas fa-list"></i>
                                <span>Histórico de Movimentações</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Reports Section -->
                @can('reports.view')
                <div class="sidebar-section">
                    <div class="sidebar-section-title">
                        <i class="fas fa-chart-bar text-yellow-400"></i>
                        <span>Relatórios</span>
                    </div>
                    <div class="sidebar-subsection">
                        <div>
                            <a href="{{ route('reports.index') }}" class="sidebar-sublink {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                                <i class="fas fa-file-chart-column"></i>
                                <span>Relatórios Gerais</span>
                            </a>
                        </div>
                    </div>
                </div>
                @endcan

                <!-- Alerts Section -->
                @can('alerts.view')
                <div class="sidebar-section">
                    <div class="sidebar-section-title">
                        <i class="fas fa-exclamation-triangle text-red-400"></i>
                        <span>Alertas</span>
                    </div>
                    <div class="sidebar-subsection">
                        <div>
                            <a href="{{ route('alerts.index') }}" class="sidebar-sublink {{ request()->routeIs('alerts.*') ? 'active' : '' }} relative">
                                <i class="fas fa-bell"></i>
                                <span>Sistema de Alertas</span>
                                <span id="alert-badge" class="hidden absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center animate-pulse"></span>
                            </a>
                        </div>
                    </div>
                </div>
                @endcan

                <!-- Divider -->
                <div class="border-t border-slate-700 my-4"></div>

                <!-- Admin Section -->
                @can('users.view')
                <div class="sidebar-section">
                    <div class="sidebar-section-title">
                        <i class="fas fa-cog text-orange-400"></i>
                        <span>Administração</span>
                    </div>
                    <div class="sidebar-subsection">
                        <div>
                            <a href="{{ route('users.index') }}" class="sidebar-sublink {{ request()->routeIs('users.index') || request()->routeIs('users.show') || request()->routeIs('users.edit') ? 'active' : '' }}">
                                <i class="fas fa-users-cog"></i>
                                <span>Usuários</span>
                            </a>
                        </div>
                        @can('users.create')
                        <div>
                            <a href="{{ route('users.create') }}" class="sidebar-sublink {{ request()->routeIs('users.create') ? 'active' : '' }}">
                                <i class="fas fa-user-plus"></i>
                                <span>Novo Usuário</span>
                            </a>
                        </div>
                        @endcan
                        @can('roles.manage')
                        <div>
                            <a href="{{ route('roles.permissions') }}" class="sidebar-sublink {{ request()->routeIs('roles.permissions') ? 'active' : '' }}">
                                <i class="fas fa-shield-alt"></i>
                                <span>Perfis & Permissões</span>
                            </a>
                        </div>
                        @endcan
                    </div>
                </div>
                @endcan

                <!-- Profile -->
                <a href="{{ route('users.profile') }}" class="sidebar-link {{ request()->routeIs('users.profile') ? 'active' : '' }}">
                    <i class="fas fa-user-circle w-5 text-indigo-400"></i>
                    <span>Meu Perfil</span>
                </a>
            </nav>

            <!-- Footer Actions -->
            <div class="p-4 border-t border-slate-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 px-3 py-2 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Sair do Sistema</span>
                    </button>
                </form>
                <div class="mt-3 text-xs text-slate-500 text-center">
                    {{ now()->format('d/m/Y H:i') }}
                </div>
            </div>

            <!-- Mobile Toggle Button -->
            <button id="sidebar-toggle" class="lg:hidden absolute -right-3 top-6 bg-slate-800 text-white p-2 rounded-full shadow-lg">
                <i class="fas fa-chevron-left transition-transform duration-300"></i>
            </button>
        </aside>

        <!-- Overlay for mobile -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden hidden"></div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button id="sidebar-toggle-main" class="lg:hidden text-gray-600 hover:text-gray-900">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                            <p class="text-sm text-gray-600">@yield('page-description', 'Monitoramento em tempo real')</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <div class="relative">
                            <button id="notifications-toggle" class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors">
                                <i class="fas fa-bell text-lg"></i>
                                <span id="notification-badge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center hidden">0</span>
                            </button>
                            
                            <!-- Notifications Dropdown -->
                            <div id="notifications-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50 hidden">
                                <div class="p-4 border-b border-gray-200">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-lg font-semibold text-gray-900">Notificações</h3>
                                        <span id="notifications-count" class="text-sm text-gray-500">0 alertas</span>
                                    </div>
                                </div>
                                <div id="notifications-list" class="max-h-96 overflow-y-auto">
                                    <div class="p-4 text-center text-gray-500">
                                        <i class="fas fa-bell-slash text-2xl mb-2"></i>
                                        <p>Nenhuma notificação</p>
                                    </div>
                                </div>
                                <div class="p-4 border-t border-gray-200">
                                    <a href="{{ route('alerts.index') }}" class="block text-center text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        Ver todos os alertas
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Search -->
                        <div class="hidden md:block">
                            <div class="relative">
                                <input type="text" placeholder="Buscar paciente..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="flex items-center space-x-2">
                            @can('patients.create')
                            <a href="{{ route('patients.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center space-x-2">
                                <i class="fas fa-plus"></i>
                                <span class="hidden md:inline">Novo Paciente</span>
                            </a>
                            @endcan
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center space-x-2">
                        <i class="fas fa-check-circle text-green-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center space-x-2">
                        <i class="fas fa-exclamation-circle text-red-600"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                        <div class="flex items-center space-x-2 mb-2">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                            <span class="font-medium">Erro de validação:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="text-sm">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <style>
        /* Sidebar Styles */
        .sidebar-link {
            @apply flex items-center space-x-3 px-3 py-2 text-white hover:text-white hover:bg-blue-700 rounded-lg transition-all duration-200 group;
        }
        
        .sidebar-link.active {
            @apply bg-green-600 text-white shadow-lg;
        }
        
        .sidebar-link:hover {
            @apply transform translate-x-1;
        }

        .sidebar-section {
            @apply mb-6;
        }
        
        .sidebar-section-title {
            @apply flex items-center space-x-3 px-3 py-3 text-base font-bold text-white tracking-wide mb-3 border-b border-green-600;
        }

        .sidebar-subsection {
            @apply ml-6 space-y-2;
        }

        .sidebar-sublink {
            @apply flex items-center space-x-3 px-3 py-2 rounded-lg text-white hover:text-white hover:bg-blue-700 transition-colors duration-200 text-sm;
            display: block !important;
            width: 100% !important;
        }

        .sidebar-sublink.active {
            @apply bg-green-700 text-white;
        }

        .sidebar-sublink:hover {
            @apply transform translate-x-1;
        }

        /* Responsive Sidebar */
        @media (max-width: 1023px) {
            #sidebar {
                position: fixed;
                top: 0;
                left: 0;
                z-index: 30;
                transform: translateX(-100%);
            }
            
            #sidebar.open {
                transform: translateX(0);
            }
        }

        /* Custom Scrollbar */
        .overflow-y-auto::-webkit-scrollbar {
            width: 4px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 2px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 2px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>

    <script>
        // Sidebar Toggle Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebarToggleMain = document.getElementById('sidebar-toggle-main');
            const sidebarOverlay = document.getElementById('sidebar-overlay');

            function toggleSidebar() {
                sidebar.classList.toggle('open');
                sidebarOverlay.classList.toggle('hidden');
                
                // Animate toggle button
                const icon = sidebarToggle.querySelector('i');
                icon.classList.toggle('rotate-180');
            }

            // Toggle buttons
            sidebarToggle?.addEventListener('click', toggleSidebar);
            sidebarToggleMain?.addEventListener('click', toggleSidebar);
            sidebarOverlay?.addEventListener('click', toggleSidebar);

            // Close sidebar on escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('open')) {
                    toggleSidebar();
                }
            });

            // Auto-close sidebar on larger screens
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024) {
                    sidebar.classList.remove('open');
                    sidebarOverlay.classList.add('hidden');
                }
            });
        });

        // Load alert count for sidebar badge
        function loadAlertCount() {
            fetch('/api/alerts/stats')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('alert-badge');
                    const criticalCount = data.by_priority.critical + data.by_priority.high;
                    
                    if (criticalCount > 0) {
                        badge.textContent = criticalCount;
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                })
                .catch(error => console.error('Error loading alert count:', error));
        }
        
        // Load alert count on page load and refresh every 2 minutes
        document.addEventListener('DOMContentLoaded', function() {
            loadAlertCount();
            setInterval(loadAlertCount, 120000); // 2 minutes
        });

        // Enhanced search functionality
        const searchInput = document.querySelector('input[placeholder="Buscar paciente..."]');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', function(e) {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    const searchTerm = e.target.value;
                    if (searchTerm.length >= 3) {
                        // Implement search functionality here
                        console.log('Searching for:', searchTerm);
                    }
                }, 300);
            });
        }

        // Notifications functionality
        let notificationsOpen = false;
        
        document.addEventListener('DOMContentLoaded', function() {
            const toggleButton = document.getElementById('notifications-toggle');
            const dropdown = document.getElementById('notifications-dropdown');
            const badge = document.getElementById('notification-badge');
            const count = document.getElementById('notifications-count');
            const list = document.getElementById('notifications-list');

            // Toggle notifications dropdown
            toggleButton?.addEventListener('click', function(e) {
                e.stopPropagation();
                notificationsOpen = !notificationsOpen;
                
                if (notificationsOpen) {
                    dropdown.classList.remove('hidden');
                    loadNotifications();
                } else {
                    dropdown.classList.add('hidden');
                }
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target) && !toggleButton.contains(e.target)) {
                    dropdown.classList.add('hidden');
                    notificationsOpen = false;
                }
            });

            // Load notifications from API
            function loadNotifications() {
                fetch('/api/alerts/dashboard', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    updateNotificationsUI(data.alerts || []);
                })
                .catch(error => {
                    console.error('Erro ao carregar notificações:', error);
                    list.innerHTML = `
                        <div class="p-4 text-center text-red-500">
                            <i class="fas fa-exclamation-triangle text-2xl mb-2"></i>
                            <p>Erro ao carregar notificações</p>
                        </div>
                    `;
                });
            }

            // Update notifications UI
            function updateNotificationsUI(alerts) {
                const alertCount = alerts.length;
                
                // Update badge
                if (alertCount > 0) {
                    badge.textContent = alertCount > 99 ? '99+' : alertCount;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
                
                // Update count
                count.textContent = `${alertCount} ${alertCount === 1 ? 'alerta' : 'alertas'}`;
                
                // Update list
                if (alertCount === 0) {
                    list.innerHTML = `
                        <div class="p-4 text-center text-gray-500">
                            <i class="fas fa-bell-slash text-2xl mb-2"></i>
                            <p>Nenhuma notificação</p>
                        </div>
                    `;
                } else {
                    list.innerHTML = alerts.map(alert => `
                        <div class="p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full text-xs font-medium" 
                                          style="background-color: ${alert.priority_color}20; color: ${alert.priority_color}">
                                        ${alert.icon || '⚠️'}
                                    </span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">
                                        ${alert.title}
                                    </p>
                                    <p class="text-xs text-gray-600 mt-1 line-clamp-2">
                                        ${alert.message}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        ${alert.age}
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium" 
                                          style="background-color: ${alert.priority_color}10; color: ${alert.priority_color}">
                                        ${alert.priority}
                                    </span>
                                </div>
                            </div>
                        </div>
                    `).join('');
                }
            }

            // Load notifications on page load
            loadNotifications();
            
            // Auto-refresh notifications every 30 seconds
            setInterval(loadNotifications, 30000);
        });
    </script>

    <!-- Global Toast Notification System -->
    <div id="global-toast" class="fixed top-4 right-4 z-50 hidden">
        <div class="bg-white rounded-lg shadow-lg border-l-4 p-4 max-w-md">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div id="global-toast-icon" class="w-5 h-5"></div>
                </div>
                <div class="ml-3 flex-1">
                    <div id="global-toast-title" class="text-sm font-medium"></div>
                    <div id="global-toast-message" class="text-sm text-gray-500 mt-1"></div>
                </div>
                <div class="flex-shrink-0 ml-4">
                    <button onclick="hideGlobalToast()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Global Toast Notification System
        function showGlobalToast(type, title, message, duration = 5000) {
            const toast = document.getElementById('global-toast');
            const icon = document.getElementById('global-toast-icon');
            const titleEl = document.getElementById('global-toast-title');
            const messageEl = document.getElementById('global-toast-message');
            const toastDiv = toast.querySelector('div');
            
            // Set content
            titleEl.textContent = title;
            messageEl.textContent = message;
            
            // Set icon and colors based on type
            if (type === 'success') {
                toastDiv.classList.remove('border-red-500', 'border-yellow-500', 'border-blue-500');
                toastDiv.classList.add('border-green-500');
                icon.innerHTML = `<svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>`;
                titleEl.className = 'text-sm font-medium text-green-800';
            } else if (type === 'error') {
                toastDiv.classList.remove('border-green-500', 'border-yellow-500', 'border-blue-500');
                toastDiv.classList.add('border-red-500');
                icon.innerHTML = `<svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>`;
                titleEl.className = 'text-sm font-medium text-red-800';
            } else if (type === 'warning') {
                toastDiv.classList.remove('border-green-500', 'border-red-500', 'border-blue-500');
                toastDiv.classList.add('border-yellow-500');
                icon.innerHTML = `<svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>`;
                titleEl.className = 'text-sm font-medium text-yellow-800';
            } else if (type === 'info') {
                toastDiv.classList.remove('border-green-500', 'border-red-500', 'border-yellow-500');
                toastDiv.classList.add('border-blue-500');
                icon.innerHTML = `<svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>`;
                titleEl.className = 'text-sm font-medium text-blue-800';
            }
            
            // Show toast
            toast.classList.remove('hidden');
            
            // Auto hide after duration
            setTimeout(() => {
                hideGlobalToast();
            }, duration);
        }

        function hideGlobalToast() {
            document.getElementById('global-toast').classList.add('hidden');
        }

        // Convenience functions
        function showSuccess(title, message, duration = 5000) {
            showGlobalToast('success', title, message, duration);
        }

        function showError(title, message, duration = 5000) {
            showGlobalToast('error', title, message, duration);
        }

        function showWarning(title, message, duration = 5000) {
            showGlobalToast('warning', title, message, duration);
        }

        function showInfo(title, message, duration = 5000) {
            showGlobalToast('info', title, message, duration);
        }
    </script>
</body>
</html>