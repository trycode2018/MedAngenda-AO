<?php

namespace App\Providers;

use App\Models\Paciente;
use App\Policies\PacientePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Paciente::class => PacientePolicy::class,
        Medico::class => MedicoPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}