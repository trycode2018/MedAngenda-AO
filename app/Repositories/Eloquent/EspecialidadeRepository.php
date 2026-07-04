<?php

namespace App\Repositories\Eloquent;

use App\Models\Especialidade;
use App\Repositories\Contracts\EspecialidadeRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class EspecialidadeRepository implements EspecialidadeRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Especialidade::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where('nome', 'LIKE', "%{$search}%")
                  ->orWhere('descricao', 'LIKE', "%{$search}%");
        }

        return $query->orderBy('nome')->paginate($perPage);
    }

    public function findById(int $id): ?object
    {
        return Especialidade::find($id);
    }

    public function create(array $data): object
    {
        $data['slug'] = Str::slug($data['nome']);
        return Especialidade::create($data);
    }

    public function update(int $id, array $data): object
    {
        $especialidade = Especialidade::findOrFail($id);
        if (isset($data['nome']) && $data['nome'] !== $especialidade->nome) {
            $data['slug'] = Str::slug($data['nome']);
        }
        $especialidade->update($data);
        return $especialidade;
    }

    public function delete(int $id): bool
    {
        $especialidade = Especialidade::findOrFail($id);
        return $especialidade->delete();
    }
}