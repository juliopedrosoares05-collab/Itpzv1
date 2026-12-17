<?php

namespace App\Http\Requests\Financeiro;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TipoCobrancaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['administrador', 'tesouraria']) ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('tipo_cobranca')?->id ?? $this->route('tipo_cobranca');

        return [
            'codigo' => ['required', 'string', 'max:30', Rule::unique('tipos_cobranca', 'codigo')->ignore($id)],
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string', 'max:255'],
            'activo' => ['nullable', 'boolean'],
        ];
    }
}
