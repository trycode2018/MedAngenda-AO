@extends('layouts.app')

@section('header', 'Detalhes do Paciente')

@section('content')

<div class="max-w-4xl mx-auto">
    <!-- Card principal -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        
        <!-- Cabeçalho do card -->
        <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-2xl font-bold shadow-md shadow-blue-500/20">
                    {{ substr($paciente->nome, 0, 1) }}
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $paciente->nome }}</h3>
                    <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                        <span><i class="fas fa-id-card mr-1"></i> #{{ $paciente->id }}</span>
                        <span class="w-1 h-1 bg-gray-300 dark:bg-gray-600 rounded-full"></span>
                        <span><i class="fas fa-calendar-plus mr-1"></i> {{ $paciente->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('pacientes.edit', $paciente) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-xl shadow-md shadow-amber-500/20 hover:shadow-amber-500/30 transition-all duration-200">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('pacientes.index') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl transition">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>
        </div>

        <!-- Conteúdo do card -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Nome -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Nome completo</p>
                    <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">{{ $paciente->nome }}</p>
                </div>

                <!-- Sexo -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Sexo</p>
                    <span class="inline-flex px-3 py-1 mt-1 text-sm font-medium rounded-full 
                        @if($paciente->sexo == 'M') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                        @elseif($paciente->sexo == 'F') bg-pink-100 text-pink-700 dark:bg-pink-900/30 dark:text-pink-400
                        @else bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300 @endif">
                        {{ $paciente->sexo }}
                    </span>
                </div>

                <!-- Telefone -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Telefone</p>
                    <p class="text-base text-gray-900 dark:text-white mt-1">
                        <i class="fas fa-phone mr-2 text-gray-400"></i>
                        {{ $paciente->telefone ?? 'Não informado' }}
                    </p>
                </div>

                <!-- WhatsApp -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">WhatsApp</p>
                    <p class="text-base text-gray-900 dark:text-white mt-1">
                        <i class="fab fa-whatsapp mr-2 text-green-500"></i>
                        {{ $paciente->whatsapp ?? 'Não informado' }}
                    </p>
                </div>

                <!-- Email -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Email</p>
                    <p class="text-base text-gray-900 dark:text-white mt-1">
                        <i class="fas fa-envelope mr-2 text-gray-400"></i>
                        {{ $paciente->email ?? 'Não informado' }}
                    </p>
                </div>

                <!-- Data de Nascimento -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Data de Nascimento</p>
                    <p class="text-base text-gray-900 dark:text-white mt-1">
                        <i class="fas fa-calendar mr-2 text-gray-400"></i>
                        {{ $paciente->data_nascimento->format('d/m/Y') }}
                        <span class="text-sm text-gray-500 dark:text-gray-400 ml-1">
                            ({{ $paciente->data_nascimento->age }} anos)
                        </span>
                    </p>
                </div>

                <!-- Endereço (full width) -->
                <div class="md:col-span-2">
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Endereço</p>
                    <p class="text-base text-gray-900 dark:text-white mt-1">
                        <i class="fas fa-map-marker-alt mr-2 text-gray-400"></i>
                        {{ $paciente->endereco ?? 'Não informado' }}
                    </p>
                </div>

                <!-- Canal Preferido -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Canal Preferido</p>
                    <span class="inline-flex px-3 py-1 mt-1 text-sm font-medium rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400">
                        <i class="fas fa-comment-dots mr-1.5"></i>
                        {{ ucfirst($paciente->canal_preferido) }}
                    </span>
                </div>

                <!-- Observações (full width) -->
                <div class="md:col-span-2">
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Observações</p>
                    <div class="mt-1 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            {{ $paciente->observacoes ?? 'Nenhuma observação registada.' }}
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Rodapé com ações extras (opcional) -->
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/30 flex flex-wrap items-center justify-between gap-3">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                <i class="fas fa-clock mr-1"></i> Última atualização: {{ $paciente->updated_at->format('d/m/Y H:i') }}
            </div>
            <form action="{{ route('pacientes.destroy', $paciente) }}" method="POST" class="inline" 
                  onsubmit="return confirm('Tem certeza que deseja excluir este paciente?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 text-sm font-medium transition">
                    <i class="fas fa-trash-alt mr-1"></i> Excluir paciente
                </button>
            </form>
        </div>

    </div>
</div>

@endsection