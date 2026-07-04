<?php

namespace Database\Seeders;

use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Consulta;
use App\Models\Especialidade;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MedicoConsultaSeeder extends Seeder
{
    public function run(): void
    {
        // Buscar especialidades existentes
        $especialidades = Especialidade::all();

        // Criar 10 médicos
        $medicos = [];
        $nomesMedicos = [
            'Dr. João Silva', 'Dra. Maria Santos', 'Dr. Pedro Costa',
            'Dra. Ana Oliveira', 'Dr. Carlos Ferreira', 'Dra. Sofia Rodrigues',
            'Dr. Rui Almeida', 'Dra. Teresa Martins', 'Dr. Nuno Pereira',
            'Dra. Catarina Gomes'
        ];

        foreach ($nomesMedicos as $index => $nome) {
            $medico = Medico::create([
                'nome' => $nome,
                'crm' => 'CRM-' . Str::upper(Str::random(6)),
                'especialidade_id' => $especialidades->random()->id,
                'telefone' => '+244 9' . rand(1, 9) . rand(1000000, 9999999),
                'email' => Str::slug($nome) . '@medagenda.ao',
                'estado' => 'ativo',
            ]);
            $medicos[] = $medico;
        }

        // Criar 50 pacientes
        $pacientes = [];
        $generos = ['M', 'F'];
        for ($i = 0; $i < 50; $i++) {
            $sexo = $generos[array_rand($generos)];
            $nome = $sexo == 'M' ? $this->nomeMasculino() : $this->nomeFeminino();
            $paciente = Paciente::create([
                'nome' => $nome,
                'telefone' => '+244 9' . rand(1, 9) . rand(1000000, 9999999),
                'whatsapp' => '+244 9' . rand(1, 9) . rand(1000000, 9999999),
                'email' => Str::slug($nome) . rand(1, 100) . '@exemplo.ao',
                'sexo' => $sexo,
                'data_nascimento' => Carbon::now()->subYears(rand(18, 80))->subDays(rand(1, 365)),
                'endereco' => 'Rua ' . rand(1, 100) . ', Luanda',
                'observacoes' => rand(0, 1) ? 'Paciente com alergia a penicilina' : null,
                'canal_preferido' => ['whatsapp', 'email', 'telefone', 'nenhum'][rand(0, 3)],
            ]);
            $pacientes[] = $paciente;
        }

        // Criar 100 consultas (últimos 3 meses + futuras)
        $status = ['agendada', 'confirmada', 'realizada', 'cancelada', 'falta'];
        for ($i = 0; $i < 100; $i++) {
            $paciente = $pacientes[array_rand($pacientes)];
            $medico = $medicos[array_rand($medicos)];
            $statusAtual = $status[array_rand($status)];
            
            // Data aleatória entre -3 meses e +2 meses
            $data = Carbon::now()->addDays(rand(-90, 60));
            $hora = rand(8, 18);
            $minuto = [0, 15, 30, 45][rand(0, 3)];
            $inicio = $data->setTime($hora, $minuto, 0);
            $fim = clone $inicio;
            $fim->addMinutes(rand(15, 45));

            $consulta = Consulta::create([
                'paciente_id' => $paciente->id,
                'medico_id' => $medico->id,
                'data_hora_inicio' => $inicio,
                'data_hora_fim' => $fim,
                'status' => $statusAtual,
                'observacoes' => rand(0, 1) ? 'Observação de exemplo' : null,
                'confirmada_em' => $statusAtual == 'confirmada' ? $inicio->subDays(rand(1, 5)) : null,
                'cancelada_em' => $statusAtual == 'cancelada' ? $inicio->subDays(rand(1, 3)) : null,
                'motivo_cancelamento' => $statusAtual == 'cancelada' ? 'Motivo de cancelamento' : null,
            ]);
        }
    }

    private function nomeMasculino(): string
    {
        $nomes = ['João', 'Pedro', 'Carlos', 'Rui', 'Nuno', 'José', 'António', 'Miguel', 'Paulo', 'Bruno'];
        $sobrenomes = ['Silva', 'Santos', 'Costa', 'Ferreira', 'Rodrigues', 'Almeida', 'Pereira', 'Gomes', 'Martins', 'Oliveira'];
        return $nomes[array_rand($nomes)] . ' ' . $sobrenomes[array_rand($sobrenomes)];
    }

    private function nomeFeminino(): string
    {
        $nomes = ['Maria', 'Ana', 'Sofia', 'Teresa', 'Catarina', 'Patrícia', 'Inês', 'Rita', 'Beatriz', 'Leonor'];
        $sobrenomes = ['Silva', 'Santos', 'Costa', 'Ferreira', 'Rodrigues', 'Almeida', 'Pereira', 'Gomes', 'Martins', 'Oliveira'];
        return $nomes[array_rand($nomes)] . ' ' . $sobrenomes[array_rand($sobrenomes)];
    }
}