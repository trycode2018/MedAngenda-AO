<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Medico;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        // Data selecionada (padrão: hoje)
        $data = $request->get('data') ? Carbon::parse($request->get('data')) : Carbon::today();
        
        // Médico selecionado (padrão: todos)
        $medicoId = $request->get('medico_id');
        
        // Lista de médicos para o filtro
        $medicos = Medico::where('estado', 'ativo')->orderBy('nome')->get();
        
        // Buscar consultas do dia (com eager loading)
        $query = Consulta::with(['paciente', 'medico'])
            ->whereDate('data_hora_inicio', $data);
        
        if ($medicoId) {
            $query->where('medico_id', $medicoId);
        }
        
        $consultas = $query->orderBy('data_hora_inicio')->get();
        
        // Para a view, passamos também a data anterior e posterior para navegação
        $dataAnterior = $data->copy()->subDay()->toDateString();
        $dataProxima = $data->copy()->addDay()->toDateString();
        $dataAtual = $data->toDateString();
        
        // Formatar data para exibição
        $dataFormatada = $data->translatedFormat('l, d \d\e F \d\e Y');
        
        return view('agenda.index', compact(
            'consultas', 'medicos', 'dataAtual', 'dataAnterior', 'dataProxima',
            'dataFormatada', 'medicoId'
        ));
    }
}