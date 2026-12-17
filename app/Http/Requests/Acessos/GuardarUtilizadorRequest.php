<?php

namespace App\Http\Requests\Acessos;

use App\Http\Controllers\Acessos\UtilizadorController;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class GuardarUtilizadorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::PERFIL_ADMINISTRADOR) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $utilizador = $this->route('user');
        $id = $utilizador instanceof User ? $utilizador->id : $utilizador;

        $senhaRules = $this->isMethod('post')
            ? ['required', 'string', Password::min(8)]
            : ['nullable', 'string', Password::min(8)];

        $perfil = (string) $this->input('perfil');
        $perfilComDoisFactores = (bool) config('acessos.dois_factores_activo', false)
            && in_array($perfil, [
                User::PERFIL_ADMINISTRADOR,
                User::PERFIL_DIRECAO,
                User::PERFIL_SECRETARIA,
                User::PERFIL_TESOURARIA,
                User::PERFIL_PROFESSOR,
            ], true);

        return [
            'nome' => ['required', 'string', 'max:255'],
            'utilizador' => ['required', 'string', 'max:50', Rule::unique('utilizadores', 'utilizador')->ignore($id)],
            'email' => [Rule::requiredIf($perfilComDoisFactores), 'nullable', 'email', 'max:255', Rule::unique('utilizadores', 'email')->ignore($id)],
            'telefone' => ['nullable', 'string', 'max:30'],
            'perfil' => ['required', 'string', Rule::in(UtilizadorController::PERFIS_INTERNOS)],
            'activo' => ['nullable', 'boolean'],
            'senha' => $senhaRules,
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nome.required' => 'Informe o nome.',
            'utilizador.required' => 'Informe o utilizador.',
            'utilizador.unique' => 'Este utilizador já existe.',
            'email.required' => 'Este perfil exige um email para o 2FA.',
            'email.email' => 'Informe um email válido.',
            'email.unique' => 'Este email já está em uso.',
            'perfil.required' => 'Selecione o perfil.',
            'perfil.in' => 'Perfil inválido.',
            'senha.required' => 'Informe a senha inicial.',
            'senha.min' => 'A senha deve ter pelo menos :min caracteres.',
        ];
    }
}
