@extends('layouts.app')

@section('header', 'Detalhes da Consulta')

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        
        <!-- Cabeçalho -->
        <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-2xl font-bold shadow-md shadow-blue-500/20">
                    {{ substr($consulta->paciente?->nome ?? '?', 0, 1) }}
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $consulta->paciente?->nome ?? 'Paciente removido' }}</h3>
                    <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                        <span><i class="fas fa-user-md mr-1"></i> {{ $consulta->medico?->nome ?? 'Médico removido' }}</span>
                        <span class="w-1 h-1 bg-gray-300 dark:bg-gray-600 rounded-full"></span>
                        <span><i class="fas fa-calendar mr-1"></i> {{ $consulta->data_hora_inicio->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('consultas.edit', $consulta) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-xl shadow-md shadow-amber-500/20 hover:shadow-amber-500/30 transition-all duration-200">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('consultas.index') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl transition">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>
        </div>

        <!-- Conteúdo -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Paciente -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Paciente</p>
                    <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">{{ $consulta->paciente?->nome ?? 'Paciente removido' }}</p>
                </div>

                <!-- Médico -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Médico</p>
                    <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">{{ $consulta->medico?->nome ?? 'Médico removido' }}</p>
                </div>

                <!-- Data/Hora Início -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Data/Hora Início</p>
                    <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">
                        <i class="fas fa-calendar-start mr-2 text-gray-400"></i>
                        {{ $consulta->data_hora_inicio->format('d/m/Y H:i') }}
                    </p>
                </div>

                <!-- Data/Hora Fim -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Data/Hora Fim</p>
                    <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">
                        <i class="fas fa-calendar-end mr-2 text-gray-400"></i>
                        {{ $consulta->data_hora_fim->format('d/m/Y H:i') }}
                    </p>
                </div>

                <!-- Status -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Status</p>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 mt-1 text-sm font-medium rounded-full
                        @if($consulta->status == 'agendada') bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400
                        @elseif($consulta->status == 'confirmada') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                        @elseif($consulta->status == 'realizada') bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400
                        @elseif($consulta->status == 'cancelada') bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400
                        @else bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-400 @endif">
                        <span class="w-1.5 h-1.5 rounded-full
                            @if($consulta->status == 'agendada') bg-yellow-500
                            @elseif($consulta->status == 'confirmada') bg-blue-500
                            @elseif($consulta->status == 'realizada') bg-emerald-500
                            @elseif($consulta->status == 'cancelada') bg-red-500
                            @else bg-gray-500 @endif">
                        </span>
                        {{ ucfirst($consulta->status) }}
                    </span>
                </div>

                <!-- Observações -->
                <div>
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Observações</p>
                    <div class="mt-1 p-2.5 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <p class="text-sm text-gray-700 dark:text-gray-300">{{ $consulta->observacoes ?? 'Nenhuma observação registada.' }}</p>
                    </div>
                </div>

                <!-- Motivo do Cancelamento (aparece apenas se cancelada) -->
                @if($consulta->status == 'cancelada')
                <div class="md:col-span-2">
                    <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Motivo do Cancelamento</p>
                    <div class="mt-1 p-2.5 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800/30 rounded-lg">
                        <p class="text-sm text-red-700 dark:text-red-300">{{ $consulta->motivo_cancelamento ?? 'Motivo não informado' }}</p>
                    </div>
                </div>
                @endif

            </div>
        </div>

        <!-- Rodapé -->
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/30 flex flex-wrap items-center justify-between gap-3">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                <i class="fas fa-clock mr-1"></i> Última atualização: {{ $consulta->updated_at->format('d/m/Y H:i') }}
            </div>
            <form action="{{ route('consultas.destroy', $consulta) }}" method="POST" class="inline" 
                  onsubmit="return confirm('Tem certeza que deseja excluir esta consulta?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 text-sm font-medium transition">
                    <i class="fas fa-trash-alt mr-1"></i> Excluir consulta
                </button>
            </form>
        </div>

    </div>
</div>

@endsection