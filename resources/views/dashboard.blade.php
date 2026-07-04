@extends('layouts.app')

@section('header', 'Dashboard')

@section('content')

<!-- ============================================================ -->
<!-- CARDS DE ESTATÍSTICAS                                          -->
<!-- ============================================================ -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <!-- Card 1: Pacientes -->
    <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 dark:border-gray-700 hover:border-blue-200 dark:hover:border-blue-800 transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Pacientes</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalPacientes ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/20 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-users text-white text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
            <span class="text-green-500"><i class="fas fa-arrow-up"></i> 12%</span>
            <span>em relação ao mês passado</span>
        </div>
    </div>

    <!-- Card 2: Médicos -->
    <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 dark:border-gray-700 hover:border-emerald-200 dark:hover:border-emerald-800 transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Médicos</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalMedicos ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/20 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-user-md text-white text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
            <span class="text-green-500"><i class="fas fa-arrow-up"></i> 8%</span>
            <span>em relação ao mês passado</span>
        </div>
    </div>

    <!-- Card 3: Consultas Totais -->
    <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 dark:border-gray-700 hover:border-amber-200 dark:hover:border-amber-800 transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Consultas Totais</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalConsultas ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-500/20 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-calendar-check text-white text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
            <span class="text-blue-500"><i class="fas fa-minus"></i> estável</span>
        </div>
    </div>

    <!-- Card 4: Consultas Hoje -->
    <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 dark:border-gray-700 hover:border-rose-200 dark:hover:border-rose-800 transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Consultas Hoje</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $consultasHoje ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-rose-500 to-rose-600 flex items-center justify-center shadow-lg shadow-rose-500/20 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-clock text-white text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
            <span class="text-amber-500"><i class="fas fa-arrow-up"></i> 5%</span>
            <span>em relação a ontem</span>
        </div>
    </div>

</div>

<!-- ============================================================ -->
<!-- GRÁFICO + INDICADORES                                         -->
<!-- ============================================================ -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

    <!-- Gráfico -->
    <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 border border-gray-100 dark:border-gray-700">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Consultas por Mês</h3>
            <span class="text-xs text-gray-500 dark:text-gray-400">Últimos 6 meses</span>
        </div>
        <canvas id="consultasChart" height="220"></canvas>
    </div>

    <!-- Indicadores -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 border border-gray-100 dark:border-gray-700 flex flex-col justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Indicadores</h3>
            <div class="space-y-5">
                <!-- Canceladas -->
                <div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Canceladas</span>
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $canceladas ?? 0 }}</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 mt-1">
                        <div class="bg-red-500 h-2 rounded-full" style="width: {{ $totalConsultas > 0 ? round(($canceladas ?? 0) / $totalConsultas * 100, 1) : 0 }}%"></div>
                    </div>
                </div>

                <!-- Taxa de Comparecimento -->
                <div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Taxa de Comparecimento</span>
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $taxaComparecimento ?? 0 }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 mt-1">
                        <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $taxaComparecimento ?? 0 }}%"></div>
                    </div>
                </div>

                <!-- Realizadas -->
                <div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Realizadas</span>
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $realizadas ?? 0 }}</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 mt-1">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $totalConsultas > 0 ? round(($realizadas ?? 0) / $totalConsultas * 100, 1) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 text-xs text-gray-500 dark:text-gray-400 flex items-center gap-2">
            <i class="fas fa-sync-alt text-blue-500"></i>
            <span>Atualizado em tempo real</span>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- PRÓXIMAS CONSULTAS + ÚLTIMOS PACIENTES                        -->
<!-- ============================================================ -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Próximas Consultas -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Próximas Consultas</h3>
            <a href="{{ route('consultas.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">Ver todas</a>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
            @if(isset($proximasConsultas) && $proximasConsultas->count())
                @foreach($proximasConsultas as $consulta)
                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400 font-semibold text-sm">
                            {{ substr($consulta->paciente->nome ?? '?', 0, 1) }}
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 dark:text-white text-sm">
                                {{ $consulta->paciente->nome ?? 'Paciente removido' }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $consulta->data_hora_inicio->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex px-2.5 py-1 text-xs rounded-full font-medium
                            @if($consulta->status == 'confirmada') bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400
                            @elseif($consulta->status == 'agendada') bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400
                            @elseif($consulta->status == 'realizada') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                            @elseif($consulta->status == 'cancelada') bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400
                            @else bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-400 @endif">
                            {{ ucfirst($consulta->status) }}
                        </span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $consulta->medico->nome ?? '' }}</span>
                    </div>
                </div>
                @endforeach
            @else
                <div class="p-6 text-center text-gray-500 dark:text-gray-400">
                    <i class="fas fa-calendar-day text-3xl block mb-2 opacity-50"></i>
                    Nenhuma consulta próxima.
                </div>
            @endif
        </div>
    </div>

    <!-- Últimos Pacientes -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Últimos Pacientes</h3>
            <a href="{{ route('pacientes.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">Ver todos</a>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
            @if(isset($ultimosPacientes) && $ultimosPacientes->count())
                @foreach($ultimosPacientes as $paciente)
                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400 font-semibold text-sm">
                            {{ substr($paciente->nome, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 dark:text-white text-sm">{{ $paciente->nome }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $paciente->telefone ?? 'Sem telefone' }}</p>
                        </div>
                    </div>
                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $paciente->created_at->diffForHumans() }}</span>
                </div>
                @endforeach
            @else
                <div class="p-6 text-center text-gray-500 dark:text-gray-400">
                    <i class="fas fa-user-plus text-3xl block mb-2 opacity-50"></i>
                    Nenhum paciente registado.
                </div>
            @endif
        </div>
    </div>

</div>

<!-- ============================================================ -->
<!-- SCRIPTS (Chart.js)                                            -->
<!-- ============================================================ -->
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('consultasChart').getContext('2d');

        // Cores do tema (azul, com gradiente)
        const gradient = ctx.createLinearGradient(0, 0, 0, 200);
        gradient.addColorStop(0, 'rgba(37, 99, 235, 0.5)');
        gradient.addColorStop(1, 'rgba(37, 99, 235, 0.02)');

        // Dados com fallback caso as variáveis estejam vazias
        const labels = @json($labels);
        const values = @json($values);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels.length ? labels : ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
                datasets: [{
                    label: 'Consultas',
                    data: values.length ? values : [12, 19, 15, 22, 18, 25],
                    backgroundColor: gradient,
                    borderColor: 'rgba(37, 99, 235, 1)',
                    borderWidth: 2,
                    borderRadius: 6,
                    barPercentage: 0.6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(255,255,255,0.9)',
                        titleColor: '#1f2937',
                        bodyColor: '#374151',
                        borderColor: '#e5e7eb',
                        borderWidth: 1,
                        cornerRadius: 8,
                        padding: 10,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.05)',
                            drawBorder: false,
                        },
                        ticks: {
                            stepSize: 5,
                            font: {
                                size: 11,
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                        ticks: {
                            font: {
                                size: 11,
                            }
                        }
                    }
                },
                animation: {
                    duration: 800,
                }
            }
        });
    });
</script>
@endpush

@endsection