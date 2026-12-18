<?php

namespace Tests\Feature\Avaliacoes;

use App\Models\AnoLectivo;
use App\Models\Avaliacao;
use App\Models\Curso;
use App\Models\Disciplina;
use App\Models\Estudante;
use App\Models\Matricula;
use App\Models\NivelAcademico;
use App\Models\Nota;
use App\Models\PlanoCurricularItem;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ExameRecuperacaoTest extends TestCase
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
        $turma = Turma::query()->create([
            'ano_lectivo_id' => $ano->id,
            'curso_id' => $curso->id,
            'nivel_academico_id' => $nivel->id,
            'codigo' => 'TMG-26-A',
            'nome' => 'Turma A',
            'activo' => true,
        ]);
        $disciplina = Disciplina::query()->create(['codigo' => 'ANAT', 'nome' => 'Anatomia', 'activo' => true]);
        PlanoCurricularItem::query()->create([
            'curso_id' => $curso->id,
            'nivel_academico_id' => $nivel->id,
            'disciplina_id' => $disciplina->id,
            'ordem' => 1,
            'activo' => true,
        ]);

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

        return compact('ano', 'curso', 'turma', 'disciplina', 'conta', 'estudante', 'matricula');
    }

    private function secretaria(): User
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);

        return $secretaria;
    }

    private function lancarNota(array $base, string $nome, string $valor): void
    {
        $avaliacao = Avaliacao::query()->firstOrCreate(
            [
                'turma_id' => $base['turma']->id,
                'disciplina_id' => $base['disciplina']->id,
                'nome' => $nome,
            ],
            ['peso' => '1.00', 'activo' => true]
        );

        Nota::query()->create([
            'avaliacao_id' => $avaliacao->id,
            'matricula_id' => $base['matricula']->id,
            'valor' => $valor,
        ]);
    }

    private function linhaMatriz(array $base): array
    {
        $resposta = $this->actingAs($this->secretaria())->get(route('avaliacoes.index', [
            'ano_lectivo_id' => $base['ano']->id,
            'curso_id' => $base['curso']->id,
            'turma_id' => $base['turma']->id,
            'estudante_id' => $base['estudante']->id,
        ]))->assertOk();

        $linha = collect($resposta->viewData('matriz'))
            ->firstWhere(fn (array $item) => $item['disciplina']->id === $base['disciplina']->id);

        $this->assertNotNull($linha);

        return $linha;
    }

    private function linhaPortal(array $base): array
    {
        $resposta = $this->actingAs($base['conta'])->get(route('portal.minhas-notas'))->assertOk();

        $linha = collect($resposta->viewData('gruposNotas'))
            ->flatMap(fn (array $grupo) => $grupo['disciplinas'])
            ->firstWhere('nome', $base['disciplina']->nome);

        $this->assertNotNull($linha);

        return $linha;
    }

    public function test_matriz_apresenta_apenas_uma_coluna_de_media(): void
    {
        $base = $this->base();
        $this->lancarNota($base, 'Teste 1', '9.00');

        $resposta = $this->actingAs($this->secretaria())->get(route('avaliacoes.index', [
            'ano_lectivo_id' => $base['ano']->id,
            'curso_id' => $base['curso']->id,
            'turma_id' => $base['turma']->id,
            'estudante_id' => $base['estudante']->id,
        ]));

        $resposta->assertOk()
            ->assertSee('>Média</th>', false)
            ->assertDontSee('Média Testes')
            ->assertDontSee('Média Trabalhos')
            ->assertDontSee('matriz-grupos')
            ->assertDontSee('col-grupo');
    }

    public function test_exame_12_recupera_media_9_na_matriz(): void
    {
        $base = $this->base();
        $this->lancarNota($base, 'Teste 1', '9.00');
        $this->lancarNota($base, Avaliacao::EXAME, '12.00');

        $linha = $this->linhaMatriz($base);

        $this->assertEqualsWithDelta(9.0, $linha['classificacao'], 0.001);
        $this->assertSame('12.00', $linha['exame']);
        $this->assertSame('admitido', $linha['estado']);
    }

    public function test_exame_8_mantem_excluido_na_matriz(): void
    {
        $base = $this->base();
        $this->lancarNota($base, 'Teste 1', '9.00');
        $this->lancarNota($base, Avaliacao::EXAME, '8.00');

        $linha = $this->linhaMatriz($base);

        $this->assertSame('8.00', $linha['exame']);
        $this->assertSame('excluido', $linha['estado']);
    }

    public function test_matriz_guarda_exame_com_virgula_decimal(): void
    {
        $base = $this->base();

        $resposta = $this->actingAs($this->secretaria())->post(route('avaliacoes.matriz.guardar'), [
            'turma_id' => $base['turma']->id,
            'estudante_id' => $base['estudante']->id,
            'notas' => [
                $base['disciplina']->id => ['teste_1' => '9'],
            ],
            'exames' => [
                $base['disciplina']->id => '12,5',
            ],
        ]);

        $resposta->assertSessionHas('status');

        $avaliacao = Avaliacao::query()->where('nome', Avaliacao::EXAME)->firstOrFail();
        $nota = Nota::query()->where('avaliacao_id', $avaliacao->id)->where('matricula_id', $base['matricula']->id)->firstOrFail();
        $this->assertSame('12.50', $nota->valor);
    }

    public function test_exame_nao_e_guardado_quando_a_media_ja_e_10(): void
    {
        $base = $this->base();

        $this->actingAs($this->secretaria())->post(route('avaliacoes.matriz.guardar'), [
            'turma_id' => $base['turma']->id,
            'estudante_id' => $base['estudante']->id,
            'notas' => [
                $base['disciplina']->id => ['teste_1' => '10'],
            ],
            'exames' => [
                $base['disciplina']->id => '15',
            ],
        ])->assertSessionHas('status');

        $this->assertSame(0, Avaliacao::query()->where('nome', Avaliacao::EXAME)->count());
        $this->assertSame(1, Nota::query()->count());
    }

    public function test_exame_fora_do_intervalo_e_rejeitado(): void
    {
        $base = $this->base();

        $resposta = $this->actingAs($this->secretaria())
            ->from(route('avaliacoes.index'))
            ->post(route('avaliacoes.matriz.guardar'), [
                'turma_id' => $base['turma']->id,
                'estudante_id' => $base['estudante']->id,
                'exames' => [
                    $base['disciplina']->id => '21',
                ],
            ]);

        $resposta->assertRedirect(route('avaliacoes.index'));
        $resposta->assertSessionHasErrors(['exames.'.$base['disciplina']->id]);
        $this->assertSame(0, Nota::query()->count());
    }

    public function test_celula_de_exame_vazia_remove_a_nota_existente(): void
    {
        $base = $this->base();
        $this->lancarNota($base, 'Teste 1', '9.00');
        $this->lancarNota($base, Avaliacao::EXAME, '12.00');

        $this->actingAs($this->secretaria())->post(route('avaliacoes.matriz.guardar'), [
            'turma_id' => $base['turma']->id,
            'estudante_id' => $base['estudante']->id,
            'exames' => [
                $base['disciplina']->id => '',
            ],
        ])->assertSessionHas('status');

        $this->assertSame(0, Avaliacao::query()->where('nome', Avaliacao::EXAME)->whereHas('notas')->count());
    }

    public function test_portal_mostra_exame_e_classificacao_de_recuperacao(): void
    {
        $base = $this->base();
        $this->lancarNota($base, 'Teste 1', '9.00');
        $this->lancarNota($base, Avaliacao::EXAME, '12.00');

        $linha = $this->linhaPortal($base);

        $this->assertEqualsWithDelta(9.0, $linha['media'], 0.001);
        $this->assertSame('12.00', $linha['exame']);
        $this->assertSame('Admitido', $linha['classificacao']);
        $this->actingAs($base['conta'])->get(route('portal.minhas-notas'))
            ->assertSee('Admitido')
            ->assertSee('Exame');
    }

    public function test_portal_mantem_excluido_quando_exame_e_inferior_a_10(): void
    {
        $base = $this->base();
        $this->lancarNota($base, 'Teste 1', '9.00');
        $this->lancarNota($base, Avaliacao::EXAME, '7.00');

        $linha = $this->linhaPortal($base);

        $this->assertSame('7.00', $linha['exame']);
        $this->assertSame('Excluído', $linha['classificacao']);
    }
}
