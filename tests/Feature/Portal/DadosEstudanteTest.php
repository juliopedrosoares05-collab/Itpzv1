<?php

namespace Tests\Feature\Portal;

use App\Models\AnoLectivo;
use App\Models\Curso;
use App\Models\Estudante;
use App\Models\Matricula;
use App\Models\NivelAcademico;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DadosEstudanteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA, User::PERFIL_TESOURARIA, User::PERFIL_PROFESSOR, User::PERFIL_ALUNO] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }
    }

    public function test_aluno_ve_apenas_os_seus_proprios_dados(): void
    {
        $ano = AnoLectivo::query()->create(['nome' => '2026', 'actual' => true, 'activo' => true]);
        $curso = Curso::query()->create(['codigo' => 'TMG', 'nome' => 'Técnico de Medicina Geral', 'prefixo_matricula' => '01', 'activo' => true]);
        $nivel = NivelAcademico::query()->create(['curso_id' => $curso->id, 'nome' => '1º Ano', 'ordem' => 1, 'activo' => true]);

        $conta = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $conta->syncRoles([User::PERFIL_ALUNO]);

        $estudante = Estudante::query()->create([
            'numero_estudante' => '01.0001.2026',
            'nome_completo' => 'Estudante Um',
            'sexo' => 'F',
            'telefone' => '823456789',
            'email' => 'estudante.um@example.test',
            'curso_id' => $curso->id,
            'ano_ingresso' => 2026,
            'estado' => 'activo',
            'activo' => true,
            'utilizador_id' => $conta->id,
        ]);

        $outro = Estudante::query()->create([
            'numero_estudante' => '02.0002.2026',
            'nome_completo' => 'Estudante Dois',
            'curso_id' => $curso->id,
            'ano_ingresso' => 2026,
            'estado' => 'activo',
            'activo' => true,
        ]);

        Matricula::query()->create([
            'estudante_id' => $estudante->id,
            'ano_lectivo_id' => $ano->id,
            'curso_id' => $curso->id,
            'nivel_academico_id' => $nivel->id,
            'numero_matricula' => 'MAT-2026-000001',
            'data_matricula' => '2026-02-01',
            'estado' => Matricula::ESTADO_MATRICULADO,
        ]);

        $resposta = $this->actingAs($conta)->get(route('portal.meus-dados'))
            ->assertOk()
            ->assertSee('Dados do Estudante')
            ->assertSee('01.0001.2026')
            ->assertSee('Estudante Um')
            ->assertSee('823456789')
            ->assertSee('estudante.um@example.test')
            ->assertSee('MAT-2026-000001')
            ->assertSee('Técnico de Medicina Geral')
            ->assertSee('Meu perfil')
            ->assertDontSee('Personalizações')
            ->assertDontSee($outro->numero_estudante)
            ->assertDontSee($outro->nome_completo);

        $this->assertStringContainsString('Feminino', $resposta->getContent());
    }

    public function test_aluno_sem_registo_de_estudante_e_avisado(): void
    {
        $conta = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $conta->syncRoles([User::PERFIL_ALUNO]);

        $this->actingAs($conta)->get(route('portal.meus-dados'))
            ->assertRedirect(route('painel'))
            ->assertSessionHasErrors('portal');
    }

    public function test_utilizador_sem_perfil_aluno_nao_acede_aos_dados_do_estudante(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);

        $this->actingAs($secretaria)->get(route('portal.meus-dados'))->assertForbidden();
    }
}
