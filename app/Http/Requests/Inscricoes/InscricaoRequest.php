<?php

namespace App\Http\Requests\Inscricoes;

use App\Inscricoes\Inscricao;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InscricaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['administrador', 'secretaria']) ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('inscricao')?->id ?? $this->route('inscricao');

        return [
            'estudante_id' => [
                'required', 'integer', 'exists:estudantes,id',
                Rule::unique('inscricoes', 'estudante_id')
                    ->where('ano_lectivo_id', $this->input('ano_lectivo_id'))
                    ->ignore($id),
            ],
            'ano_lectivo_id' => ['required', 'integer', 'exists:anos_lectivos,id'],
            'curso_id' => ['required', 'integer', 'exists:cursos,id'],
            'turma_id' => ['nullable', 'integer', 'exists:turmas,id'],
            'ano_curricular' => ['required', 'integer', 'min:1', 'max:10'],
            'tipo' => ['required', 'string', Rule::in([Inscricao::TIPO_INSCRICAO, Inscricao::TIPO_CONFIRMACAO])],
            'estado' => ['required', 'string', Rule::in([Inscricao::ESTADO_PENDENTE, Inscricao::ESTADO_CONFIRMADA, Inscricao::ESTADO_CANCELADA])],
            'data_inscricao' => ['required', 'date'],
            'observacoes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
