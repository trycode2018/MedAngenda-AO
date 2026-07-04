<?php

namespace App\Services;

use App\Repositories\Contracts\ConsultaRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class ConsultaService
{
    protected ConsultaRepositoryInterface $repository;

    public function __construct(ConsultaRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function listar(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->getAll($filters, $perPage);
    }

    public function obter(int $id): ?object
    {
        return $this->repository->findById($id);
    }

    public function criar(array $data): object
    {
        $data['status'] = 'agendada';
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

    // Ações específicas
    public function confirmar(int $id): void
    {
        $consulta = $this->repository->findById($id);
        $consulta->update([
            'status' => 'confirmada',
            'confirmada_em' => Carbon::now(),
        ]);
    }

    public function cancelar(int $id, string $motivo): void
    {
        $consulta = $this->repository->findById($id);
        $consulta->update([
            'status' => 'cancelada',
            'cancelada_em' => Carbon::now(),
            'motivo_cancelamento' => $motivo,
        ]);
    }

    public function concluir(int $id): void
    {
        $consulta = $this->repository->findById($id);
        $consulta->update(['status' => 'realizada']);
    }

    public function marcarFalta(int $id): void
    {
        $consulta = $this->repository->findById($id);
        $consulta->update(['status' => 'falta']);
    }

    public function reagendar(int $id, string $dataInicio, string $dataFim): void
    {
        $consulta = $this->repository->findById($id);
        $consulta->update([
            'data_hora_inicio' => $dataInicio,
            'data_hora_fim' => $dataFim,
            'status' => 'agendada',
        ]);
    }
}