<?php

namespace App\Services;

use App\Repositories\Contracts\MedicoRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class MedicoService
{
    protected MedicoRepositoryInterface $repository;

    public function __construct(MedicoRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function listar(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->getAll($filters, $perPage);
    }

    public function obter(int $id): ?object
    {
        return $this->repository->findById($id);
    }

    public function criar(array $data): object
    {
        return $this->repository->create($data);
    }

    public function atualizar(int $id, array $data): object
    {
        return $this->repository->update($id, $data);
    }

    public function deletar(int $id): bool
    {
        return $this->repository->delete($id);
    }
}