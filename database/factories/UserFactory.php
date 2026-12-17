<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'utilizador' => fake()->unique()->numerify('########'),
            'email' => fake()->unique()->safeEmail(),
            'telefone' => fake()->optional()->numerify('8########'),
            'senha' => static::$password ??= Hash::make('password'),
            'deve_alterar_senha' => false,
            'senha_alterada_em' => null,
            'activo' => true,
            'ultimo_acesso_em' => null,
            'token_lembrar' => Str::random(10),
        ];
    }

    public function administrador(): static
    {
        return $this->afterCreating(fn (User $user) => $user->syncRoles([User::PERFIL_ADMINISTRADOR]));
    }

    public function direcao(): static
    {
        return $this->afterCreating(fn (User $user) => $user->syncRoles([User::PERFIL_DIRECAO]));
    }

    public function secretaria(): static
    {
        return $this->afterCreating(fn (User $user) => $user->syncRoles([User::PERFIL_SECRETARIA]));
    }

    public function tesouraria(): static
    {
        return $this->afterCreating(fn (User $user) => $user->syncRoles([User::PERFIL_TESOURARIA]));
    }

    public function professor(): static
    {
        return $this->afterCreating(fn (User $user) => $user->syncRoles([User::PERFIL_PROFESSOR]));
    }

    public function aluno(): static
    {
        return $this->afterCreating(fn (User $user) => $user->syncRoles([User::PERFIL_ALUNO]));
    }
}
