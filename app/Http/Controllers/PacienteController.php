<?php

namespace App\Http\Controllers;

use App\Http\Requests\PacienteRequest;
use App\Models\Paciente;
use App\Services\PacienteService;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    protected PacienteService $service;

    public function __construct(PacienteService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'sexo']);
        $perPage = $request->get('per_page', 10);
        $pacientes = $this->service->listar($filters, $perPage);

        return view('pacientes.index', compact('pacientes'));
    }

    public function create()
    {
        return view('pacientes.create');
    }

    public function store(PacienteRequest $request)
    {
        $data = $request->validated();
        $this->service->criar($data);

        return redirect()->route('pacientes.index')
            ->with('success', 'Paciente criado com sucesso!');
    }

    public function show($id)
    {
        $paciente = $this->service->obter($id);
        return view('pacientes.show', compact('paciente'));
    }

    public function edit($id)
    {
        $paciente = $this->service->obter($id);
        return view('pacientes.edit', compact('paciente'));
    }

    public function update(PacienteRequest $request, $id)
    {
        $data = $request->validated();
        $this->service->atualizar($id, $data);

        return redirect()->route('pacientes.index')
            ->with('success', 'Paciente atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $this->service->deletar($id);
        return redirect()->route('pacientes.index')
            ->with('success', 'Paciente removido com sucesso!');
    }
}