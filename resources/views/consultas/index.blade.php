@extends('layouts.app')

@section('header', 'Consultas')

@section('content')

<!-- Cabeçalho com contador e botão -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Consultas</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400">Gerencie todas as consultas agendadas</p>
    </div>
    <a href="{{ route('consultas.create') }}" 
       class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 transition-all duration-200 transform hover:scale-[1.02]">
        <i class="fas fa-plus-circle"></i>
        Nova Consulta
    </a>
</div>

<!-- Filtros (design premium) -->
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 mb-6">
    <form method="GET" action="{{ route('consultas.index') }}" class="flex flex-wrap items-end gap-4">
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                <i class="fas fa-circle mr-1 text-gray-400"></i> Status
            </label>
            <select name="status" id="status" 
                    class="px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition appearance-none pr-10">
                <option value="">Todos</option>
                <option value="agendada" {{ request('status') == 'agendada' ? 'selected' : '' }}>Agendada</option>
                <option value="confirmada" {{ request('status') == 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                <option value="realizada" {{ request('status') == 'realizada' ? 'selected' : '' }}>Realizada</option>
                <option value="cancelada" {{ request('status') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                <option value="falta" {{ request('status') == 'falta' ? 'selected' : '' }}>Falta</option>
            </select>
        </div>
        <div>
            <label for="paciente_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                <i class="fas fa-user mr-1 text-gray-400"></i> Paciente
            </label>
            <select name="paciente_id" id="paciente_id" 
                    class="px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition appearance-none pr-10">
                <option value="">Todos</option>
                @foreach(\App\Models\Paciente::orderBy('nome')->get() as $p)
                    <option value="{{ $p->id }}" {{ request('paciente_id') == $p->id ? 'selected' : '' }}>{{ $p->nome }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="data_inicio" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                <i class="fas fa-calendar-start mr-1 text-gray-400"></i> Data Início
            </label>
            <input type="date" name="data_inicio" id="data_inicio" value="{{ request('data_inicio') }}" 
                   class="px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
        </div>
        <div>
            <label for="data_fim" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                <i class="fas fa-calendar-end mr-1 text-gray-400"></i> Data Fim
            </label>
            <input type="date" name="data_fim" id="data_fim" value="{{ request('data_fim') }}" 
                   class="px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
        </div>
        <div class="flex items-center gap-2 self-end pb-0.5">
            <button type="submit" 
                    class="px-5 py-2.5 bg-gray-800 dark:bg-gray-700 hover:bg-gray-900 dark:hover:bg-gray-600 text-white font-medium rounded-xl transition">
                <i class="fas fa-filter mr-1"></i> Filtrar
            </button>
            <a href="{{ route('consultas.index') }}" 
               class="px-4 py-2.5 text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 transition">
                <i class="fas fa-times mr-1"></i> Limpar
            </a>
        </div>
    </form>
</div>

<!-- Tabela -->
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700/50">
                <tr>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Paciente</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Médico</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Início</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Fim</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Ações</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-100 dark:divide-gray-700">
                @forelse ($consultas as $consulta)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition duration-150">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-semibold text-sm shadow-md shadow-blue-500/20 flex-shrink-0">
                                {{ substr($consulta->paciente?->nome ?? '?', 0, 1) }}
                            </div>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $consulta->paciente?->nome ?? 'Removido' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                        <i class="fas fa-user-md mr-1.5 text-gray-400"></i> {{ $consulta->medico?->nome ?? 'Removido' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                        <i class="fas fa-calendar mr-1.5 text-gray-400"></i> {{ $consulta->data_hora_inicio->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                        <i class="fas fa-clock mr-1.5 text-gray-400"></i> {{ $consulta->data_hora_fim->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium rounded-full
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
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="{{ route('consultas.show', $consulta) }}" 
                               class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition" 
                               title="Ver">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('consultas.edit', $consulta) }}" 
                               class="p-2 text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/30 rounded-lg transition" 
                               title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('consultas.destroy', $consulta) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="p-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition"
                                        title="Excluir"
                                        onclick="return confirm('Tem certeza que deseja excluir esta consulta?')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center gap-2 text-gray-500 dark:text-gray-400">
                            <i class="fas fa-calendar-day text-4xl opacity-30"></i>
                            <p class="text-sm font-medium">Nenhuma consulta encontrada</p>
                            <a href="{{ route('consultas.create') }}" class="text-sm text-blue-600 hover:underline">Agendar primeira consulta</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Paginação -->
<div class="mt-6 flex justify-end">
    {{ $consultas->appends(request()->query())->links() }}
</div>

@endsection