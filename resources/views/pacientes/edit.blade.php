@extends('layouts.app')

@section('header', 'Editar Paciente')

@section('content')

<div class="max-w-3xl mx-auto">
    <!-- Card do formulário -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 md:p-8">
        
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center text-white shadow-md shadow-amber-500/20">
                <i class="fas fa-user-edit text-lg"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Editar Paciente</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Atualize as informações do paciente</p>
            </div>
        </div>

        <form action="{{ route('pacientes.update', $paciente) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Nome -->
            <div>
                <label for="nome" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Nome completo <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-user"></i>
                    </span>
                    <input type="text" name="nome" id="nome" value="{{ old('nome', $paciente->nome) }}" 
                           class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm placeholder-gray-400 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="Ex: João Silva" required>
                </div>
                @error('nome') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Telefone + WhatsApp -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="telefone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telefone</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-phone"></i>
                        </span>
                        <input type="text" name="telefone" id="telefone" value="{{ old('telefone', $paciente->telefone) }}" 
                               class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm placeholder-gray-400 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                               placeholder="+244 9XX XXX XXX">
                    </div>
                </div>
                <div>
                    <label for="whatsapp" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">WhatsApp</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fab fa-whatsapp"></i>
                        </span>
                        <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp', $paciente->whatsapp) }}" 
                               class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm placeholder-gray-400 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                               placeholder="+244 9XX XXX XXX">
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input type="email" name="email" id="email" value="{{ old('email', $paciente->email) }}" 
                           class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm placeholder-gray-400 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="seu@email.com">
                </div>
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Sexo + Data Nascimento -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="sexo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Sexo <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-venus-mars"></i>
                        </span>
                        <select name="sexo" id="sexo" 
                                class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition appearance-none" required>
                            <option value="">Selecione</option>
                            <option value="M" {{ old('sexo', $paciente->sexo) == 'M' ? 'selected' : '' }}>Masculino</option>
                            <option value="F" {{ old('sexo', $paciente->sexo) == 'F' ? 'selected' : '' }}>Feminino</option>
                            <option value="Outro" {{ old('sexo', $paciente->sexo) == 'Outro' ? 'selected' : '' }}>Outro</option>
                        </select>
                        <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 pointer-events-none">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </span>
                    </div>
                    @error('sexo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="data_nascimento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Data de Nascimento <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-calendar"></i>
                        </span>
                        <input type="date" name="data_nascimento" id="data_nascimento" value="{{ old('data_nascimento', $paciente->data_nascimento->format('Y-m-d')) }}" 
                               class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" required>
                    </div>
                    @error('data_nascimento') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Endereço -->
            <div>
                <label for="endereco" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Endereço</label>
                <div class="relative">
                    <span class="absolute top-3 left-3 text-gray-400">
                        <i class="fas fa-map-marker-alt"></i>
                    </span>
                    <textarea name="endereco" id="endereco" rows="2" 
                              class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm placeholder-gray-400 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none">{{ old('endereco', $paciente->endereco) }}</textarea>
                </div>
            </div>

            <!-- Canal Preferido -->
            <div>
                <label for="canal_preferido" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Canal Preferido <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-comment-dots"></i>
                    </span>
                    <select name="canal_preferido" id="canal_preferido" 
                            class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition appearance-none" required>
                        <option value="whatsapp" {{ old('canal_preferido', $paciente->canal_preferido) == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                        <option value="email" {{ old('canal_preferido', $paciente->canal_preferido) == 'email' ? 'selected' : '' }}>Email</option>
                        <option value="telefone" {{ old('canal_preferido', $paciente->canal_preferido) == 'telefone' ? 'selected' : '' }}>Telefone</option>
                        <option value="nenhum" {{ old('canal_preferido', $paciente->canal_preferido) == 'nenhum' ? 'selected' : '' }}>Nenhum</option>
                    </select>
                    <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 pointer-events-none">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </span>
                </div>
                @error('canal_preferido') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Observações -->
            <div>
                <label for="observacoes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observações</label>
                <div class="relative">
                    <span class="absolute top-3 left-3 text-gray-400">
                        <i class="fas fa-sticky-note"></i>
                    </span>
                    <textarea name="observacoes" id="observacoes" rows="3" 
                              class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm placeholder-gray-400 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none">{{ old('observacoes', $paciente->observacoes) }}</textarea>
                </div>
            </div>

            <!-- Botões -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                <a href="{{ route('pacientes.index') }}" 
                   class="px-6 py-2.5 text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl font-medium transition">
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 transition-all duration-200 transform hover:scale-[1.02]">
                    <i class="fas fa-save mr-2"></i> Atualizar
                </button>
            </div>

        </form>
    </div>
</div>

@endsection