<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConsultaRequest;
use App\Models\Consulta;
use App\Models\Paciente;
use App\Models\Medico;
use App\Services\ConsultaService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ConsultaController extends Controller
{
    protected ConsultaService $service;

    public function __construct(ConsultaService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'paciente_id', 'medico_id', 'data_inicio', 'data_fim']);
        $perPage = $request->get('per_page', 15);
        $consultas = $this->service->listar($filters, $perPage);

        return view('consultas.index', compact('consultas'));
    }

    public function create()
    {
        $pacientes = Paciente::orderBy('nome')->pluck('nome', 'id');
        $medicos = Medico::where('estado', 'ativo')->orderBy('nome')->pluck('nome', 'id');
        return view('consultas.create', compact('pacientes', 'medicos'));
    }

    public function store(ConsultaRequest $request)
    {
        $data = $request->validated();
        $consulta = $this->service->criar($data);

        return redirect()->route('consultas.index')
            ->with('success', 'Consulta agendada com sucesso!');
    }

    public function show($id)
    {
        $consulta = $this->service->obter($id);
        return view('consultas.show', compact('consulta'));
    }

    public function edit($id)
    {
        $consulta = $this->service->obter($id);
        $pacientes = Paciente::orderBy('nome')->pluck('nome', 'id');
        $medicos = Medico::where('estado', 'ativo')->orderBy('nome')->pluck('nome', 'id');
        return view('consultas.edit', compact('consulta', 'pacientes', 'medicos'));
    }

    public function update(ConsultaRequest $request, $id)
    {
        $data = $request->validated();
        $this->service->atualizar($id, $data);

        return redirect()->route('consultas.index')
            ->with('success', 'Consulta atualizada com sucesso!');
    }

    public function destroy($id)
    {
        $this->service->deletar($id);
        return redirect()->route('consultas.index')
            ->with('success', 'Consulta removida com sucesso!');
    }

    // Ações adicionais (confirmar, cancelar, reagendar, concluir, marcar falta)
    public function confirmar($id)
    {
        $this->service->confirmar($id);
        return redirect()->route('consultas.index')
            ->with('success', 'Consulta confirmada!');
    }

    public function cancelar(Request $request, $id)
    {
        $motivo = $request->input('motivo', 'Cancelado pelo sistema');
        $this->service->cancelar($id, $motivo);
        return redirect()->route('consultas.index')
            ->with('success', 'Consulta cancelada!');
    }

    public function concluir($id)
    {
        $this->service->concluir($id);
        return redirect()->route('consultas.index')
            ->with('success', 'Consulta concluída!');
    }

    public function marcarFalta($id)
    {
        $this->service->marcarFalta($id);
        return redirect()->route('consultas.index')
            ->with('success', 'Falta registada!');
    }

    public function reagendar(Request $request, $id)
    {
        $request->validate([
            'data_hora_inicio' => 'required|date|after:now',
            'data_hora_fim' => 'required|date|after:data_hora_inicio',
        ]);

        $this->service->reagendar($id, $request->data_hora_inicio, $request->data_hora_fim);
        return redirect()->route('consultas.index')
            ->with('success', 'Consulta reagendada!');
    }
}