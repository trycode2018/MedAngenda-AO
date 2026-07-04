<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Paciente;
use App\Models\Medico;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Totais
        $totalPacientes = Paciente::count();
        $totalMedicos = Medico::count();
        $totalConsultas = Consulta::count();

        // Consultas de hoje
        $hoje = Carbon::today();
        $consultasHoje = Consulta::whereDate('data_hora_inicio', $hoje)->count();

        // Canceladas
        $canceladas = Consulta::where('status', 'cancelada')->count();

        // Taxa de comparecimento
        $realizadas = Consulta::where('status', 'realizada')->count();
        $faltas = Consulta::where('status', 'falta')->count();
        $totalRealizadasFaltas = $realizadas + $faltas;
        $taxaComparecimento = $totalRealizadasFaltas > 0 
            ? round(($realizadas / $totalRealizadasFaltas) * 100, 1) 
            : 0;

        // Consultas por mês (últimos 6 meses) para gráfico
        $consultasPorMes = Consulta::select(
                DB::raw('YEAR(data_hora_inicio) as ano'),
                DB::raw('MONTH(data_hora_inicio) as mes'),
                DB::raw('COUNT(*) as total')
            )
            ->where('data_hora_inicio', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->groupBy('ano', 'mes')
            ->orderBy('ano', 'asc')
            ->orderBy('mes', 'asc')
            ->get()
            ->map(function ($item) {
                $date = Carbon::createFromDate($item->ano, $item->mes, 1);
                return [
                    'mes' => $date->translatedFormat('M/Y'),
                    'total' => $item->total,
                ];
            });

        $labels = $consultasPorMes->pluck('mes')->toArray();
        $values = $consultasPorMes->pluck('total')->toArray();

        // Próximas consultas (máx. 5)
        $proximasConsultas = Consulta::with(['paciente', 'medico'])
            ->where('data_hora_inicio', '>=', Carbon::now())
            ->whereIn('status', ['agendada', 'confirmada'])
            ->orderBy('data_hora_inicio')
            ->limit(5)
            ->get();

        // Últimos pacientes registados
        $ultimosPacientes = Paciente::orderBy('created_at', 'desc')->limit(5)->get();

        return view('dashboard', compact(
            'totalPacientes', 'totalMedicos', 'totalConsultas',
            'consultasHoje', 'canceladas', 'taxaComparecimento',
            'labels', 'values', 'proximasConsultas', 'ultimosPacientes'
        ));
    }
}