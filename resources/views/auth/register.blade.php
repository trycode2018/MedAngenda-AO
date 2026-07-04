<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MedAgenda AO — Registrar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        .btn-gradient {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        }
        .btn-gradient:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        }
        .input-focus {
            transition: all 0.2s ease;
        }
        .badge-shield {
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }
    </style>
</head>
<body>

<div class="min-h-screen w-full flex items-center justify-center bg-white lg:bg-gray-50 p-4 lg:p-0">
    <div class="w-full max-w-6xl bg-white lg:bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col lg:flex-row">

        <!-- COLUNA ESQUERDA: Formulário -->
        <div class="w-full lg:w-3/5 p-8 sm:p-10 lg:p-12 xl:p-14 flex flex-col justify-center order-2 lg:order-1">

            <!-- Logo -->
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white shadow-md">
                    <i class="fas fa-heartbeat text-xl"></i>
                </div>
                <span class="text-2xl font-bold tracking-tight text-gray-900">MedAgenda</span>
                <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">AO</span>
            </div>

            <!-- Título -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Criar nova conta</h1>
                <p class="text-gray-500 text-sm mt-1.5">Preencha os dados para registrar um novo utilizador</p>
            </div>

            <!-- Formulário -->
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Nome -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nome completo</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-user text-sm"></i>
                        </span>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Ex: João Silva"
                            class="w-full pl-9 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" required />
                    </div>
                    @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-envelope text-sm"></i>
                        </span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="seu@email.com"
                            class="w-full pl-9 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" required />
                    </div>
                    @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Senha -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-lock text-sm"></i>
                        </span>
                        <input type="password" id="password" name="password" placeholder="••••••••"
                            class="w-full pl-9 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" required />
                    </div>
                    @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Confirmar senha -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmar senha</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-check-circle text-sm"></i>
                        </span>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••"
                            class="w-full pl-9 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" required />
                    </div>
                </div>

                <!-- Perfil (role) -->
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Perfil</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-user-tag text-sm"></i>
                        </span>
                        <select id="role" name="role"
                            class="w-full pl-9 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 appearance-none">
                            <option value="">Selecione</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role') == $role->id ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                        <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 pointer-events-none">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </span>
                    </div>
                    @error('role') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Botão -->
                <button type="submit"
                    class="w-full py-3.5 px-4 btn-gradient text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Registrar utilizador
                </button>

                <!-- Link para login -->
                <p class="text-center text-sm text-gray-500">
                    Já tem conta?
                    <a href="{{ route('login') }}" class="text-blue-600 font-medium hover:text-blue-700 transition">Fazer login</a>
                </p>
            </form>

            <!-- Badge de segurança -->
            <div class="mt-6 flex items-center justify-center gap-2 text-xs text-gray-400">
                <i class="fas fa-lock text-green-500"></i>
                <span>Dados protegidos com criptografia SSL</span>
                <span class="w-px h-4 bg-gray-300 mx-2"></span>
                <i class="fas fa-shield-alt text-green-500"></i>
                <span>Apenas administradores podem criar conta</span>
            </div>

        </div>

        <!-- COLUNA DIREITA: Hero (estatísticas) -->
        <div class="w-full lg:w-2/5 bg-gradient-to-br from-blue-600 via-indigo-700 to-purple-800 p-8 lg:p-10 flex items-center justify-center relative order-1 lg:order-2 min-h-[300px] lg:min-h-full">

            <div class="relative z-10 w-full max-w-xs mx-auto space-y-6 text-white">

                <!-- Badge -->
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full border border-white/10">v2.0 • HIPAA</span>
                    <span class="text-xs bg-emerald-400/20 backdrop-blur-sm px-3 py-1 rounded-full border border-emerald-400/30 text-emerald-200">Seguro</span>
                </div>

                <!-- Título -->
                <div>
                    <h2 class="text-2xl font-bold leading-tight">Expanda sua equipa <br /> <span class="text-blue-200">com segurança</span></h2>
                    <p class="text-sm text-blue-100/80 mt-1">Adicione médicos, recepcionistas e administradores</p>
                </div>

                <!-- Cards estatísticos (glass) -->
                <div class="space-y-3 mt-4">
                    <div class="glass-card rounded-2xl p-4 flex items-center gap-4 shadow-xl">
                        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white">
                            <i class="fas fa-user-md text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium">Médicos</p>
                            <p class="text-2xl font-bold">142</p>
                        </div>
                    </div>
                    <div class="glass-card rounded-2xl p-4 flex items-center gap-4 shadow-xl">
                        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white">
                            <i class="fas fa-user-nurse text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium">Recepcionistas</p>
                            <p class="text-2xl font-bold">28</p>
                        </div>
                    </div>
                    <div class="glass-card rounded-2xl p-4 flex items-center gap-4 shadow-xl">
                        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white">
                            <i class="fas fa-user-cog text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium">Administradores</p>
                            <p class="text-2xl font-bold">5</p>
                        </div>
                    </div>
                </div>

                <!-- Ícone decorativo -->
                <div class="flex justify-center mt-2 opacity-60">
                    <i class="fas fa-users text-5xl text-white/30"></i>
                </div>

                <!-- Mensagem de confiança -->
                <div class="text-xs text-blue-200/70 text-center border-t border-white/10 pt-3">
                    <i class="fas fa-check-circle mr-1"></i> Apenas administradores podem criar conta
                </div>

            </div>

            <!-- Fundo decorativo -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-blue-400/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-purple-400/20 rounded-full blur-3xl translate-y-1/3 -translate-x-1/3"></div>

        </div>

    </div>
</div>

</body>
</html>