<?php

namespace App\Http\Requests\Academico;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CursoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['administrador', 'secretaria']) ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('curso')?->id ?? $this->route('curso');

        return [
            'codigo' => ['required', 'string', 'max:20', Rule::unique('cursos', 'codigo')->ignore($id)],
            'nome' => ['required', 'string', 'max:255'],
            'duracao_anos' => ['required', 'integer', 'min:1', 'max:10'],
            'activo' => ['nullable', 'boolean'],
        ];
    }
}
