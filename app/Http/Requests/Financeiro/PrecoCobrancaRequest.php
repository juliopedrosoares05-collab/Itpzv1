<?php

namespace App\Http\Requests\Financeiro;

use Illuminate\Foundation\Http\FormRequest;

class PrecoCobrancaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['administrador', 'tesouraria']) ?? false;
    }

    public function rules(): array
    {
        return [
            'curso_id' => ['nullable', 'integer', 'exists:cursos,id'],
            'ano_lectivo_id' => ['nullable', 'integer', 'exists:anos_lectivos,id'],
            'ano_curricular' => ['nullable', 'integer', 'min:1', 'max:10'],
            'valor_mzn' => ['required', 'numeric', 'min:0'],
            'activo' => ['nullable', 'boolean'],
        ];
    }
}
