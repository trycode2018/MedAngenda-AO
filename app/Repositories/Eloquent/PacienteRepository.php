<?php

namespace App\Repositories\Eloquent;

use App\Models\Paciente;
use App\Repositories\Contracts\PacienteRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class PacienteRepository implements PacienteRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Paciente::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nome', 'LIKE', "%{$search}%")
                  ->orWhere('telefone', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($filters['sexo'])) {
            $query->where('sexo', $filters['sexo']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function findById(int $id): ?object
    {
        return Paciente::find($id);
    }

    public function create(array $data): object
    {
        return Paciente::create($data);
    }

    public function update(int $id, array $data): object
    {
        $paciente = Paciente::findOrFail($id);
        $paciente->update($data);
        return $paciente;
    }

    public function delete(int $id): bool
    {
        $paciente = Paciente::findOrFail($id);
        return $paciente->delete();
    }
}