<?php

namespace App\Http\Requests\Academico;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PeriodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['administrador', 'secretaria']) ?? false;
    }

    public function rules(): array
    {
        $anoId = $this->route('ano_lectivo')?->id ?? $this->route('ano_lectivo');
        $id = $this->route('periodo')?->id ?? $this->route('periodo');

        return [
            'nome' => ['required', 'string', 'max:50'],
            'numero' => ['required', 'integer', 'min:1', 'max:6', Rule::unique('periodos', 'numero')->where('ano_lectivo_id', $anoId)->ignore($id)],
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
            'activo' => ['nullable', 'boolean'],
        ];
    }
}
