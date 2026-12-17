<?php

namespace App\Http\Requests\Estudantes;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarEstudanteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $estudanteId = $this->route('estudante')?->id;
        $utilizadorId = $this->route('estudante')?->utilizador_id;

        $rules = [
            'nome_completo' => ['required', 'string', 'max:150'],
            'sexo' => ['nullable', Rule::in(['M', 'F'])],
            'data_nascimento' => ['nullable', 'date', 'before:today'],
            'naturalidade' => ['nullable', 'string', 'max:100'],
            'provincia' => ['nullable', 'string', 'max:100'],
            'distrito' => ['nullable', 'string', 'max:100'],
            'bi_numero' => ['nullable', 'string', 'max:40', Rule::unique('estudantes', 'bi_numero')->ignore($estudanteId)],
            'nuit' => ['nullable', 'string', 'max:30'],
            'telefone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('estudantes', 'email')->ignore($estudanteId), Rule::unique('utilizadores', 'email')->ignore($utilizadorId)],
            'morada' => ['nullable', 'string', 'max:500'],
            'nome_pai' => ['nullable', 'string', 'max:150'],
            'nome_mae' => ['nullable', 'string', 'max:150'],
            'regime' => ['nullable', 'string', 'max:30'],
            'centro' => ['nullable', 'string', 'max:100'],
            'turno' => ['nullable', 'string', 'max:30'],
            'estado_civil' => ['nullable', 'string', 'max:30'],
            'observacoes' => ['nullable', 'string', 'max:1000'],
        ];

        if ($this->isMethod('post')) {
            $rules['curso_id'] = ['required', 'integer', 'exists:cursos,id'];
            $rules['ano_ingresso'] = ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 1)];
            $rules['senha'] = ['nullable', 'string', 'min:8', 'confirmed'];
        } else {
            // na edição não alteramos curso/ano (número já gerado)
            $rules['curso_id'] = ['prohibited'];
            $rules['ano_ingresso'] = ['prohibited'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nome_completo.required' => 'Informe o nome completo do estudante.',
            'curso_id.required' => 'Seleccione o curso.',
            'curso_id.exists' => 'Curso seleccionado inválido.',
            'ano_ingresso.required' => 'Informe o ano de ingresso.',
            'bi_numero.unique' => 'Este número de BI já está registado.',
            'email.unique' => 'Este email já está em uso.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior a hoje.',
        ];
    }
}
