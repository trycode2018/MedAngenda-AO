<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MedAgenda AO — Entrar</title>
    <!-- TailwindCSS via CDN (versão 3.4) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />
    <!-- Heroicons (via CDN) para ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <style>
        /* Apenas para garantir que a fonte Inter seja aplicada e pequenos ajustes */
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Transição suave para elementos interativos */
        .input-focus-transition {
            transition: all 0.2s ease;
        }
        /* Efeito glass personalizado (não disponível no Tailwind nativo) */
        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        /* Gradiente para o botão */
        .btn-gradient {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        }
        .btn-gradient:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        }
        /* Badge de segurança */
        .badge-shield {
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }
    </style>
</head>
<body>

    <!-- Container principal -->
    <div class="min-h-screen w-full flex items-center justify-center bg-white lg:bg-gray-50 p-4 lg:p-0">

        <!-- Card principal: duas colunas (desktop) -->
        <div class="w-full max-w-6xl bg-white lg:bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col lg:flex-row">

            <!-- COLUNA ESQUERDA: Formulário (60% em desktop) -->
            <div class="w-full lg:w-3/5 p-8 sm:p-10 lg:p-12 xl:p-14 flex flex-col justify-center order-2 lg:order-1">

                <!-- Logo + nome -->
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white shadow-md">
                        <i class="fas fa-heartbeat text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold tracking-tight text-gray-900">MedAgenda</span>
                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">AO</span>
                </div>

                <!-- Boas-vindas -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Bem-vindo de volta</h1>
                    <p class="text-gray-500 text-sm mt-1.5">Acesse sua conta para gerenciar sua clínica</p>
                </div>

                <!-- Formulário -->
                <form action="#" method="POST" class="space-y-5">

                    <!-- Campo Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <i class="fas fa-envelope text-sm"></i>
                            </span>
                            <input type="email" id="email" name="email" placeholder="seu@email.com"
                                class="w-full pl-9 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" />
                        </div>
                    </div>

                    <!-- Campo Senha + Toggle -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label for="password" class="block text-sm font-medium text-gray-700">Senha</label>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <i class="fas fa-lock text-sm"></i>
                            </span>
                            <input type="password" id="password" name="password" placeholder="••••••••"
                                class="w-full pl-9 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" />
                            <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <i id="eye-icon" class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Lembrar-me + Esqueceu a senha -->
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2 text-gray-600">
                            <input type="checkbox" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" />
                            Lembrar-me
                        </label>
                        <a href="#" class="text-blue-600 font-medium hover:text-blue-700 transition">Esqueceu a senha?</a>
                    </div>

                    <!-- Botão Entrar -->
                    <button type="submit"
                        class="w-full py-3.5 px-4 btn-gradient text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Entrar
                    </button>

                    <!-- Link para registo -->
                    <p class="text-center text-sm text-gray-500">
                        Ainda não tem conta?
                        <a href="#" class="text-blue-600 font-medium hover:text-blue-700 transition">Criar conta</a>
                    </p>
                </form>

                <!-- Indicador de segurança (confiança) -->
                <div class="mt-6 flex items-center justify-center gap-2 text-xs text-gray-400">
                    <i class="fas fa-lock text-green-500"></i>
                    <span>Dados protegidos com criptografia SSL</span>
                    <span class="w-px h-4 bg-gray-300 mx-2"></span>
                    <i class="fas fa-shield-alt text-green-500"></i>
                    <span>Segurança de nível hospitalar</span>
                </div>

            </div>

            <!-- COLUNA DIREITA: Hero visual (40% em desktop) -->
            <div class="w-full lg:w-2/5 bg-gradient-to-br from-blue-600 via-indigo-700 to-purple-800 p-8 lg:p-10 flex items-center justify-center relative order-1 lg:order-2 min-h-[300px] lg:min-h-full">

                <!-- Conteúdo central com glassmorphism -->
                <div class="relative z-10 w-full max-w-xs mx-auto space-y-6 text-white">

                    <!-- Badge superior -->
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full border border-white/10">v2.0 • HIPAA</span>
                        <span class="text-xs bg-emerald-400/20 backdrop-blur-sm px-3 py-1 rounded-full border border-emerald-400/30 text-emerald-200">100% seguro</span>
                    </div>

                    <!-- Título da hero -->
                    <div>
                        <h2 class="text-2xl font-bold leading-tight">Gestão hospitalar <br /> <span class="text-blue-200">inteligente</span></h2>
                        <p class="text-sm text-blue-100/80 mt-1">Plataforma utilizada por +120 clínicas em Angola</p>
                    </div>

                    <!-- Cards flutuantes (glass) -->
                    <div class="space-y-3 mt-4">
                        <!-- Card 1 -->
                        <div class="glass-card rounded-2xl p-4 flex items-center gap-4 shadow-xl">
                            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white">
                                <i class="fas fa-user-md text-lg"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium">Médicos ativos</p>
                                <p class="text-2xl font-bold">142</p>
                            </div>
                        </div>
                        <!-- Card 2 -->
                        <div class="glass-card rounded-2xl p-4 flex items-center gap-4 shadow-xl">
                            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white">
                                <i class="fas fa-calendar-check text-lg"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium">Consultas hoje</p>
                                <p class="text-2xl font-bold">87</p>
                            </div>
                        </div>
                        <!-- Card 3 -->
                        <div class="glass-card rounded-2xl p-4 flex items-center gap-4 shadow-xl">
                            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white">
                                <i class="fas fa-clock text-lg"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium">Tempo médio</p>
                                <p class="text-2xl font-bold">24 min</p>
                            </div>
                        </div>
                    </div>

                    <!-- Ícone decorativo (elemento médico) -->
                    <div class="flex justify-center mt-2 opacity-60">
                        <i class="fas fa-heartbeat text-5xl text-white/30"></i>
                    </div>

                    <!-- Mensagem de confiança (rodapé da hero) -->
                    <div class="text-xs text-blue-200/70 text-center border-t border-white/10 pt-3">
                        <i class="fas fa-check-circle mr-1"></i> Plataforma certificada pela OMS
                    </div>

                </div>

                <!-- Fundo decorativo: círculos e padrões (apenas visual) -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-blue-400/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-purple-400/20 rounded-full blur-3xl translate-y-1/3 -translate-x-1/3"></div>

            </div>

        </div>

    </div>

    <!-- Script toggle password (micro-interação) -->
    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

</body>
</html>