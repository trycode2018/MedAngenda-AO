@extends('layouts.app')

@section('header', 'Pacientes')

@section('content')

<!-- Cabeçalho com contador e botão -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Pacientes</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400">Gerencie todos os pacientes cadastrados</p>
    </div>
    <a href="{{ route('pacientes.create') }}" 
       class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 transition-all duration-200 transform hover:scale-[1.02]">
        <i class="fas fa-plus-circle"></i>
        Novo Paciente
    </a>
</div>

<!-- Filtros (design premium) -->
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 mb-6">
    <form method="GET" action="{{ route('pacientes.index') }}" class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[180px]">
            <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                <i class="fas fa-search mr-1 text-gray-400"></i> Pesquisar
            </label>
            <input type="text" name="search" id="search" value="{{ request('search') }}" 
                   class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm placeholder-gray-400 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                   placeholder="Nome, telefone ou email...">
        </div>
        <div>
            <label for="sexo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                <i class="fas fa-venus-mars mr-1 text-gray-400"></i> Sexo
            </label>
            <select name="sexo" id="sexo" 
                    class="px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                <option value="">Todos</option>
                <option value="M" {{ request('sexo') == 'M' ? 'selected' : '' }}>Masculino</option>
                <option value="F" {{ request('sexo') == 'F' ? 'selected' : '' }}>Feminino</option>
                <option value="Outro" {{ request('sexo') == 'Outro' ? 'selected' : '' }}>Outro</option>
            </select>
        </div>
        <div class="flex items-center gap-2 self-end pb-0.5">
            <button type="submit" 
                    class="px-5 py-2.5 bg-gray-800 dark:bg-gray-700 hover:bg-gray-900 dark:hover:bg-gray-600 text-white font-medium rounded-xl transition">
                <i class="fas fa-filter mr-1"></i> Filtrar
            </button>
            <a href="{{ route('pacientes.index') }}" 
               class="px-4 py-2.5 text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 transition">
                <i class="fas fa-times mr-1"></i> Limpar
            </a>
        </div>
    </form>
</div>

<!-- Tabela (design premium) -->
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700/50">
                <tr>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nome</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Telefone</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Sexo</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nascimento</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Ações</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-100 dark:divide-gray-700">
                @forelse ($pacientes as $paciente)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition duration-150">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-semibold text-sm shadow-md shadow-blue-500/20">
                                {{ substr($paciente->nome, 0, 1) }}
                            </div>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $paciente->nome }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                        <i class="fas fa-phone mr-1.5 text-gray-400"></i> {{ $paciente->telefone ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                        <i class="fas fa-envelope mr-1.5 text-gray-400"></i> {{ $paciente->email ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full 
                            @if($paciente->sexo == 'M') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                            @elseif($paciente->sexo == 'F') bg-pink-100 text-pink-700 dark:bg-pink-900/30 dark:text-pink-400
                            @else bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300 @endif">
                            {{ $paciente->sexo }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                        <i class="fas fa-calendar mr-1.5 text-gray-400"></i> {{ $paciente->data_nascimento->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="{{ route('pacientes.show', $paciente) }}" 
                               class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition" 
                               title="Ver">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('pacientes.edit', $paciente) }}" 
                               class="p-2 text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/30 rounded-lg transition" 
                               title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('pacientes.destroy', $paciente) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="p-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition"
                                        title="Excluir"
                                        onclick="return confirm('Tem certeza que deseja excluir este paciente?')">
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
                            <i class="fas fa-users text-4xl opacity-30"></i>
                            <p class="text-sm font-medium">Nenhum paciente encontrado</p>
                            <a href="{{ route('pacientes.create') }}" class="text-sm text-blue-600 hover:underline">Cadastrar primeiro paciente</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Paginação (melhorada visualmente) -->
<div class="mt-6 flex justify-end">
    {{ $pacientes->appends(request()->query())->links() }}
</div>

@endsection