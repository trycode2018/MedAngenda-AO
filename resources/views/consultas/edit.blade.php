@extends('layouts.app')

@section('header', 'Editar Consulta')

@section('content')

<div class="max-w-3xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 md:p-8">
        
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center text-white shadow-md shadow-amber-500/20">
                <i class="fas fa-calendar-edit text-lg"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Editar Consulta</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Atualize os dados da consulta</p>
            </div>
        </div>

        <form action="{{ route('consultas.update', $consulta) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Paciente + Médico -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="paciente_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Paciente <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-user"></i>
                        </span>
                        <select name="paciente_id" id="paciente_id" 
                                class="w-full pl-10 pr-10 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition appearance-none" required>
                            <option value="">Selecione</option>
                            @foreach($pacientes as $id => $nome)
                                <option value="{{ $id }}" {{ old('paciente_id', $consulta->paciente_id) == $id ? 'selected' : '' }}>{{ $nome }}</option>
                            @endforeach
                        </select>
                        <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 pointer-events-none">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </span>
                    </div>
                    @error('paciente_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="medico_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Médico <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-user-md"></i>
                        </span>
                        <select name="medico_id" id="medico_id" 
                                class="w-full pl-10 pr-10 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition appearance-none" required>
                            <option value="">Selecione</option>
                            @foreach($medicos as $id => $nome)
                                <option value="{{ $id }}" {{ old('medico_id', $consulta->medico_id) == $id ? 'selected' : '' }}>{{ $nome }}</option>
                            @endforeach
                        </select>
                        <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 pointer-events-none">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </span>
                    </div>
                    @error('medico_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Data/Hora Início + Fim -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="data_hora_inicio" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Data/Hora Início <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-calendar-start"></i>
                        </span>
                        <input type="datetime-local" name="data_hora_inicio" id="data_hora_inicio" value="{{ old('data_hora_inicio', $consulta->data_hora_inicio->format('Y-m-d\TH:i')) }}" 
                               class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" required>
                    </div>
                    @error('data_hora_inicio') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="data_hora_fim" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Data/Hora Fim <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-calendar-end"></i>
                        </span>
                        <input type="datetime-local" name="data_hora_fim" id="data_hora_fim" value="{{ old('data_hora_fim', $consulta->data_hora_fim->format('Y-m-d\TH:i')) }}" 
                               class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" required>
                    </div>
                    @error('data_hora_fim') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Status
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-circle"></i>
                    </span>
                    <select name="status" id="status" 
                            class="w-full pl-10 pr-10 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition appearance-none">
                        <option value="agendada" {{ old('status', $consulta->status) == 'agendada' ? 'selected' : '' }}>Agendada</option>
                        <option value="confirmada" {{ old('status', $consulta->status) == 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                        <option value="realizada" {{ old('status', $consulta->status) == 'realizada' ? 'selected' : '' }}>Realizada</option>
                        <option value="cancelada" {{ old('status', $consulta->status) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                        <option value="falta" {{ old('status', $consulta->status) == 'falta' ? 'selected' : '' }}>Falta</option>
                    </select>
                    <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 pointer-events-none">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </span>
                </div>
                @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Observações -->
            <div>
                <label for="observacoes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observações</label>
                <div class="relative">
                    <span class="absolute top-3 left-3 text-gray-400">
                        <i class="fas fa-sticky-note"></i>
                    </span>
                    <textarea name="observacoes" id="observacoes" rows="3" 
                              class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm placeholder-gray-400 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none">{{ old('observacoes', $consulta->observacoes) }}</textarea>
                </div>
            </div>

            <!-- Botões -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                <a href="{{ route('consultas.index') }}" 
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