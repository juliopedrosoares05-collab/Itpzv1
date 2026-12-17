<?php

namespace App\Http\Requests\Financeiro;

use App\Financeiro\Pagamento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PagamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['administrador', 'tesouraria']) ?? false;
    }

    public function rules(): array
    {
        return [
            'cobranca_id' => ['required', 'integer', 'exists:cobrancas,id'],
            'valor_mzn' => ['required', 'numeric', 'min:0.01'],
            'metodo' => ['required', 'string', Rule::in(array_keys(Pagamento::METODOS))],
            'referencia_externa' => ['nullable', 'string', 'max:100'],
            'data_pagamento' => ['required', 'date'],
            'observacoes' => ['nullable', 'string', 'max:1000'],
            'codigo_transacao' => ['required', 'string', 'max:50'],
        ];
    }
}
