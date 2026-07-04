<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Paciente;
use Illuminate\Auth\Access\Response;

class PacientePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista', 'medico']);
    }

    public function view(User $user, Paciente $paciente): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista', 'medico']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function update(User $user, Paciente $paciente): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function delete(User $user, Paciente $paciente): bool
    {
        return $user->hasRole('admin');
    }
}