<?php

namespace App\Http\Requests\Financeiro;

use App\Financeiro\Cobranca;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CobrancaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['administrador', 'tesouraria']) ?? false;
    }

    public function rules(): array
    {
        return [
            'estudante_id' => ['required', 'integer', 'exists:estudantes,id'],
            'inscricao_id' => ['nullable', 'integer', 'exists:inscricoes,id'],
            'tipo_cobranca_id' => ['required', 'integer', 'exists:tipos_cobranca,id'],
            'ano_lectivo_id' => ['nullable', 'integer', 'exists:anos_lectivos,id'],
            'descricao' => ['nullable', 'string', 'max:255'],
            'valor_mzn' => ['required', 'numeric', 'min:0'],
            'data_vencimento' => ['nullable', 'date'],
            'estado' => ['required', 'string', Rule::in([Cobranca::ESTADO_PENDENTE, Cobranca::ESTADO_PAGA, Cobranca::ESTADO_PARCIAL, Cobranca::ESTADO_CANCELADA])],
            'referencia' => ['nullable', 'string', 'max:50', Rule::unique('cobrancas', 'referencia')->ignore($this->route('cobranca')?->id ?? $this->route('cobranca'))],
        ];
    }
}
