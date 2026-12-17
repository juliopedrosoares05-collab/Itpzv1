<?php

namespace App\Http\Requests\Academico;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TurmaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['administrador', 'secretaria']) ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('turma')?->id ?? $this->route('turma');

        return [
            'ano_lectivo_id' => ['required', 'integer', 'exists:anos_lectivos,id'],
            'curso_id' => ['required', 'integer', 'exists:cursos,id'],
            'ano_curricular' => ['required', 'integer', 'min:1', 'max:10'],
            'nome' => [
                'required', 'string', 'max:30',
                Rule::unique('turmas', 'nome')
                    ->where('ano_lectivo_id', $this->input('ano_lectivo_id'))
                    ->where('curso_id', $this->input('curso_id'))
                    ->where('ano_curricular', $this->input('ano_curricular'))
                    ->ignore($id),
            ],
            'turno' => ['nullable', 'string', 'max:30'],
            'activo' => ['nullable', 'boolean'],
        ];
    }
}
