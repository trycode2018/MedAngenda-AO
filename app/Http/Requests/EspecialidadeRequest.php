<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EspecialidadeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // O parâmetro da rota é o ID (string)
        $especialidadeId = $this->route('especialidade');

        return [
            'nome' => 'required|string|max:255|unique:especialidades,nome,' . $especialidadeId,
            'descricao' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome da especialidade é obrigatório.',
            'nome.unique' => 'Esta especialidade já está cadastrada.',
        ];
    }
}