<?php

namespace App\Http\Requests\Academico;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DisciplinaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['administrador', 'secretaria']) ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('disciplina')?->id ?? $this->route('disciplina');

        return [
            'codigo' => ['nullable', 'string', 'max:30', Rule::unique('disciplinas', 'codigo')->ignore($id)],
            'nome' => ['required', 'string', 'max:255'],
            'activo' => ['nullable', 'boolean'],
        ];
    }
}
