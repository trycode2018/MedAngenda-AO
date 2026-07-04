<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MedicoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Obter o ID do médico da rota (pode ser objeto ou string)
        $medico = $this->route('medico');
        $medicoId = $medico ? (is_object($medico) ? $medico->id : $medico) : null;

        return [
            'nome' => 'required|string|max:255',
            'crm' => 'required|string|max:50|unique:medicos,crm,' . $medicoId,
            'especialidade_id' => 'required|exists:especialidades,id',
            'telefone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:medicos,email,' . $medicoId,
            'estado' => 'required|in:ativo,inativo',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome é obrigatório.',
            'crm.required' => 'O CRM é obrigatório.',
            'crm.unique' => 'Este CRM já está registado.',
            'especialidade_id.required' => 'Selecione a especialidade.',
            'especialidade_id.exists' => 'A especialidade selecionada não é válida.',
            'estado.required' => 'Selecione o estado.',
        ];
    }
}