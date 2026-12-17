<?php

namespace App\Http\Requests\Acessos;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AtualizarPerfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() instanceof User;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $user = $this->user();
        $telefoneMudou = (string) $this->input('telefone') !== (string) $user->telefone;
        $emailMudou = Str::lower(trim((string) $this->input('email')))
            !== Str::lower(trim((string) $user->email));
        $contactoMudou = $telefoneMudou || $emailMudou;

        $exige2fa = (bool) config('acessos.dois_factores_activo', false)
            && $user->hasAnyRole([
                User::PERFIL_ADMINISTRADOR,
                User::PERFIL_DIRECAO,
                User::PERFIL_SECRETARIA,
                User::PERFIL_TESOURARIA,
                User::PERFIL_PROFESSOR,
            ]);

        return [
            'nome' => ['required', 'string', 'max:255'],
            'email' => [Rule::requiredIf($exige2fa), 'nullable', 'email', 'max:255', Rule::unique('utilizadores', 'email')->ignore($user->id)],
            'telefone' => ['nullable', 'string', 'max:30'],
            'senha_actual' => [
                Rule::requiredIf($contactoMudou),
                'nullable',
                'string',
                function (string $attribute, mixed $value, \Closure $fail) use ($contactoMudou, $user): void {
                    if ($contactoMudou && ! Hash::check((string) $value, $user->senha)) {
                        $fail('A senha actual não está correcta.');
                    }
                },
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nome.required' => 'Informe o nome.',
            'email.required' => 'O seu perfil exige um email para o 2FA.',
            'email.email' => 'Informe um email válido.',
            'email.unique' => 'Este email já está em uso.',
            'senha_actual.required' => 'Confirme com a senha actual para alterar o email ou o telefone.',
        ];
    }
}
