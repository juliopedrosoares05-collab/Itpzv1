<?php

namespace App\Http\Requests\Academico;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnoLectivoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['administrador', 'secretaria']) ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('ano_lectivo')?->id ?? $this->route('ano_lectivo');

        return [
            'nome' => ['required', 'string', 'max:20', Rule::unique('anos_lectivos', 'nome')->ignore($id)],
            'data_inicio' => ['required', 'date'],
            'data_fim' => ['required', 'date', 'after:data_inicio'],
            'activo' => ['nullable', 'boolean'],
        ];
    }
}
