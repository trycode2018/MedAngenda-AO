<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Medico;

class MedicoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista', 'medico']);
    }

    public function view(User $user, Medico $medico): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista', 'medico']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function update(User $user, Medico $medico): bool
    {
        return $user->hasAnyRole(['admin', 'recepcionista']);
    }

    public function delete(User $user, Medico $medico): bool
    {
        return $user->hasRole('admin');
    }
}