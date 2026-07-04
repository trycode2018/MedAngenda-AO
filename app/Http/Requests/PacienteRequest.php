<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PacienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // A Policy controla
    }

    public function rules(): array
    {
        // Obtém o ID do paciente a partir da rota (pode ser string ou null)
        $pacienteId = $this->route('paciente');
        // Se for string, converte para inteiro; se não, mantém null
        if ($pacienteId) {
            $pacienteId = (int) $pacienteId;
        }

        return [
            'nome' => 'required|string|max:255',
            'telefone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:pacientes,email,' . $pacienteId,
            'sexo' => 'required|in:M,F,Outro',
            'data_nascimento' => 'required|date|before:today',
            'endereco' => 'nullable|string',
            'observacoes' => 'nullable|string',
            'canal_preferido' => 'required|in:whatsapp,email,telefone,nenhum',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome é obrigatório.',
            'sexo.required' => 'Selecione o sexo.',
            'data_nascimento.required' => 'A data de nascimento é obrigatória.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior a hoje.',
            'email.unique' => 'Este email já está registado.',
        ];
    }
}