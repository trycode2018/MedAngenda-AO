<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MedAgenda AO — Gestão Hospitalar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .btn-gradient {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        }
        .btn-gradient:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        }
        .btn-outline {
            border: 1px solid rgba(255,255,255,0.3);
            background: transparent;
        }
        .btn-outline:hover {
            background: rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>

    <!-- Container principal -->
    <div class="min-h-screen w-full bg-gradient-to-br from-blue-50 via-white to-teal-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 flex flex-col">

        <!-- NAVBAR (opcional, apenas com logo e botão login) -->
        <nav class="w-full max-w-7xl mx-auto px-4 sm:px-6 py-5 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white shadow-md">
                    <i class="fas fa-heartbeat text-lg"></i>
                </div>
                <span class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">MedAgenda</span>
                <span class="text-xs font-semibold text-blue-600 bg-blue-50 dark:bg-blue-900/30 dark:text-blue-300 px-2 py-0.5 rounded-full">AO</span>
            </div>
            <div>
                <a href="{{ route('login') }}" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 transition mr-4">Entrar</a>
            </div>
        </nav>

        <!-- HERO SECTION (duas colunas) -->
        <div class="flex-1 flex items-center justify-center p-4 sm:p-8">
            <div class="w-full max-w-6xl bg-white/60 dark:bg-gray-800/60 backdrop-blur-lg rounded-3xl shadow-2xl overflow-hidden border border-white/20 dark:border-gray-700/30 flex flex-col lg:flex-row">

                <!-- Coluna esquerda: conteúdo principal -->
                <div class="w-full lg:w-3/5 p-8 sm:p-10 lg:p-14 flex flex-col justify-center order-2 lg:order-1">

                    <!-- Slogan / Badge -->
                    <div class="inline-flex items-center gap-2 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300 text-xs font-medium px-3 py-1 rounded-full w-fit mb-6">
                        <i class="fas fa-shield-alt text-xs"></i>
                        <span>Plataforma certificada</span>
                    </div>

                    <!-- Título principal -->
                    <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 dark:text-white leading-tight tracking-tight">
                        Gestão hospitalar <br />
                        <span class="text-blue-600 dark:text-blue-400">inteligente e segura</span>
                    </h1>

                    <p class="mt-4 text-lg text-gray-600 dark:text-gray-300 max-w-md">
                        Controle consultas, pacientes, médicos e muito mais com a plataforma que já é referência em Angola.
                    </p>

                    <!-- Botões de ação -->
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ route('login') }}" class="px-8 py-3.5 btn-gradient text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:scale-[1.02] flex items-center gap-2">
                            <i class="fas fa-arrow-right"></i> Acessar sistema
                        </a>
                        <a href="#" class="px-8 py-3.5 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 font-semibold rounded-xl shadow-sm border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition flex items-center gap-2">
                            <i class="fas fa-play-circle text-blue-500"></i> Ver demonstração
                        </a>
                    </div>

                    <!-- Selo de confiança -->
                    <div class="mt-8 flex items-center gap-6 text-sm text-gray-500 dark:text-gray-400">
                        <span class="flex items-center gap-1"><i class="fas fa-check-circle text-green-500"></i> +120 clínicas</span>
                        <span class="flex items-center gap-1"><i class="fas fa-check-circle text-green-500"></i> 100% seguro</span>
                        <span class="flex items-center gap-1"><i class="fas fa-check-circle text-green-500"></i> Suporte 24/7</span>
                    </div>

                </div>

                <!-- Coluna direita: destaque visual (glass cards com estatísticas) -->
                <div class="w-full lg:w-2/5 bg-gradient-to-br from-blue-600 via-indigo-700 to-purple-800 p-8 lg:p-10 flex items-center justify-center relative order-1 lg:order-2 min-h-[280px] lg:min-h-full">

                    <div class="relative z-10 w-full max-w-xs mx-auto space-y-5 text-white">

                        <!-- Badge superior -->
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full border border-white/10">v2.0 • HIPAA</span>
                            <span class="text-xs bg-emerald-400/20 backdrop-blur-sm px-3 py-1 rounded-full border border-emerald-400/30 text-emerald-200">+120 clínicas</span>
                        </div>

                        <!-- Título da hero -->
                        <div>
                            <h2 class="text-2xl font-bold leading-tight">Tudo que você precisa<br /><span class="text-blue-200">em um só lugar</span></h2>
                            <p class="text-sm text-blue-100/80 mt-1">Acompanhe indicadores em tempo real</p>
                        </div>

                        <!-- Cards flutuantes (glass) -->
                        <div class="space-y-3 mt-2">
                            <div class="glass-card rounded-2xl p-4 flex items-center gap-4 shadow-xl">
                                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                                    <i class="fas fa-user-md text-lg"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium">Médicos ativos</p>
                                    <p class="text-2xl font-bold">142</p>
                                </div>
                            </div>
                            <div class="glass-card rounded-2xl p-4 flex items-center gap-4 shadow-xl">
                                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                                    <i class="fas fa-calendar-check text-lg"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium">Consultas hoje</p>
                                    <p class="text-2xl font-bold">87</p>
                                </div>
                            </div>
                            <div class="glass-card rounded-2xl p-4 flex items-center gap-4 shadow-xl">
                                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                                    <i class="fas fa-clock text-lg"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium">Tempo médio</p>
                                    <p class="text-2xl font-bold">24 min</p>
                                </div>
                            </div>
                        </div>

                        <!-- Ícone decorativo -->
                        <div class="flex justify-center mt-1 opacity-60">
                            <i class="fas fa-heartbeat text-4xl text-white/30"></i>
                        </div>

                        <div class="text-xs text-blue-200/70 text-center border-t border-white/10 pt-3">
                            <i class="fas fa-check-circle mr-1"></i> Plataforma certificada pela OMS
                        </div>
                    </div>

                    <!-- Fundo decorativo -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-blue-400/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-purple-400/20 rounded-full blur-3xl translate-y-1/3 -translate-x-1/3"></div>

                </div>

            </div>
        </div>

        <!-- FEATURES (cards abaixo do hero, opcional) -->
        <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white/50 dark:bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 shadow-sm border border-white/20 dark:border-gray-700/30 text-center">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Gestão de Pacientes</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Cadastro completo com histórico e prontuário</p>
            </div>
            <div class="bg-white/50 dark:bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 shadow-sm border border-white/20 dark:border-gray-700/30 text-center">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calendar-alt text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Agendamento Inteligente</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Marque, confirme e cancele com facilidade</p>
            </div>
            <div class="bg-white/50 dark:bg-gray-800/50 backdrop-blur-sm rounded-2xl p-6 shadow-sm border border-white/20 dark:border-gray-700/30 text-center">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-chart-line text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Dashboards e Relatórios</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Acompanhe indicadores e tome decisões</p>
            </div>
        </div>

        <!-- RODAPÉ -->
        <footer class="w-full max-w-7xl mx-auto px-4 sm:px-6 py-6 text-center text-sm text-gray-500 dark:text-gray-400 border-t border-gray-200 dark:border-gray-700 mt-6">
            <div class="flex justify-center items-center gap-4 flex-wrap">
                <span>&copy; {{ date('Y') }} MedAgenda AO. Todos os direitos reservados.</span>
                <span class="w-px h-4 bg-gray-300 dark:bg-gray-600"></span>
                <span><i class="fas fa-lock text-green-500 mr-1"></i> Segurança de nível hospitalar</span>
                <span class="w-px h-4 bg-gray-300 dark:bg-gray-600"></span>
                <a href="#" class="hover:text-gray-700 dark:hover:text-gray-300 transition">Termos</a>
                <a href="#" class="hover:text-gray-700 dark:hover:text-gray-300 transition">Privacidade</a>
            </div>
        </footer>

    </div>

</body>
</html>