<?php

namespace App\Http\Requests\Academico;

use Illuminate\Foundation\Http\FormRequest;

class PlanoCurricularRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['administrador', 'secretaria']) ?? false;
    }

    public function rules(): array
    {
        $cursoId = $this->route('curso')?->id ?? $this->route('curso');

        return [
            'disciplina_id' => ['required', 'integer', 'exists:disciplinas,id'],
            'ano_curricular' => ['required', 'integer', 'min:1', 'max:10'],
            'semestre' => ['required', 'integer', 'min:1', 'max:6'],
            'carga_horaria' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'obrigatoria' => ['nullable', 'boolean'],
        ];
    }
}
