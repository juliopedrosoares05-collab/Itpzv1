<?php

namespace Tests\Feature\Academico;

use App\Models\Curso;
use App\Models\NivelAcademico;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CursoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA, User::PERFIL_TESOURARIA, User::PERFIL_PROFESSOR, User::PERFIL_ALUNO] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }
    }

    public function test_secretaria_pode_criar_curso_e_nivel(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);

        $this->actingAs($secretaria)->post(route('cursos.store'), [
            'codigo' => 'TMG',
            'nome' => 'Técnico de Medicina Geral',
            'prefixo_matricula' => '01',
            'duracao_anos' => 3,
            'descricao' => 'Curso de saúde',
            'activo' => '1',
        ])->assertRedirect(route('cursos.index'));

        $curso = Curso::query()->where('codigo', 'TMG')->first();
        $this->assertNotNull($curso);
        $this->assertSame('01', $curso->prefixo_matricula);
        $this->assertTrue($curso->activo);
        $this->assertSame(3, $curso->duracao_anos);

        $this->actingAs($secretaria)->post(route('cursos.niveis.store', $curso), [
            'nome' => '1º Ano',
            'ordem' => 1,
        ])->assertRedirect(route('cursos.show', $curso));

        $this->assertDatabaseHas('niveis_academicos', [
            'curso_id' => $curso->id,
            'nome' => '1º Ano',
            'ordem' => 1,
            'activo' => 1,
        ]);
    }

    public function test_secretaria_pode_actualizar_curso(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $curso = Curso::query()->create(['codigo' => 'EG', 'nome' => 'Enfermagem', 'prefixo_matricula' => '02', 'activo' => true]);

        $this->actingAs($secretaria)->put(route('cursos.update', $curso), [
            'codigo' => 'EG',
            'nome' => 'Enfermagem Geral',
            'prefixo_matricula' => '02',
            'duracao_anos' => 3,
            'activo' => '1',
        ])->assertRedirect(route('cursos.show', $curso));

        $this->assertSame('Enfermagem Geral', $curso->fresh()->nome);
        $this->assertSame(3, $curso->fresh()->duracao_anos);
    }

    public function test_direcao_pode_ver_mas_nao_gerir_cursos(): void
    {
        $direcao = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $direcao->syncRoles([User::PERFIL_DIRECAO]);
        $curso = Curso::query()->create(['codigo' => 'TMG', 'nome' => 'TMG', 'prefixo_matricula' => '01', 'activo' => true]);

        $this->actingAs($direcao)->get(route('cursos.index'))->assertOk();
        $this->actingAs($direcao)->get(route('cursos.show', $curso))->assertOk();
        $this->actingAs($direcao)->get(route('cursos.create'))->assertForbidden();
        $this->actingAs($direcao)->post(route('cursos.store'), [
            'codigo' => 'X', 'nome' => 'X', 'prefixo_matricula' => '09',
        ])->assertForbidden();
    }

    public function test_aluno_nao_pode_aceder_cursos(): void
    {
        $aluno = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $aluno->syncRoles([User::PERFIL_ALUNO]);

        $this->actingAs($aluno)->get(route('cursos.index'))->assertForbidden();
    }

    public function test_nao_permite_prefixo_duplicado(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        Curso::query()->create(['codigo' => 'TMG', 'nome' => 'TMG', 'prefixo_matricula' => '01', 'activo' => true]);

        $response = $this->actingAs($secretaria)->from(route('cursos.create'))->post(route('cursos.store'), [
            'codigo' => 'EG',
            'nome' => 'Enfermagem Geral',
            'prefixo_matricula' => '01',
            'activo' => '1',
        ]);

        $response->assertRedirect(route('cursos.create'));
        $response->assertSessionHasErrors(['prefixo_matricula']);
        $this->assertDatabaseMissing('cursos', ['codigo' => 'EG']);
    }

    public function test_toggle_activo_curso(): void
    {
        $admin = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $admin->syncRoles([User::PERFIL_ADMINISTRADOR]);
        $curso = Curso::query()->create(['codigo' => 'TMG', 'nome' => 'TMG', 'prefixo_matricula' => '01', 'activo' => true]);

        $this->actingAs($admin)->patch(route('cursos.estado', $curso))->assertRedirect();
        $this->assertFalse($curso->fresh()->activo);

        $this->actingAs($admin)->patch(route('cursos.estado', $curso))->assertRedirect();
        $this->assertTrue($curso->fresh()->activo);
    }
}
