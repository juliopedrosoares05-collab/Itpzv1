<?php

namespace App\Http\Requests\Inscricoes;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class JanelaInscricaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole([User::PERFIL_ADMINISTRADOR, User::PERFIL_SECRETARIA]) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $anoMax = (int) now()->format('Y') + 5;

        return [
            'nome' => ['required', 'string', 'max:120'],
            'ano' => ['required', 'integer', 'min:2026', 'max:'.$anoMax],
            'semestre' => ['required', 'integer', 'in:1,2'],
            'inicio_em' => ['required', 'date'],
            'fim_em' => ['required', 'date', 'after:inicio_em', 'after_or_equal:today'],
            'activo' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nome.required' => 'Informe o nome da janela de inscrição.',
            'ano.required' => 'Seleccione o ano.',
            'ano.min' => 'O ano deve ser 2026 ou posterior.',
            'semestre.required' => 'Seleccione o semestre.',
            'semestre.in' => 'Seleccione um semestre válido.',
            'inicio_em.required' => 'Informe a data e hora de abertura.',
            'fim_em.required' => 'Informe a data e hora de fecho.',
            'fim_em.after' => 'A data de fecho deve ser posterior à data de abertura.',
            'fim_em.after_or_equal' => 'O período seleccionado já está ultrapassado. Escolha um período de inscrição dentro dos parâmetros.',
        ];
    }
}
