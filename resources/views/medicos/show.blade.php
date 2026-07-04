@extends('layouts.app')

@section('header', 'Detalhes do Médico')

@section('content')

<div class="max-w-4xl mx-auto">
    <!-- Card principal -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        
        <!-- Cabeçalho do card -->
        <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center text-white text-2xl font-bold shadow-md shadow-emerald-500/20">
                    {{ substr($medico->nome, 0, 1) }}
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $medico->nome }}</h3>
                    <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                        <span><i class="fas fa-id-card mr-1"></i> {{ $medico->crm }}</span>
                        <span class="w-1 h-1 bg-gray-300 dark:bg-gray-600 rounded-full"></span>
                        <span><i class="fas fa-calendar-plus mr-1"></i> {{ $medico->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('medicos.edit', $medico) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-xl shadow-md shadow-amber-500/20 hover:shadow-amber-500/30 transition-all duration-200">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('medicos.index') }}" 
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
                    <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">{{ $medico->nome }}</p>
                </div>

                <!-- CRM -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">CRM</p>
                    <p class="text-base font-mono text-gray-900 dark:text-white mt-1">{{ $medico->crm }}</p>
                </div>

                <!-- Especialidade -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Especialidade</p>
                    <span class="inline-flex px-3 py-1 mt-1 text-sm font-medium rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400">
                        <i class="fas fa-stethoscope mr-1.5"></i>
                        {{ $medico->especialidade->nome ?? '-' }}
                    </span>
                </div>

                <!-- Estado -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Estado</p>
                    <span class="inline-flex px-3 py-1 mt-1 text-sm font-medium rounded-full 
                        {{ $medico->estado == 'ativo' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' }}">
                        <i class="fas fa-circle text-[6px] mr-1.5 self-center {{ $medico->estado == 'ativo' ? 'text-emerald-500' : 'text-red-500' }}"></i>
                        {{ ucfirst($medico->estado) }}
                    </span>
                </div>

                <!-- Telefone -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Telefone</p>
                    <p class="text-base text-gray-900 dark:text-white mt-1">
                        <i class="fas fa-phone mr-2 text-gray-400"></i>
                        {{ $medico->telefone ?? 'Não informado' }}
                    </p>
                </div>

                <!-- Email -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Email</p>
                    <p class="text-base text-gray-900 dark:text-white mt-1">
                        <i class="fas fa-envelope mr-2 text-gray-400"></i>
                        {{ $medico->email ?? 'Não informado' }}
                    </p>
                </div>

            </div>
        </div>

        <!-- Rodapé com ações extras -->
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/30 flex flex-wrap items-center justify-between gap-3">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                <i class="fas fa-clock mr-1"></i> Última atualização: {{ $medico->updated_at->format('d/m/Y H:i') }}
            </div>
            <form action="{{ route('medicos.destroy', $medico) }}" method="POST" class="inline" 
                  onsubmit="return confirm('Tem certeza que deseja excluir este médico?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 text-sm font-medium transition">
                    <i class="fas fa-trash-alt mr-1"></i> Excluir médico
                </button>
            </form>
        </div>

    </div>
</div>

@endsection