<?php

namespace Tests\Feature\Academico;

use App\Models\AnoLectivo;
use App\Models\AtribuicaoDocente;
use App\Models\Curso;
use App\Models\Disciplina;
use App\Models\NivelAcademico;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TurmaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA, User::PERFIL_TESOURARIA, User::PERFIL_PROFESSOR, User::PERFIL_ALUNO] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }
    }

    private function criarBase(): array
    {
        $ano = AnoLectivo::query()->create(['nome' => '2026', 'actual' => true, 'activo' => true]);
        $curso = Curso::query()->create(['codigo' => 'TMG', 'nome' => 'TMG', 'prefixo_matricula' => '01', 'activo' => true]);
        $nivel = NivelAcademico::query()->create(['curso_id' => $curso->id, 'nome' => '1º Ano', 'ordem' => 1, 'activo' => true]);
        return compact('ano', 'curso', 'nivel');
    }

    public function test_secretaria_pode_criar_turma(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $base = $this->criarBase();

        $this->actingAs($secretaria)->post(route('turmas.store'), [
            'ano_lectivo_id' => $base['ano']->id,
            'curso_id' => $base['curso']->id,
            'nivel_academico_id' => $base['nivel']->id,
            'codigo' => 'TMG1A-2026',
            'nome' => 'TMG 1º Ano A',
            'turno' => 'Manhã',
            'capacidade' => 40,
            'activo' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('turmas', [
            'codigo' => 'TMG1A-2026',
            'curso_id' => $base['curso']->id,
            'nivel_academico_id' => $base['nivel']->id,
            'turno' => 'Manhã',
        ]);
    }

    public function test_nivel_deve_pertencer_ao_curso_da_turma(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $base = $this->criarBase();
        $outroCurso = Curso::query()->create(['codigo' => 'EG', 'nome' => 'EG', 'prefixo_matricula' => '02', 'activo' => true]);

        $response = $this->actingAs($secretaria)->from(route('turmas.create'))->post(route('turmas.store'), [
            'ano_lectivo_id' => $base['ano']->id,
            'curso_id' => $outroCurso->id,
            'nivel_academico_id' => $base['nivel']->id, // nivel do TMG
            'codigo' => 'X1',
            'nome' => 'Turma X',
        ]);

        $response->assertRedirect(route('turmas.create'));
        $response->assertSessionHasErrors(['nivel_academico_id' => 'O nível deve pertencer ao curso seleccionado.']);
        $this->assertDatabaseCount('turmas', 0);
    }

    public function test_secretaria_pode_atribuir_professor_a_turma(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $professor = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $professor->syncRoles([User::PERFIL_PROFESSOR]);

        $base = $this->criarBase();
        $turma = Turma::query()->create([
            'ano_lectivo_id' => $base['ano']->id,
            'curso_id' => $base['curso']->id,
            'nivel_academico_id' => $base['nivel']->id,
            'codigo' => 'TMG1A-2026',
            'nome' => 'TMG 1º Ano A',
            'activo' => true,
        ]);
        $disciplina = Disciplina::query()->create(['nome' => 'Anatomia', 'activo' => true]);

        $this->actingAs($secretaria)->post(route('turmas.atribuicoes.store', $turma), [
            'disciplina_id' => $disciplina->id,
            'user_id' => $professor->id,
        ])->assertRedirect(route('turmas.show', $turma));

        $this->assertDatabaseHas('atribuicoes_docentes', [
            'turma_id' => $turma->id,
            'disciplina_id' => $disciplina->id,
            'user_id' => $professor->id,
        ]);
    }

    public function test_nao_permite_atribuir_utilizador_sem_perfil_professor(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $aluno = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $aluno->syncRoles([User::PERFIL_ALUNO]);

        $base = $this->criarBase();
        $turma = Turma::query()->create([
            'ano_lectivo_id' => $base['ano']->id,
            'curso_id' => $base['curso']->id,
            'nivel_academico_id' => $base['nivel']->id,
            'codigo' => 'TMG1A-2026',
            'nome' => 'TMG 1º Ano A',
            'activo' => true,
        ]);
        $disciplina = Disciplina::query()->create(['nome' => 'Anatomia', 'activo' => true]);

        $response = $this->actingAs($secretaria)->post(route('turmas.atribuicoes.store', $turma), [
            'disciplina_id' => $disciplina->id,
            'user_id' => $aluno->id,
        ]);

        $response->assertSessionHasErrors(['user_id']);
        $this->assertSame(0, AtribuicaoDocente::query()->count());
    }

    public function test_direcao_pode_ver_turma_mas_nao_criar(): void
    {
        $direcao = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $direcao->syncRoles([User::PERFIL_DIRECAO]);
        $base = $this->criarBase();
        $turma = Turma::query()->create([
            'ano_lectivo_id' => $base['ano']->id,
            'curso_id' => $base['curso']->id,
            'nivel_academico_id' => $base['nivel']->id,
            'codigo' => 'TMG1A-2026',
            'nome' => 'TMG 1º Ano A',
            'activo' => true,
        ]);

        $this->actingAs($direcao)->get(route('turmas.index'))->assertOk();
        $this->actingAs($direcao)->get(route('turmas.show', $turma))->assertOk();
        $this->actingAs($direcao)->get(route('turmas.create'))->assertForbidden();
    }

    public function test_aluno_nao_pode_aceder_turmas(): void
    {
        $aluno = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $aluno->syncRoles([User::PERFIL_ALUNO]);

        $this->actingAs($aluno)->get(route('turmas.index'))->assertForbidden();
    }
}
