<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'MedAgenda AO') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- CSS do Tailwind (via CDN para teste - depois pode voltar ao Vite) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .sidebar-link {
            transition: all 0.2s ease;
        }
        .sidebar-link:hover {
            transform: translateX(4px);
        }
        .sidebar-link.active {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        .sidebar-link.active i {
            color: white !important;
        }
        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
        }
        .dropdown-menu {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            padding: 8px 0;
            min-width: 180px;
        }
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 16px;
            color: #374151;
            font-size: 14px;
            transition: all 0.15s ease;
        }
        .dropdown-item:hover {
            background: #f3f4f6;
            color: #1f2937;
        }
        .dropdown-item.danger:hover {
            background: #fef2f2;
            color: #dc2626;
        }
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
        }
        .dropdown-content {
            display: none;
        }
        .dropdown-content.show {
            display: block;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900">

    <div class="min-h-screen flex">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-white dark:bg-gray-800 shadow-lg border-r border-gray-100 dark:border-gray-700 flex-shrink-0 flex flex-col sidebar-scroll h-screen sticky top-0 overflow-y-auto">

            <!-- Logo -->
            <div class="p-5 border-b border-gray-100 dark:border-gray-700 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white shadow-md">
                    <i class="fas fa-heartbeat text-xl"></i>
                </div>
                <div>
                    <span class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">MedAgenda</span>
                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 dark:bg-blue-900/30 dark:text-blue-300 px-2 py-0.5 rounded-full ml-1">AO</span>
                </div>
            </div>

            <!-- Menu -->
            <nav class="flex-1 p-4 space-y-1.5">
                <a href="{{ route('dashboard') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-th-large w-5 text-center text-gray-500 dark:text-gray-400 sidebar-icon"></i>
                    Dashboard
                </a>

                <a href="{{ route('pacientes.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 {{ request()->routeIs('pacientes.*') ? 'active' : '' }}">
                    <i class="fas fa-users w-5 text-center text-gray-500 dark:text-gray-400 sidebar-icon"></i>
                    Pacientes
                </a>

                <a href="{{ route('medicos.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 {{ request()->routeIs('medicos.*') ? 'active' : '' }}">
                    <i class="fas fa-user-md w-5 text-center text-gray-500 dark:text-gray-400 sidebar-icon"></i>
                    Médicos
                </a>

                <a href="{{ route('consultas.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 {{ request()->routeIs('consultas.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check w-5 text-center text-gray-500 dark:text-gray-400 sidebar-icon"></i>
                    Consultas
                </a>

                <a href="{{ route('especialidades.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 {{ request()->routeIs('especialidades.*') ? 'active' : '' }}">
                    <i class="fas fa-stethoscope w-5 text-center text-gray-500 dark:text-gray-400 sidebar-icon"></i>
                    Especialidades
                </a>

                <a href="{{ route('agenda.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 {{ request()->routeIs('agenda.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt w-5 text-center text-gray-500 dark:text-gray-400 sidebar-icon"></i>
                    Agenda
                </a>

                <div class="border-t border-gray-200 dark:border-gray-700 my-4"></div>

                <a href="#"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-blue-900/20">
                    <i class="fas fa-cog w-5 text-center text-gray-500 dark:text-gray-400 sidebar-icon"></i>
                    Configurações
                </a>
            </nav>

            <div class="p-4 border-t border-gray-100 dark:border-gray-700 text-xs text-gray-500 dark:text-gray-400">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                    <span>Sistema operacional</span>
                </div>
                <span class="block mt-1">v2.0 • HIPAA</span>
            </div>
        </aside>

        <!-- CONTEÚDO PRINCIPAL -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Navbar -->
            <header class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm shadow-sm border-b border-gray-100 dark:border-gray-700 px-6 py-3 flex items-center justify-between sticky top-0 z-10">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-white">
                    @yield('header', 'Dashboard')
                </h2>

                <div class="flex items-center gap-4">
                    <button class="relative text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition">
                        <i class="fas fa-bell text-lg"></i>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center">3</span>
                    </button>

                    <!-- Dropdown sem Alpine (usando CSS puro) -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-2 focus:outline-none group">
                            <div class="avatar-circle">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white transition">
                                {{ Auth::user()->name }}
                            </span>
                            <i class="fas fa-chevron-down text-xs text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300 transition"></i>
                        </button>

                        <div x-show="open" @click.away="open = false" class="dropdown-menu absolute right-0 mt-2 z-50 origin-top-right">
                            <a href="#" class="dropdown-item">
                                <i class="fas fa-user-circle w-5 text-gray-400"></i>
                                Meu Perfil
                            </a>
                            <a href="#" class="dropdown-item">
                                <i class="fas fa-cog w-5 text-gray-400"></i>
                                Configurações
                            </a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item danger w-full text-left">
                                    <i class="fas fa-sign-out-alt w-5 text-red-500"></i>
                                    Sair
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-6">
                @yield('content')
            </main>

        </div>
    </div>

    <!-- Alpine.js (carregado de forma assíncrona para não bloquear) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('scripts')
</body>
</html>