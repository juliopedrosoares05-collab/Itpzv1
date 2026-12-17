<?php

namespace Tests\Feature\Academico;

use App\Models\Curso;
use App\Models\Disciplina;
use App\Models\NivelAcademico;
use App\Models\PlanoCurricularItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DisciplinaPlanoCurricularTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA, User::PERFIL_TESOURARIA, User::PERFIL_PROFESSOR, User::PERFIL_ALUNO] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }
    }

    public function test_secretaria_pode_criar_disciplina(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);

        $this->actingAs($secretaria)->post(route('disciplinas.store'), [
            'codigo' => 'ANAT101',
            'nome' => 'Anatomia',
            'carga_horaria' => 60,
            'activo' => '1',
        ])->assertRedirect(route('disciplinas.index'));

        $this->assertDatabaseHas('disciplinas', [
            'codigo' => 'ANAT101',
            'nome' => 'Anatomia',
            'carga_horaria' => 60,
            'activo' => 1,
        ]);
    }

    public function test_secretaria_pode_montar_plano_curricular_por_curso_e_nivel(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);

        $curso = Curso::query()->create(['codigo' => 'TMG', 'nome' => 'TMG', 'prefixo_matricula' => '01', 'activo' => true]);
        $nivel = NivelAcademico::query()->create(['curso_id' => $curso->id, 'nome' => '1º Ano', 'ordem' => 1, 'activo' => true]);
        $disciplina = Disciplina::query()->create(['codigo' => 'BIO101', 'nome' => 'Biologia', 'activo' => true]);

        $this->actingAs($secretaria)->post(route('cursos.plano-curricular.store', $curso), [
            'nivel_academico_id' => $nivel->id,
            'disciplina_id' => $disciplina->id,
            'ordem' => 1,
        ])->assertRedirect(route('cursos.plano-curricular.show', $curso));

        $this->assertDatabaseHas('plano_curricular_itens', [
            'curso_id' => $curso->id,
            'nivel_academico_id' => $nivel->id,
            'disciplina_id' => $disciplina->id,
        ]);
    }

    public function test_nao_permite_disciplina_duplicada_no_mesmo_nivel_do_curso(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);

        $curso = Curso::query()->create(['codigo' => 'TMG', 'nome' => 'TMG', 'prefixo_matricula' => '01', 'activo' => true]);
        $nivel = NivelAcademico::query()->create(['curso_id' => $curso->id, 'nome' => '1º Ano', 'ordem' => 1, 'activo' => true]);
        $disciplina = Disciplina::query()->create(['codigo' => 'BIO101', 'nome' => 'Biologia', 'activo' => true]);

        PlanoCurricularItem::query()->create([
            'curso_id' => $curso->id,
            'nivel_academico_id' => $nivel->id,
            'disciplina_id' => $disciplina->id,
            'ordem' => 1,
            'activo' => true,
        ]);

        $response = $this->actingAs($secretaria)->post(route('cursos.plano-curricular.store', $curso), [
            'nivel_academico_id' => $nivel->id,
            'disciplina_id' => $disciplina->id,
            'ordem' => 2,
        ]);

        $response->assertSessionHasErrors(['disciplina_id']);
        $this->assertSame(1, PlanoCurricularItem::query()->count());
    }

    public function test_aluno_nao_pode_aceder_disciplinas(): void
    {
        $aluno = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $aluno->syncRoles([User::PERFIL_ALUNO]);

        $this->actingAs($aluno)->get(route('disciplinas.index'))->assertForbidden();
    }

    public function test_direcao_nao_pode_gerir_disciplinas(): void
    {
        $direcao = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $direcao->syncRoles([User::PERFIL_DIRECAO]);

        $this->actingAs($direcao)->get(route('disciplinas.index'))->assertForbidden();
        $this->actingAs($direcao)->post(route('disciplinas.store'), ['nome' => 'X'])->assertForbidden();
    }
}
