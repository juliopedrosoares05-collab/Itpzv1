<?php

namespace Tests\Feature\Inscricoes;

use App\Models\AnoLectivo;
use App\Models\Curso;
use App\Models\Estudante;
use App\Models\Matricula;
use App\Models\NivelAcademico;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MatriculaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA, User::PERFIL_TESOURARIA, User::PERFIL_PROFESSOR, User::PERFIL_ALUNO] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }
    }

    private function base(): array
    {
        $ano = AnoLectivo::query()->create(['nome' => '2026', 'actual' => true, 'activo' => true]);
        $curso = Curso::query()->create(['codigo' => 'TMG', 'nome' => 'Técnico de Medicina Geral', 'prefixo_matricula' => '01', 'activo' => true]);
        $nivel = NivelAcademico::query()->create(['curso_id' => $curso->id, 'nome' => '1º Ano', 'ordem' => 1, 'activo' => true]);
        $estudante = Estudante::query()->create([
            'numero_estudante' => '01.0001.2026',
            'nome_completo' => 'Estudante Teste',
            'curso_id' => $curso->id,
            'ano_ingresso' => 2026,
            'estado' => 'activo',
            'activo' => true,
        ]);
        return compact('ano', 'curso', 'nivel', 'estudante');
    }

    public function test_secretaria_pode_matricular_estudante(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        $resp = $this->actingAs($secretaria)->post(route('matriculas.store'), [
            'estudante_id' => $b['estudante']->id,
            'ano_lectivo_id' => $b['ano']->id,
            'curso_id' => $b['curso']->id,
            'nivel_academico_id' => $b['nivel']->id,
            'data_matricula' => '2026-02-01',
        ]);

        $matricula = Matricula::query()->first();
        $this->assertNotNull($matricula);
        $resp->assertRedirect(route('matriculas.show', $matricula));
        $this->assertSame('MAT-2026-000001', $matricula->numero_matricula);
        $this->assertSame(Matricula::ESTADO_MATRICULADO, $matricula->estado);
        $this->assertSame($secretaria->id, $matricula->registado_por);
    }

    public function test_nao_permite_matricula_duplicada_no_mesmo_ano_lectivo(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        Matricula::query()->create([
            'estudante_id' => $b['estudante']->id,
            'ano_lectivo_id' => $b['ano']->id,
            'curso_id' => $b['curso']->id,
            'nivel_academico_id' => $b['nivel']->id,
            'numero_matricula' => 'MAT-2026-000001',
            'data_matricula' => '2026-02-01',
            'estado' => Matricula::ESTADO_MATRICULADO,
        ]);

        $resp = $this->actingAs($secretaria)->from(route('matriculas.create'))->post(route('matriculas.store'), [
            'estudante_id' => $b['estudante']->id,
            'ano_lectivo_id' => $b['ano']->id,
            'curso_id' => $b['curso']->id,
            'nivel_academico_id' => $b['nivel']->id,
            'data_matricula' => '2026-02-02',
        ]);

        $resp->assertRedirect(route('matriculas.create'));
        $resp->assertSessionHasErrors(['estudante_id']);
        $this->assertSame(1, Matricula::query()->count());
    }

    public function test_turma_deve_corresponder_ao_contexto_da_matricula(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();
        $outroAno = AnoLectivo::query()->create(['nome' => '2025', 'actual' => false, 'activo' => true]);
        $turma = Turma::query()->create([
            'ano_lectivo_id' => $outroAno->id,
            'curso_id' => $b['curso']->id,
            'nivel_academico_id' => $b['nivel']->id,
            'codigo' => 'T1',
            'nome' => 'Turma 1',
            'activo' => true,
        ]);

        $resp = $this->actingAs($secretaria)->from(route('matriculas.create'))->post(route('matriculas.store'), [
            'estudante_id' => $b['estudante']->id,
            'ano_lectivo_id' => $b['ano']->id,
            'curso_id' => $b['curso']->id,
            'nivel_academico_id' => $b['nivel']->id,
            'turma_id' => $turma->id,
            'data_matricula' => '2026-02-01',
        ]);

        $resp->assertRedirect(route('matriculas.create'));
        $resp->assertSessionHasErrors(['turma_id']);
        $this->assertSame(0, Matricula::query()->count());
    }

    public function test_direcao_pode_ver_matriculas_mas_nao_criar(): void
    {
        $direcao = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $direcao->syncRoles([User::PERFIL_DIRECAO]);
        $b = $this->base();
        $matricula = Matricula::query()->create([
            'estudante_id' => $b['estudante']->id,
            'ano_lectivo_id' => $b['ano']->id,
            'curso_id' => $b['curso']->id,
            'nivel_academico_id' => $b['nivel']->id,
            'numero_matricula' => 'MAT-2026-000001',
            'data_matricula' => '2026-02-01',
            'estado' => Matricula::ESTADO_MATRICULADO,
        ]);

        $this->actingAs($direcao)->get(route('matriculas.index'))->assertOk();
        $this->actingAs($direcao)->get(route('matriculas.show', $matricula))->assertOk();
        $this->actingAs($direcao)->get(route('matriculas.create'))->assertForbidden();
    }

    public function test_aluno_nao_pode_aceder_matriculas(): void
    {
        $aluno = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $aluno->syncRoles([User::PERFIL_ALUNO]);
        $this->actingAs($aluno)->get(route('matriculas.index'))->assertForbidden();
    }
}
