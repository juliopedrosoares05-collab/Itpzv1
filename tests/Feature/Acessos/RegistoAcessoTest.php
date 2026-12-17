<?php

namespace Tests\Feature\Acessos;

use App\Models\RegistoAcesso;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RegistoAcessoTest extends TestCase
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

    public function test_admin_ve_registos_e_filtra_por_evento_e_texto(): void
    {
        $ana = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, [
            'nome' => 'Ana Professora',
            'utilizador' => 'ana.prof',
        ]);
        $bruno = $this->utilizadorComPerfil(User::PERFIL_SECRETARIA, [
            'nome' => 'Bruno Secretaria',
            'utilizador' => 'bruno.sec',
        ]);

        RegistoAcesso::registar($ana, RegistoAcesso::ACAO_LOGIN_SUCESSO, '10.0.0.1', 'Mozilla/5.0');
        RegistoAcesso::registar($bruno, RegistoAcesso::ACAO_LOGIN_FALHA, '10.0.0.2', 'Mozilla/5.0');
        RegistoAcesso::registar($ana, RegistoAcesso::ACAO_LOGOUT, '10.0.0.1', 'Mozilla/5.0');

        $this->actingAs($this->admin())->get(route('acessos.registos.index'))
            ->assertOk()
            ->assertSee('Ana Professora')
            ->assertSee('Bruno Secretaria')
            ->assertSee('Início de sessão')
            ->assertSee('Falha de início de sessão');

        $this->actingAs($this->admin())->get(route('acessos.registos.index', ['acao' => 'login_falha']))
            ->assertOk()
            ->assertSee('Bruno Secretaria')
            ->assertSee('10.0.0.2')
            ->assertDontSee('Ana Professora');

        $this->actingAs($this->admin())->get(route('acessos.registos.index', ['q' => 'Ana']))
            ->assertOk()
            ->assertSee('Ana Professora')
            ->assertDontSee('10.0.0.2');
    }

    public function test_meus_acessos_mostra_apenas_os_registos_do_proprio(): void
    {
        $ana = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, ['nome' => 'Ana Professora']);
        $bruno = $this->utilizadorComPerfil(User::PERFIL_SECRETARIA, ['nome' => 'Bruno Secretaria']);

        RegistoAcesso::registar($ana, RegistoAcesso::ACAO_LOGIN_SUCESSO, '10.0.0.1', 'Mozilla/5.0');
        RegistoAcesso::registar($bruno, RegistoAcesso::ACAO_LOGIN_FALHA, '10.0.0.2', 'Mozilla/5.0');

        $this->actingAs($ana)->get(route('acessos.meus'))
            ->assertOk()
            ->assertSee('Meus acessos')
            ->assertSee('10.0.0.1')
            ->assertDontSee('10.0.0.2')
            ->assertDontSee('Bruno Secretaria');
    }

    public function test_perfis_nao_admin_nao_acedem_a_registos_nem_auditoria(): void
    {
        foreach ([
            User::PERFIL_DIRECAO,
            User::PERFIL_SECRETARIA,
            User::PERFIL_TESOURARIA,
            User::PERFIL_PROFESSOR,
            User::PERFIL_ALUNO,
        ] as $perfil) {
            $user = $this->utilizadorComPerfil($perfil);

            $this->actingAs($user)->get(route('acessos.registos.index'))->assertForbidden();
            $this->actingAs($user)->get(route('acessos.registos.exportar'))->assertForbidden();
            $this->actingAs($user)->get(route('acessos.auditoria.index'))->assertForbidden();
            $this->actingAs($user)->get(route('acessos.auditoria.exportar'))->assertForbidden();
        }
    }

    public function test_auditoria_lista_alteracoes_e_filtra_por_evento_e_entidade(): void
    {
        config(['audit.console' => true]);

        $alvo = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, [
            'nome' => 'Nome Antigo',
            'utilizador' => 'auditado',
        ]);
        $alvo->forceFill(['nome' => 'Nome Novo'])->save();

        $this->actingAs($this->admin())->get(route('acessos.auditoria.index'))
            ->assertOk()
            ->assertSee('Nome Antigo')
            ->assertSee('Nome Novo')
            ->assertSee('Alteração')
            ->assertSee('Utilizador');

        $this->actingAs($this->admin())->get(route('acessos.auditoria.index', ['evento' => 'created']))
            ->assertOk()
            ->assertSee('Criação');

        $this->actingAs($this->admin())->get(route('acessos.auditoria.index', ['entidade' => User::class]))
            ->assertOk()
            ->assertSee('Utilizador');
    }

    public function test_exportacao_de_registos_respeita_os_filtros(): void
    {
        $ana = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, [
            'nome' => 'Ana Professora',
            'utilizador' => 'ana.prof',
        ]);
        $bruno = $this->utilizadorComPerfil(User::PERFIL_SECRETARIA, [
            'nome' => 'Bruno Secretaria',
            'utilizador' => 'bruno.sec',
        ]);

        RegistoAcesso::registar($ana, RegistoAcesso::ACAO_LOGIN_SUCESSO, '10.0.0.1', 'Mozilla/5.0');
        RegistoAcesso::registar($bruno, RegistoAcesso::ACAO_LOGIN_FALHA, '10.0.0.2', 'Mozilla/5.0');

        $resposta = $this->actingAs($this->admin())->get(route('acessos.registos.exportar'));
        $resposta->assertOk();

        $conteudo = $resposta->streamedContent();
        $this->assertStringContainsString('Data;Utilizador;Evento;IP;Navegador', $conteudo);
        $this->assertStringContainsString('Ana Professora', $conteudo);
        $this->assertStringContainsString('Falha de início de sessão', $conteudo);

        $filtrado = $this->actingAs($this->admin())
            ->get(route('acessos.registos.exportar', ['acao' => 'login_falha']))
            ->streamedContent();

        $this->assertStringContainsString('Bruno Secretaria', $filtrado);
        $this->assertStringNotContainsString('Ana Professora', $filtrado);
    }

    public function test_exportacao_da_auditoria_respeita_os_filtros(): void
    {
        config(['audit.console' => true]);

        $alvo = $this->utilizadorComPerfil(User::PERFIL_PROFESSOR, [
            'nome' => 'Nome Antigo',
            'utilizador' => 'auditado.export',
        ]);
        $alvo->forceFill(['nome' => 'Nome Novo'])->save();

        $resposta = $this->actingAs($this->admin())->get(route('acessos.auditoria.exportar'));
        $resposta->assertOk();

        $conteudo = $resposta->streamedContent();
        $this->assertStringContainsString('Data;Utilizador;Entidade;ID;Evento;Alterações', $conteudo);
        $this->assertStringContainsString('Utilizador', $conteudo);
        $this->assertStringContainsString('Nome Novo', $conteudo);
        $this->assertStringContainsString('Alteração', $conteudo);

        $criados = $this->actingAs($this->admin())
            ->get(route('acessos.auditoria.exportar', ['evento' => 'created']))
            ->streamedContent();

        $this->assertStringContainsString('Nome Antigo', $criados);
        $this->assertStringNotContainsString('Nome Novo', $criados);
    }

    public function test_filtros_invalidos_sao_rejeitados(): void
    {
        $this->actingAs($this->admin())
            ->get(route('acessos.registos.index', ['acao' => 'inexistente']))
            ->assertSessionHasErrors('acao');

        $this->actingAs($this->admin())
            ->get(route('acessos.auditoria.index', ['evento' => 'inexistente']))
            ->assertSessionHasErrors('evento');
    }
}
