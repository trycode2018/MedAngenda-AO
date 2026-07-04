<?php

namespace App\Http\Controllers;

use App\Http\Requests\MedicoRequest;
use App\Models\Medico;
use App\Services\MedicoService;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    protected MedicoService $service;

    public function __construct(MedicoService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'especialidade_id', 'estado']);
        $perPage = $request->get('per_page', 10);
        $medicos = $this->service->listar($filters, $perPage);

        return view('medicos.index', compact('medicos'));
    }

    public function create()
    {
        $especialidades = \App\Models\Especialidade::orderBy('nome')->pluck('nome', 'id');
        return view('medicos.create', compact('especialidades'));
    }

    public function store(MedicoRequest $request)
    {
        $data = $request->validated();
        $this->service->criar($data);

        return redirect()->route('medicos.index')
            ->with('success', 'Médico criado com sucesso!');
    }

    public function show($id)
    {
        $medico = $this->service->obter($id);
        return view('medicos.show', compact('medico'));
    }

    public function edit($id)
    {
        $medico = $this->service->obter($id);
        $especialidades = \App\Models\Especialidade::orderBy('nome')->pluck('nome', 'id');
        return view('medicos.edit', compact('medico', 'especialidades'));
    }

    public function update(MedicoRequest $request, $id)
    {
        $data = $request->validated();
        $this->service->atualizar($id, $data);

        return redirect()->route('medicos.index')
            ->with('success', 'Médico atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $this->service->deletar($id);
        return redirect()->route('medicos.index')
            ->with('success', 'Médico removido com sucesso!');
    }
}