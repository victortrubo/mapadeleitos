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
        <!-- Network Sidebar -->
        <aside id="sidebar" class="bg-gradient-to-b from-blue-900 to-green-800 text-white w-64 min-h-screen transform transition-transform duration-300 ease-in-out relative z-30">
            <!-- Logo Header -->
            <div class="p-6 border-b border-blue-700">
                <div class="flex items-center space-x-3">
                    <div class="bg-green-600 p-2 rounded-lg">
                        <i class="fas fa-network-wired text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold">RegulaMais+</h1>
                        <p class="text-green-400 text-xs">Gestão Centralizada</p>
                    </div>
                </div>
            </div>

            <!-- User Info -->
            @auth
            <div class="p-4 border-b border-blue-700">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-green-600 rounded-full flex items-center justify-center text-white font-semibold">
                        {{ substr(auth()->user()->name ?? 'AD', 0, 2) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-blue-400 truncate">{{ auth()->user()->email }}</p>
                        <div class="flex items-center mt-1">
                            <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-400 ml-1">
                                @if(auth()->user()->hasAnyRole(['super_admin', 'admin']))
                                    Administrador
                                @else
                                    Usuário
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @endauth

            <!-- Navigation Menu -->
            <nav class="flex-1 p-4 space-y-4 overflow-y-auto">
                <!-- Dashboard -->
                <a href="{{ route('dashboard.network') }}" class="sidebar-link {{ request()->routeIs('dashboard.network') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie w-5"></i>
                    <span>Dashboard da Rede</span>
                </a>

                <!-- Units Management Section -->
                <div class="sidebar-section">
                    <div class="sidebar-section-title">
                        <i class="fas fa-hospital text-blue-400"></i>
                        <span>Unidades de Saúde</span>
                    </div>
                    <div class="sidebar-subsection">
                        @can('units.view')
                        <div>
                            <a href="{{ route('units.index') }}" class="sidebar-sublink {{ request()->routeIs('units.*') ? 'active' : '' }}">
                                <i class="fas fa-list"></i>
                                <span>Todas as Unidades</span>
                            </a>
                        </div>
                        @endcan
                        @can('units.create')
                        <div>
                            <a href="{{ route('units.create') }}" class="sidebar-sublink">
                                <i class="fas fa-plus-circle"></i>
                                <span>Nova Unidade</span>
                            </a>
                        </div>
                        @endcan
                    </div>
                </div>

                <!-- Beds Management Section -->
                <div class="sidebar-section">
                    <div class="sidebar-section-title">
                        <i class="fas fa-bed text-green-400"></i>
                        <span>Gestão de Leitos</span>
                    </div>
                    <div class="sidebar-subsection">
                        @can('networks.edit')
                        <div>
                            <a href="{{ route('networks.beds.create') }}" class="sidebar-sublink">
                                <i class="fas fa-plus-square"></i>
                                <span>Cadastrar Alas e Leitos</span>
                            </a>
                        </div>
                        @endcan
                        @if(auth()->user()->hasAnyRole(['super_admin', 'admin']))
                        <div>
                            <a href="{{ route('transfer-destinations.index') }}" class="sidebar-sublink {{ request()->routeIs('transfer-destinations.*') ? 'active' : '' }}">
                                <i class="fas fa-route"></i>
                                <span>Destinos de Transferência</span>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>



                <!-- Divider -->
                <div class="border-t border-blue-700 my-4"></div>

                <!-- System Admin Section -->
                @if(auth()->user()->hasAnyRole(['super_admin', 'admin']))
                <div class="sidebar-section">
                    <div class="sidebar-section-title">
                        <i class="fas fa-cog text-orange-400"></i>
                        <span>Administração</span>
                    </div>
                    <div class="sidebar-subsection">
                        <div>
                            <a href="{{ route('users.index') }}" class="sidebar-sublink {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <i class="fas fa-users-cog"></i>
                                <span>Usuários do Sistema</span>
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('roles.index') }}" class="sidebar-sublink {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                                <i class="fas fa-user-shield"></i>
                                <span>Roles & Permissões</span>
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Profile -->
                <a href="{{ route('users.profile') }}" class="sidebar-link {{ request()->routeIs('users.profile') ? 'active' : '' }}">
                    <i class="fas fa-user-circle w-5 text-indigo-400"></i>
                    <span>Meu Perfil</span>
                </a>
            </nav>

            <!-- Footer Actions -->
            <div class="p-4 border-t border-indigo-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 px-3 py-2 text-indigo-300 hover:text-white hover:bg-indigo-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Sair do Sistema</span>
                    </button>
                </form>
                <div class="mt-3 text-xs text-indigo-500 text-center">
                    {{ now()->format('d/m/Y H:i') }}
                </div>
            </div>

            <!-- Mobile Toggle Button -->
            <button id="sidebar-toggle" class="lg:hidden absolute -right-3 top-6 bg-indigo-800 text-white p-2 rounded-full shadow-lg">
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
                            <h1 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Dashboard da Rede')</h1>
                            <p class="text-sm text-gray-600">@yield('page-description', 'Gestão centralizada de unidades')</p>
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
                        
                        <!-- User Menu -->
                        @auth
                        <div class="relative">
                            <button class="flex items-center space-x-2 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                    {{ substr(auth()->user()->name ?? 'AD', 0, 2) }}
                                </div>
                                <span class="text-sm font-medium text-gray-700 hidden md:block">{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs text-gray-500"></i>
                            </button>
                        </div>
                        @endauth
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Sidebar Styles -->
    <style>
        .sidebar-link {
            @apply flex items-center space-x-3 px-3 py-2 rounded-lg text-white hover:text-white hover:bg-blue-700 transition-colors duration-200;
        }
        .sidebar-link.active {
            @apply bg-green-600 text-white shadow-lg;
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
            @apply bg-indigo-600 text-white;
        }
    </style>

    <!-- Mobile Sidebar Script -->
    <script>
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebarToggleMain = document.getElementById('sidebar-toggle-main');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
            sidebarToggle.querySelector('i').classList.toggle('rotate-180');
        }

        sidebarToggle?.addEventListener('click', toggleSidebar);
        sidebarToggleMain?.addEventListener('click', toggleSidebar);
        overlay?.addEventListener('click', toggleSidebar);

        // Close sidebar on window resize to desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.add('hidden');
            }
        });
    </script>

    <!-- Notifications Script -->
    <script>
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
</body>
</html>