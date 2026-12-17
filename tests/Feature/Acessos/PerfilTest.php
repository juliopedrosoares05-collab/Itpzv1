<?php

namespace Tests\Feature\Acessos;

use App\Models\RegistoAcesso;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PerfilTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([
            User::PERFIL_ADMINISTRADOR,
            User::PERFIL_DIRECAO,
            User::PERFIL_SECRETARIA,
            User::PERFIL_TESOURARIA,
            User::PERFIL_PROFESSOR,
            User::PERFIL_ALUNO,
        ] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }
    }

    private function utilizadorComPerfil(string $perfil, array $atributos = []): User
    {
        $user = User::factory()->create(array_merge([
            'deve_alterar_senha' => false,
            'activo' => true,
        ], $atributos));
        $user->syncRoles([$perfil]);

        return $user;
    }

    public function test_utilizador_ve_os_proprios_dados_no_perfil(): void
    {
        $user = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, [
            'nome' => 'Professor Perfil',
            'utilizador' => 'prof.perfil',
            'email' => 'prof.perfil@example.test',
            'telefone' => '+258840000001',
        ]);

        $this->actingAs($user)->get(route('perfil.edit'))
            ->assertOk()
            ->assertSee('Professor Perfil')
            ->assertSee('prof.perfil')
            ->assertSee('prof.perfil@example.test')
            ->assertSee('Meu perfil');
    }

    public function test_actualiza_nome_sem_pedir_senha(): void
    {
        $user = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, [
            'nome' => 'Nome Antigo',
            'email' => 'antigo@example.test',
            'telefone' => '+258840000001',
        ]);

        $this->actingAs($user)->put(route('perfil.update'), [
            'nome' => 'Nome Novo',
            'email' => 'antigo@example.test',
            'telefone' => '+258840000001',
        ])->assertRedirect(route('perfil.edit'));

        $user->refresh();

        $this->assertSame('Nome Novo', $user->nome);
        $this->assertSame('antigo@example.test', $user->email);
        $this->assertSame('+258840000001', $user->telefone);
    }

    public function test_alterar_email_exige_senha_actual(): void
    {
        $user = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, [
            'email' => 'antigo@example.test',
            'telefone' => '+258840000001',
            'senha' => 'Actual@123',
        ]);

        $this->actingAs($user)->put(route('perfil.update'), [
            'nome' => $user->nome,
            'email' => 'novo@example.test',
            'telefone' => $user->telefone,
        ])->assertSessionHasErrors('senha_actual');

        $this->assertSame('antigo@example.test', $user->fresh()->email);
    }

    public function test_alterar_email_com_senha_correcta_actualiza_e_regista(): void
    {
        $user = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, [
            'email' => 'antigo@example.test',
            'telefone' => '+258840000001',
            'senha' => 'Actual@123',
        ]);

        $this->actingAs($user)->put(route('perfil.update'), [
            'nome' => $user->nome,
            'email' => 'novo@example.test',
            'telefone' => $user->telefone,
            'senha_actual' => 'Actual@123',
        ])->assertRedirect(route('perfil.edit'));

        $this->assertSame('novo@example.test', $user->fresh()->email);

        $this->assertDatabaseHas('registos_acesso', [
            'utilizador_id' => $user->id,
            'acao' => RegistoAcesso::ACAO_PERFIL_ALTERADO,
        ]);
    }

    public function test_alterar_telefone_exige_senha_actual(): void
    {
        $user = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, [
            'telefone' => '+258840000001',
        ]);

        $this->actingAs($user)->put(route('perfil.update'), [
            'nome' => $user->nome,
            'email' => $user->email,
            'telefone' => '+258840000002',
        ])->assertSessionHasErrors('senha_actual');

        $this->assertSame('+258840000001', $user->fresh()->telefone);

        $this->actingAs($user)->put(route('perfil.update'), [
            'nome' => $user->nome,
            'email' => $user->email,
            'telefone' => '+258840000002',
            'senha_actual' => 'senha-errada',
        ])->assertSessionHasErrors('senha_actual');

        $this->assertSame('+258840000001', $user->fresh()->telefone);
    }

    public function test_alterar_telefone_com_senha_correcta_actualiza_e_regista(): void
    {
        $user = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, [
            'telefone' => '+258840000001',
            'senha' => 'Actual@123',
        ]);

        $this->actingAs($user)->put(route('perfil.update'), [
            'nome' => $user->nome,
            'email' => $user->email,
            'telefone' => '+258840000002',
            'senha_actual' => 'Actual@123',
        ])->assertRedirect(route('perfil.edit'));

        $this->assertSame('+258840000002', $user->fresh()->telefone);

        $this->assertDatabaseHas('registos_acesso', [
            'utilizador_id' => $user->id,
            'acao' => RegistoAcesso::ACAO_PERFIL_ALTERADO,
        ]);
    }

    public function test_email_duplicado_e_rejeitado(): void
    {
        $this->utilizadorComPerfil(User::PERFIL_SECRETARIA, ['email' => 'ocupado@example.test']);
        $user = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, ['email' => 'livre@example.test']);

        $this->actingAs($user)->put(route('perfil.update'), [
            'nome' => $user->nome,
            'email' => 'ocupado@example.test',
            'telefone' => $user->telefone,
        ])->assertSessionHasErrors('email');
    }

    public function test_perfil_e_utilizador_nao_podem_ser_alterados_pelo_proprio(): void
    {
        $user = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, [
            'utilizador' => 'prof.original',
        ]);

        $this->actingAs($user)->put(route('perfil.update'), [
            'nome' => $user->nome,
            'email' => $user->email,
            'telefone' => $user->telefone,
            'utilizador' => 'login.alterado',
            'perfil' => User::PERFIL_ADMINISTRADOR,
        ])->assertRedirect(route('perfil.edit'));

        $user->refresh();

        $this->assertSame('prof.original', $user->utilizador);
        $this->assertTrue($user->hasRole(User::PERFIL_PROFESSOR));
        $this->assertFalse($user->hasRole(User::PERFIL_ADMINISTRADOR));
    }

    public function test_perfis_com_2fa_nao_podem_ficar_sem_email(): void
    {
        config(['acessos.dois_factores_activo' => true]);

        $admin = $this->utilizadorComPerfil(User::PERFIL_ADMINISTRADOR, [
            'email' => 'admin.perfil@example.test',
            'telefone' => '+258840000001',
            'senha' => Hash::make('Actual@123'),
        ]);

        $this->actingAs($admin)->put(route('perfil.update'), [
            'nome' => $admin->nome,
            'email' => '',
            'telefone' => $admin->telefone,
        ])->assertSessionHasErrors('email');

        $this->assertSame('admin.perfil@example.test', $admin->fresh()->email);
    }

    public function test_perfil_com_2fa_pode_nao_ter_telefone_quando_tem_email(): void
    {
        config(['acessos.dois_factores_activo' => true]);

        $admin = $this->utilizadorComPerfil(User::PERFIL_ADMINISTRADOR, [
            'email' => 'admin.sem.telefone@example.test',
            'telefone' => null,
        ]);

        $this->actingAs($admin)->put(route('perfil.update'), [
            'nome' => $admin->nome,
            'email' => $admin->email,
            'telefone' => '',
        ])->assertRedirect(route('perfil.edit'));

        $this->assertNull($admin->fresh()->telefone);
    }

    public function test_aluno_tambem_pode_aceder_ao_perfil(): void
    {
        $aluno = $this->utilizadorComPerfil(User::PERFIL_ALUNO, [
            'nome' => 'Aluno Perfil',
        ]);

        $this->actingAs($aluno)->get(route('perfil.edit'))
            ->assertOk()
            ->assertSee('Aluno Perfil')
            ->assertSee('Aluno');
    }
}
