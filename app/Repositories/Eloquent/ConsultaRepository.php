<?php

namespace App\Repositories\Eloquent;

use App\Models\Consulta;
use App\Models\Paciente;
use App\Models\Medico;
use App\Repositories\Contracts\ConsultaRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class ConsultaRepository implements ConsultaRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Consulta::with(['paciente', 'medico']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['paciente_id'])) {
            $query->where('paciente_id', $filters['paciente_id']);
        }

        if (!empty($filters['medico_id'])) {
            $query->where('medico_id', $filters['medico_id']);
        }

        if (!empty($filters['data_inicio'])) {
            $query->whereDate('data_hora_inicio', '>=', $filters['data_inicio']);
        }

        if (!empty($filters['data_fim'])) {
            $query->whereDate('data_hora_fim', '<=', $filters['data_fim']);
        }

        return $query->orderBy('data_hora_inicio', 'desc')->paginate($perPage);
    }

    public function findById(int $id): ?object
    {
        return Consulta::with(['paciente', 'medico'])->find($id);
    }

    public function create(array $data): object
    {
        return Consulta::create($data);
    }

    public function update(int $id, array $data): object
    {
        $consulta = Consulta::findOrFail($id);
        $consulta->update($data);
        return $consulta;
    }

    public function delete(int $id): bool
    {
        $consulta = Consulta::findOrFail($id);
        return $consulta->delete();
    }
}