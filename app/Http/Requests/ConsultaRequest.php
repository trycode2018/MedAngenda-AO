<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsultaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'paciente_id' => 'required|exists:pacientes,id',
            'medico_id' => 'required|exists:medicos,id',
            'data_hora_inicio' => 'required|date|after:now',
            'data_hora_fim' => 'required|date|after:data_hora_inicio',
            'status' => 'sometimes|in:agendada,confirmada,realizada,cancelada,falta',
            'observacoes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'paciente_id.required' => 'Selecione o paciente.',
            'medico_id.required' => 'Selecione o médico.',
            'data_hora_inicio.required' => 'Informe a data e hora de início.',
            'data_hora_inicio.after' => 'A data de início deve ser futura.',
            'data_hora_fim.required' => 'Informe a data e hora de fim.',
            'data_hora_fim.after' => 'A data de fim deve ser posterior ao início.',
        ];
    }
}