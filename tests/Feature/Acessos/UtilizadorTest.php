<?php

namespace Tests\Feature\Acessos;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UtilizadorTest extends TestCase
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

    private function admin(): User
    {
        return User::factory()->administrador()->create([
            'deve_alterar_senha' => false,
            'activo' => true,
            'telefone' => '+258840000000',
        ]);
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

    public function test_admin_acede_a_lista_e_ao_formulario(): void
    {
        $this->actingAs($this->admin())->get(route('acessos.utilizadores.index'))
            ->assertOk()
            ->assertSee('Utilizadores internos')
            ->assertSee('Novo utilizador');

        $this->actingAs($this->admin())->get(route('acessos.utilizadores.create'))
            ->assertOk()
            ->assertSee('Senha inicial');
    }

    public function test_perfis_nao_admin_recebem_403(): void
    {
        foreach ([
            User::PERFIL_DIRECAO,
            User::PERFIL_SECRETARIA,
            User::PERFIL_TESOURARIA,
            User::PERFIL_PROFESSOR,
            User::PERFIL_ALUNO,
        ] as $perfil) {
            $this->actingAs($this->utilizadorComPerfil($perfil))
                ->get(route('acessos.utilizadores.index'))
                ->assertForbidden();
        }
    }

    public function test_admin_cria_utilizador_com_senha_temporaria(): void
    {
        $this->actingAs($this->admin())->post(route('acessos.utilizadores.store'), [
            'nome' => 'Prof. Novo',
            'utilizador' => 'prof.novo',
            'email' => 'prof.novo@example.test',
            'telefone' => '+258860000000',
            'perfil' => User::PERFIL_PROFESSOR,
            'activo' => '1',
            'senha' => 'Password@123',
        ])->assertRedirect(route('acessos.utilizadores.index'));

        $user = User::query()->where('utilizador', 'prof.novo')->firstOrFail();

        $this->assertTrue($user->activo);
        $this->assertTrue($user->deve_alterar_senha);
        $this->assertTrue($user->hasRole(User::PERFIL_PROFESSOR));
        $this->assertTrue(Hash::check('Password@123', $user->senha));
    }

    public function test_utilizador_duplicado_e_rejeitado(): void
    {
        $existente = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, ['utilizador' => 'repetido']);

        $this->actingAs($this->admin())->post(route('acessos.utilizadores.store'), [
            'nome' => 'Outro',
            'utilizador' => $existente->utilizador,
            'email' => 'outro@example.test',
            'perfil' => User::PERFIL_PROFESSOR,
            'senha' => 'Password@123',
        ])->assertSessionHasErrors('utilizador');
    }

    public function test_email_obrigatorio_para_perfis_com_2fa(): void
    {
        config(['acessos.dois_factores_activo' => true]);

        foreach ([
            User::PERFIL_ADMINISTRADOR,
            User::PERFIL_DIRECAO,
            User::PERFIL_SECRETARIA,
            User::PERFIL_TESOURARIA,
            User::PERFIL_PROFESSOR,
        ] as $indice => $perfil) {
            $this->actingAs($this->admin())->post(route('acessos.utilizadores.store'), [
                'nome' => 'Sem Email '.$indice,
                'utilizador' => 'sem.email.'.$indice,
                'perfil' => $perfil,
                'senha' => 'Password@123',
            ])->assertSessionHasErrors('email');
        }
    }

    public function test_admin_actualiza_dados_sem_alterar_senha(): void
    {
        $alvo = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, ['utilizador' => 'alvo']);

        $this->actingAs($this->admin())->put(route('acessos.utilizadores.update', $alvo), [
            'nome' => 'Nome Actualizado',
            'utilizador' => 'alvo',
            'email' => 'actualizado@example.test',
            'perfil' => User::PERFIL_PROFESSOR,
            'activo' => '1',
        ])->assertRedirect(route('acessos.utilizadores.index'));

        $alvo->refresh();

        $this->assertSame('Nome Actualizado', $alvo->nome);
        $this->assertSame('actualizado@example.test', $alvo->email);
        $this->assertFalse($alvo->deve_alterar_senha);
    }

    public function test_actualizacao_com_nova_senha_obriga_troca(): void
    {
        $alvo = $this->utilizadorComPerfil(User::PERFIL_SECRETARIA, ['utilizador' => 'alvo.senha']);

        $this->actingAs($this->admin())->put(route('acessos.utilizadores.update', $alvo), [
            'nome' => $alvo->nome,
            'utilizador' => $alvo->utilizador,
            'email' => $alvo->email,
            'perfil' => User::PERFIL_SECRETARIA,
            'activo' => '1',
            'senha' => 'NovaSenha@123',
        ])->assertRedirect(route('acessos.utilizadores.index'));

        $alvo->refresh();

        $this->assertTrue(Hash::check('NovaSenha@123', $alvo->senha));
        $this->assertTrue($alvo->deve_alterar_senha);
        $this->assertNotNull($alvo->senha_alterada_em);
    }

    public function test_admin_nao_pode_remover_o_proprio_perfil_de_administrador(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put(route('acessos.utilizadores.update', $admin), [
            'nome' => $admin->nome,
            'utilizador' => $admin->utilizador,
            'email' => $admin->email,
            'perfil' => User::PERFIL_PROFESSOR,
            'activo' => '1',
        ])->assertSessionHasErrors('perfil');

        $this->assertTrue($admin->fresh()->hasRole(User::PERFIL_ADMINISTRADOR));
    }

    public function test_toggle_estado_desactiva_mas_nao_apaga(): void
    {
        $alvo = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, ['utilizador' => 'toggle']);

        $this->actingAs($this->admin())->patch(route('acessos.utilizadores.estado', $alvo))
            ->assertRedirect();

        $this->assertFalse($alvo->fresh()->activo);
        $this->assertNotSoftDeleted($alvo);
        $this->assertDatabaseHas('utilizadores', ['id' => $alvo->id, 'activo' => false]);
    }

    public function test_admin_nao_pode_desactivar_a_propria_conta(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->patch(route('acessos.utilizadores.estado', $admin))
            ->assertSessionHasErrors('estado');

        $this->assertTrue($admin->fresh()->activo);
    }

    public function test_repor_senha_gera_temporaria_e_obriga_troca(): void
    {
        $alvo = $this->utilizadorComPerfil(User::PERFIL_TESOURARIA, [
            'utilizador' => 'repor',
            'senha' => Hash::make('AntigaSenha@123'),
        ]);

        $resposta = $this->actingAs($this->admin())
            ->post(route('acessos.utilizadores.repor-senha', $alvo))
            ->assertRedirect();

        $estado = (string) $resposta->getSession()->get('status');
        $this->assertStringContainsString('Senha reposta', $estado);
        $this->assertMatchesRegularExpression('/Mudar@\d{6}/', $estado);

        preg_match('/Mudar@\d{6}/', $estado, $encontrado);
        $alvo->refresh();

        $this->assertTrue($alvo->deve_alterar_senha);
        $this->assertTrue(Hash::check($encontrado[0], $alvo->senha));
        $this->assertFalse(Hash::check('AntigaSenha@123', $alvo->senha));
    }

    public function test_contas_de_aluno_nao_sao_geridas_neste_modulo(): void
    {
        $aluno = $this->utilizadorComPerfil(User::PERFIL_ALUNO, [
            'utilizador' => 'aluno.teste',
            'nome' => 'Aluno Teste',
        ]);

        $this->actingAs($this->admin())->get(route('acessos.utilizadores.edit', $aluno))
            ->assertNotFound();

        $this->actingAs($this->admin())->get(route('acessos.utilizadores.index'))
            ->assertOk()
            ->assertDontSee('aluno.teste');
    }

    public function test_alteracoes_sao_auditadas(): void
    {
        config(['audit.console' => true]);

        $alvo = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, ['utilizador' => 'auditado']);

        $this->actingAs($this->admin())->put(route('acessos.utilizadores.update', $alvo), [
            'nome' => 'Nome Auditado',
            'utilizador' => 'auditado',
            'email' => $alvo->email,
            'perfil' => User::PERFIL_PROFESSOR,
            'activo' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('auditorias', [
            'auditable_type' => User::class,
            'auditable_id' => $alvo->id,
            'event' => 'updated',
        ]);
    }
}
