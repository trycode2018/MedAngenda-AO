@extends('layouts.app')

@section('header', 'Agenda Médica')

@section('content')

<!-- Cabeçalho com navegação -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $dataFormatada }}</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400">Visualize e gerencie as consultas do dia</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('agenda.index', ['data' => $dataAnterior, 'medico_id' => $medicoId]) }}" 
           class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl transition">
            <i class="fas fa-chevron-left text-xs"></i> Anterior
        </a>
        <a href="{{ route('agenda.index', ['data' => now()->toDateString(), 'medico_id' => $medicoId]) }}" 
           class="inline-flex items-center gap-1.5 px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl shadow-md shadow-blue-500/20 hover:shadow-blue-500/30 transition">
            <i class="fas fa-calendar-day"></i> Hoje
        </a>
        <a href="{{ route('agenda.index', ['data' => $dataProxima, 'medico_id' => $medicoId]) }}" 
           class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl transition">
            Próximo <i class="fas fa-chevron-right text-xs"></i>
        </a>
    </div>
</div>

<!-- Filtro por médico (design premium) -->
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 mb-6">
    <form method="GET" action="{{ route('agenda.index') }}" class="flex flex-wrap items-end gap-4">
        <input type="hidden" name="data" value="{{ $dataAtual }}">
        <div class="flex-1 min-w-[200px]">
            <label for="medico_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                <i class="fas fa-user-md mr-1 text-gray-400"></i> Médico
            </label>
            <select name="medico_id" id="medico_id" 
                    class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition appearance-none pr-10">
                <option value="">Todos</option>
                @foreach($medicos as $medico)
                    <option value="{{ $medico->id }}" {{ $medicoId == $medico->id ? 'selected' : '' }}>
                        {{ $medico->nome }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2 self-end pb-0.5">
            <button type="submit" 
                    class="px-5 py-2.5 bg-gray-800 dark:bg-gray-700 hover:bg-gray-900 dark:hover:bg-gray-600 text-white font-medium rounded-xl transition">
                <i class="fas fa-filter mr-1"></i> Filtrar
            </button>
            <a href="{{ route('agenda.index', ['data' => $dataAtual]) }}" 
               class="px-4 py-2.5 text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 transition">
                <i class="fas fa-times mr-1"></i> Limpar
            </a>
        </div>
    </form>
</div>

<!-- Lista de consultas do dia -->
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    @if($consultas->count())
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
            @foreach($consultas as $consulta)
            <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition duration-150 flex flex-wrap items-center justify-between gap-4">
                <!-- Horário + Paciente -->
                <div class="flex items-center gap-4 min-w-[200px]">
                    <div class="text-center min-w-[60px]">
                        <span class="block text-sm font-semibold text-gray-800 dark:text-white">{{ $consulta->data_hora_inicio->format('H:i') }}</span>
                        <span class="block text-xs text-gray-400 dark:text-gray-500">- {{ $consulta->data_hora_fim->format('H:i') }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-semibold text-sm shadow-md shadow-blue-500/20 flex-shrink-0">
                            {{ substr($consulta->paciente->nome ?? '?', 0, 1) }}
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 dark:text-white text-sm">
                                {{ $consulta->paciente->nome ?? 'Paciente removido' }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                <i class="fas fa-user-md mr-1"></i> {{ $consulta->medico->nome ?? 'Médico removido' }}
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Status + Ações -->
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-full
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
                    <div class="flex items-center gap-1">
                        <a href="{{ route('consultas.show', $consulta) }}" 
                           class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition" 
                           title="Ver consulta">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('consultas.edit', $consulta) }}" 
                           class="p-2 text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/30 rounded-lg transition" 
                           title="Editar consulta">
                            <i class="fas fa-edit"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="p-12 text-center">
            <div class="flex flex-col items-center gap-3 text-gray-500 dark:text-gray-400">
                <div class="w-20 h-20 rounded-2xl bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                    <i class="fas fa-calendar-day text-4xl opacity-40"></i>
                </div>
                <p class="text-sm font-medium">Nenhuma consulta agendada para este dia</p>
                <a href="{{ route('consultas.create') }}" class="text-sm text-blue-600 hover:underline">Agendar nova consulta</a>
            </div>
        </div>
    @endif
</div>

<!-- Resumo do dia (cards premium) -->
<div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
    <!-- Total -->
    <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 text-center hover:shadow-md transition-all duration-200 hover:-translate-y-0.5">
        <div class="flex items-center justify-center gap-2 text-gray-500 dark:text-gray-400">
            <i class="fas fa-list-ul text-gray-400"></i>
            <span class="text-sm font-medium">Total</span>
        </div>
        <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $consultas->count() }}</p>
    </div>

    <!-- Confirmadas -->
    <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 text-center hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 hover:border-blue-200 dark:hover:border-blue-800">
        <div class="flex items-center justify-center gap-2 text-blue-600 dark:text-blue-400">
            <i class="fas fa-check-circle"></i>
            <span class="text-sm font-medium">Confirmadas</span>
        </div>
        <p class="text-3xl font-bold text-blue-600 dark:text-blue-400 mt-1">{{ $consultas->where('status', 'confirmada')->count() }}</p>
    </div>

    <!-- Realizadas -->
    <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 text-center hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 hover:border-emerald-200 dark:hover:border-emerald-800">
        <div class="flex items-center justify-center gap-2 text-emerald-600 dark:text-emerald-400">
            <i class="fas fa-check-double"></i>
            <span class="text-sm font-medium">Realizadas</span>
        </div>
        <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ $consultas->where('status', 'realizada')->count() }}</p>
    </div>

    <!-- Canceladas -->
    <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 text-center hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 hover:border-red-200 dark:hover:border-red-800">
        <div class="flex items-center justify-center gap-2 text-red-600 dark:text-red-400">
            <i class="fas fa-times-circle"></i>
            <span class="text-sm font-medium">Canceladas</span>
        </div>
        <p class="text-3xl font-bold text-red-600 dark:text-red-400 mt-1">{{ $consultas->where('status', 'cancelada')->count() }}</p>
    </div>
</div>

<!-- Ação rápida -->
<div class="mt-6 flex justify-end">
    <a href="{{ route('consultas.create') }}" 
       class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 transition-all duration-200 transform hover:scale-[1.02]">
        <i class="fas fa-plus-circle"></i>
        Nova Consulta
    </a>
</div>

@endsection