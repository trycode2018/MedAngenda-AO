<?php

namespace App\Http\Controllers;

use App\Http\Requests\EspecialidadeRequest;
use App\Models\Especialidade;
use App\Services\EspecialidadeService;
use Illuminate\Http\Request;

class EspecialidadeController extends Controller
{
    protected EspecialidadeService $service;

    public function __construct(EspecialidadeService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search']);
        $perPage = $request->get('per_page', 10);
        $especialidades = $this->service->listar($filters, $perPage);

        return view('especialidades.index', compact('especialidades'));
    }

    public function create()
    {
        return view('especialidades.create');
    }

    public function store(EspecialidadeRequest $request)
    {
        $data = $request->validated();
        $this->service->criar($data);

        return redirect()->route('especialidades.index')
            ->with('success', 'Especialidade criada com sucesso!');
    }

    public function show($id)
    {
        $especialidade = $this->service->obter($id);
        return view('especialidades.show', compact('especialidade'));
    }

    public function edit($id)
    {
        $especialidade = $this->service->obter($id);
        return view('especialidades.edit', compact('especialidade'));
    }

    public function update(EspecialidadeRequest $request, $id)
    {
        $data = $request->validated();
        $this->service->atualizar($id, $data);

        return redirect()->route('especialidades.index')
            ->with('success', 'Especialidade atualizada com sucesso!');
    }

    public function destroy($id)
    {
        $this->service->deletar($id);
        return redirect()->route('especialidades.index')
            ->with('success', 'Especialidade removida com sucesso!');
    }
}