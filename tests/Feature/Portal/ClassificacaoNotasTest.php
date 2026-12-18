<?php

namespace Tests\Feature\Portal;

use App\Models\AnoLectivo;
use App\Models\Avaliacao;
use App\Models\Curso;
use App\Models\Disciplina;
use App\Models\Estudante;
use App\Models\Matricula;
use App\Models\NivelAcademico;
use App\Models\Nota;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ClassificacaoNotasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA, User::PERFIL_TESOURARIA, User::PERFIL_PROFESSOR, User::PERFIL_ALUNO] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }
    }

    private function criarBase(string $valorNota): array
    {
        $ano = AnoLectivo::query()->create(['nome' => '2026', 'actual' => true, 'activo' => true]);
        $curso = Curso::query()->create(['codigo' => 'TMG', 'nome' => 'Técnico de Medicina Geral', 'prefixo_matricula' => '01', 'activo' => true]);
        $nivel = NivelAcademico::query()->create(['curso_id' => $curso->id, 'nome' => '1º Ano', 'ordem' => 1, 'activo' => true]);
        $turma = Turma::query()->create([
            'ano_lectivo_id' => $ano->id,
            'curso_id' => $curso->id,
            'nivel_academico_id' => $nivel->id,
            'codigo' => 'TMG-26-A',
            'nome' => 'Turma A',
            'activo' => true,
        ]);
        $disciplina = Disciplina::query()->create(['codigo' => 'ANAT', 'nome' => 'Anatomia', 'activo' => true]);

        $conta = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $conta->syncRoles([User::PERFIL_ALUNO]);

        $estudante = Estudante::query()->create([
            'numero_estudante' => '01.0001.2026',
            'nome_completo' => 'Estudante Teste',
            'curso_id' => $curso->id,
            'ano_ingresso' => 2026,
            'estado' => 'activo',
            'activo' => true,
            'utilizador_id' => $conta->id,
        ]);

        $matricula = Matricula::query()->create([
            'estudante_id' => $estudante->id,
            'ano_lectivo_id' => $ano->id,
            'curso_id' => $curso->id,
            'nivel_academico_id' => $nivel->id,
            'turma_id' => $turma->id,
            'numero_matricula' => 'MAT-2026-000001',
            'data_matricula' => '2026-02-01',
            'estado' => Matricula::ESTADO_MATRICULADO,
        ]);

        $avaliacao = Avaliacao::query()->create([
            'turma_id' => $turma->id,
            'disciplina_id' => $disciplina->id,
            'nome' => 'Teste 1',
            'peso' => '1.00',
            'activo' => true,
        ]);
        Nota::query()->create([
            'avaliacao_id' => $avaliacao->id,
            'matricula_id' => $matricula->id,
            'valor' => $valorNota,
        ]);

        return compact('conta', 'disciplina');
    }

    private function classificacaoDoPortal(array $base): array
    {
        $resposta = $this->actingAs($base['conta'])->get(route('portal.minhas-notas'))->assertOk();

        $linha = collect($resposta->viewData('gruposNotas'))
            ->flatMap(fn (array $grupo) => $grupo['disciplinas'])
            ->firstWhere('nome', $base['disciplina']->nome);

        $this->assertNotNull($linha);

        return $linha;
    }

    public function test_media_9_e_excluida_no_portal(): void
    {
        $base = $this->criarBase('9.00');

        $linha = $this->classificacaoDoPortal($base);

        $this->assertEqualsWithDelta(9.0, $linha['media'], 0.001);
        $this->assertSame('Excluído', $linha['classificacao']);
        $this->actingAs($base['conta'])->get(route('portal.minhas-notas'))
            ->assertSee('Excluído')
            ->assertDontSee('Reprovado');
    }

    public function test_media_10_e_admitida_no_portal(): void
    {
        $base = $this->criarBase('10.00');

        $linha = $this->classificacaoDoPortal($base);

        $this->assertEqualsWithDelta(10.0, $linha['media'], 0.001);
        $this->assertSame('Admitido', $linha['classificacao']);
        $this->actingAs($base['conta'])->get(route('portal.minhas-notas'))
            ->assertSee('Admitido')
            ->assertDontSee('Aprovado');
    }
}
