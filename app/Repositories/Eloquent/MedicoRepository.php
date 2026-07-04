<?php

namespace App\Repositories\Eloquent;

use App\Models\Medico;
use App\Repositories\Contracts\MedicoRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class MedicoRepository implements MedicoRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Medico::with('especialidade');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nome', 'LIKE', "%{$search}%")
                  ->orWhere('crm', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($filters['especialidade_id'])) {
            $query->where('especialidade_id', $filters['especialidade_id']);
        }

        if (!empty($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }

        return $query->orderBy('nome')->paginate($perPage);
    }

    public function findById(int $id): ?object
    {
        return Medico::with('especialidade')->find($id);
    }

    public function create(array $data): object
    {
        return Medico::create($data);
    }

    public function update(int $id, array $data): object
    {
        $medico = Medico::findOrFail($id);
        $medico->update($data);
        return $medico;
    }

    public function delete(int $id): bool
    {
        $medico = Medico::findOrFail($id);
        return $medico->delete();
    }
}