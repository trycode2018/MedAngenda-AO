<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\EspecialidadeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [RegisteredUserController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware(['auth', 'role:admin']);

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('pacientes', PacienteController::class)
    ->middleware(['auth', 'can:viewAny,App\Models\Paciente']);
    Route::resource('medicos', MedicoController::class);
    Route::resource('consultas', ConsultaController::class);
    Route::post('/consultas/{id}/confirmar', [ConsultaController::class, 'confirmar'])->name('consultas.confirmar');
    Route::post('/consultas/{id}/cancelar', [ConsultaController::class, 'cancelar'])->name('consultas.cancelar');
    Route::post('/consultas/{id}/concluir', [ConsultaController::class, 'concluir'])->name('consultas.concluir');
    Route::post('/consultas/{id}/falta', [ConsultaController::class, 'marcarFalta'])->name('consultas.falta');
    Route::post('/consultas/{id}/reagendar', [ConsultaController::class, 'reagendar'])->name('consultas.reagendar');
    Route::resource('especialidades', EspecialidadeController::class);
    Route::get('/agenda', [App\Http\Controllers\AgendaController::class, 'index'])->name('agenda.index');
});

require __DIR__.'/auth.php';
