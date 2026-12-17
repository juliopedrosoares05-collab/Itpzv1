<?php

namespace App\Http\Requests\Academico;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AtribuicaoDocenteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['administrador', 'secretaria']) ?? false;
    }

    public function rules(): array
    {
        $turmaId = $this->route('turma')?->id ?? $this->route('turma');

        return [
            'disciplina_id' => [
                'required', 'integer', 'exists:disciplinas,id',
                Rule::unique('atribuicoes_docentes', 'disciplina_id')->where('turma_id', $turmaId),
            ],
            'professor_id' => [
                'required', 'integer',
                Rule::exists('utilizadores', 'id')->where('activo', true),
            ],
            'activo' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $professorId = $this->input('professor_id');
            if ($professorId) {
                $professor = User::query()->find($professorId);
                if (! $professor || ! $professor->hasRole(User::PERFIL_PROFESSOR)) {
                    $validator->errors()->add('professor_id', 'O utilizador seleccionado n?o ? um professor v?lido.');
                }
            }
        });
    }
}
