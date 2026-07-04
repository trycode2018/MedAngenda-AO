<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Criar roles
        $roles = [
            ['name' => 'Administrador', 'slug' => 'admin', 'description' => 'Acesso total ao sistema'],
            ['name' => 'Recepcionista', 'slug' => 'recepcionista', 'description' => 'Gestão de pacientes e agendamentos'],
            ['name' => 'Médico', 'slug' => 'medico', 'description' => 'Acesso à sua agenda e prontuários'],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(['slug' => $roleData['slug']], $roleData);
        }

        // Criar utilizadores
        $admin = User::firstOrCreate(
            ['email' => 'admin@medagenda.ao'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole('admin');

        $recepcao = User::firstOrCreate(
            ['email' => 'recepcao@medagenda.ao'],
            [
                'name' => 'Recepcionista',
                'password' => Hash::make('password'),
            ]
        );
        $recepcao->assignRole('recepcionista');

        $medico = User::firstOrCreate(
            ['email' => 'medico@medagenda.ao'],
            [
                'name' => 'Dr. Exemplo',
                'password' => Hash::make('password'),
            ]
        );
        $medico->assignRole('medico');
    }
}