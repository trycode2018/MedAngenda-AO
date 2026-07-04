<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EspecialidadeSeeder extends Seeder
{
    public function run(): void
    {
        $especialidades = [
            'Cardiologia',
            'Dermatologia',
            'Endocrinologia',
            'Gastroenterologia',
            'Ginecologia',
            'Neurologia',
            'Oftalmologia',
            'Ortopedia',
            'Otorrinolaringologia',
            'Pediatria',
            'Psiquiatria',
            'Urologia',
        ];

        foreach ($especialidades as $nome) {
            DB::table('especialidades')->insert([
                'nome' => $nome,
                'slug' => \Str::slug($nome),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}