<?php

namespace App\Http\Requests\Pessoas;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EstudanteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['administrador', 'secretaria']) ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('estudante')?->id ?? $this->route('estudante');

        return [
            'numero_estudante' => ['required', 'string', 'max:30', Rule::unique('estudantes', 'numero_estudante')->ignore($id)],
            'nome_completo' => ['required', 'string', 'max:255'],
            'data_nascimento' => ['nullable', 'date'],
            'sexo' => ['nullable', 'string', 'max:20'],
            'bi' => ['nullable', 'string', 'max:30', Rule::unique('estudantes', 'bi')->ignore($id)],
            'telefone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'endereco' => ['nullable', 'string', 'max:255'],
            'activo' => ['nullable', 'boolean'],
        ];
    }
}
