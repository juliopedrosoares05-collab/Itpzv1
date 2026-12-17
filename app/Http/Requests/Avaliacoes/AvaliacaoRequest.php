<?php

namespace App\Http\Requests\Avaliacoes;

use App\Avaliacoes\Avaliacao;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AvaliacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::PERFIL_PROFESSOR) ?? false;
    }

    public function rules(): array
    {
        $atribuicaoId = $this->route('atribuicao')?->id ?? $this->route('atribuicao');

        return [
            'inscricao_id' => [
                'required', 'integer', 'exists:inscricoes,id',
                Rule::unique('avaliacoes', 'inscricao_id')
                    ->where('atribuicao_docente_id', $atribuicaoId)
                    ->where('tipo_avaliacao', $this->input('tipo_avaliacao')),
            ],
            'tipo_avaliacao' => ['required', 'string', Rule::in(Avaliacao::TIPOS)],
            'nota' => ['required', 'numeric', 'min:0', 'max:20'],
            'data_avaliacao' => ['nullable', 'date'],
            'observacoes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
