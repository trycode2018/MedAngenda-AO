<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\PacienteRepositoryInterface;
use App\Repositories\Eloquent\PacienteRepository;
use App\Repositories\Contracts\MedicoRepositoryInterface;
use App\Repositories\Eloquent\MedicoRepository;
use App\Repositories\Contracts\ConsultaRepositoryInterface;
use App\Repositories\Eloquent\ConsultaRepository;
use App\Repositories\Contracts\EspecialidadeRepositoryInterface;
use App\Repositories\Eloquent\EspecialidadeRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PacienteRepositoryInterface::class, PacienteRepository::class);
        $this->app->bind(MedicoRepositoryInterface::class, MedicoRepository::class);
        $this->app->bind(ConsultaRepositoryInterface::class, ConsultaRepository::class);
        $this->app->bind(EspecialidadeRepositoryInterface::class, EspecialidadeRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
