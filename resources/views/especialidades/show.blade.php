@extends('layouts.app')

@section('header', 'Detalhes da Especialidade')

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        
        <!-- Cabeçalho -->
        <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-2xl font-bold shadow-md shadow-indigo-500/20">
                    {{ substr($especialidade->nome, 0, 1) }}
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $especialidade->nome }}</h3>
                    <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                        <span><i class="fas fa-tag mr-1"></i> {{ $especialidade->slug }}</span>
                        <span class="w-1 h-1 bg-gray-300 dark:bg-gray-600 rounded-full"></span>
                        <span><i class="fas fa-calendar-plus mr-1"></i> {{ $especialidade->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('especialidades.edit', $especialidade) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-xl shadow-md shadow-amber-500/20 hover:shadow-amber-500/30 transition-all duration-200">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('especialidades.index') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl transition">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>
        </div>

        <!-- Conteúdo -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nome -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Nome</p>
                    <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">{{ $especialidade->nome }}</p>
                </div>

                <!-- Slug -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Slug</p>
                    <p class="text-base font-mono text-gray-900 dark:text-white mt-1">{{ $especialidade->slug }}</p>
                </div>

                <!-- Descrição (full width) -->
                <div class="md:col-span-2">
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Descrição</p>
                    <div class="mt-1 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            {{ $especialidade->descricao ?? 'Nenhuma descrição registada.' }}
                        </p>
                    </div>
                </div>

                <!-- Médicos associados (full width) -->
                <div class="md:col-span-2">
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Médicos com esta especialidade</p>
                    @if($especialidade->medicos->count())
                        <ul class="mt-2 space-y-1.5">
                            @foreach($especialidade->medicos as $medico)
                                <li class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                    <span class="w-2 h-2 bg-indigo-400 rounded-full"></span>
                                    {{ $medico->nome }}
                                    <span class="text-xs text-gray-400 dark:text-gray-500 font-mono">({{ $medico->crm }})</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Nenhum médico associado a esta especialidade.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Rodapé -->
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/30 flex flex-wrap items-center justify-between gap-3">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                <i class="fas fa-clock mr-1"></i> Última atualização: {{ $especialidade->updated_at->format('d/m/Y H:i') }}
            </div>
            <form action="{{ route('especialidades.destroy', $especialidade) }}" method="POST" class="inline" 
                  onsubmit="return confirm('Tem certeza que deseja excluir esta especialidade?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 text-sm font-medium transition">
                    <i class="fas fa-trash-alt mr-1"></i> Excluir especialidade
                </button>
            </form>
        </div>

    </div>
</div>

@endsection