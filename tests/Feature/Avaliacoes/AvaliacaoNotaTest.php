<?php

namespace Tests\Feature\Avaliacoes;

use App\Models\AnoLectivo;
use App\Models\AtribuicaoDocente;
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
use OwenIt\Auditing\Models\Audit;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AvaliacaoNotaTest extends TestCase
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
        $estudante = Estudante::query()->create([
            'numero_estudante' => '01.0001.2026',
            'nome_completo' => 'Estudante Teste',
            'curso_id' => $curso->id,
            'ano_ingresso' => 2026,
            'estado' => 'activo',
            'activo' => true,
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

        return compact('ano', 'curso', 'nivel', 'turma', 'disciplina', 'estudante', 'matricula');
    }

    public function test_secretaria_pode_criar_avaliacao(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        $resp = $this->actingAs($secretaria)->post(route('avaliacoes.store'), [
            'turma_id' => $b['turma']->id,
            'disciplina_id' => $b['disciplina']->id,
            'nome' => 'Teste 1',
            'peso' => '1.00',
            'data_avaliacao' => '2026-03-10',
            'activo' => '1',
        ]);

        $avaliacao = Avaliacao::query()->first();
        $this->assertNotNull($avaliacao);
        $resp->assertRedirect(route('avaliacoes.show', $avaliacao));
        $this->assertSame('Teste 1', $avaliacao->nome);
        $this->assertSame($b['turma']->id, $avaliacao->turma_id);
        $this->assertSame($b['disciplina']->id, $avaliacao->disciplina_id);
    }

    public function test_professor_pode_lancar_notas_0_a_20_na_sua_atribuicao(): void
    {
        $professor = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $professor->syncRoles([User::PERFIL_PROFESSOR]);
        $b = $this->base();

        AtribuicaoDocente::query()->create([
            'user_id' => $professor->id,
            'turma_id' => $b['turma']->id,
            'disciplina_id' => $b['disciplina']->id,
            'activo' => true,
        ]);

        $avaliacao = Avaliacao::query()->create([
            'turma_id' => $b['turma']->id,
            'disciplina_id' => $b['disciplina']->id,
            'nome' => 'Teste 1',
            'peso' => '1.00',
            'activo' => true,
        ]);

        $resp = $this->actingAs($professor)->post(route('avaliacoes.notas.guardar', $avaliacao), [
            'notas' => [
                ['matricula_id' => $b['matricula']->id, 'valor' => '15.50', 'observacao' => 'Bom'],
            ],
        ]);

        $resp->assertRedirect(route('avaliacoes.show', $avaliacao));
        $nota = Nota::query()->where('avaliacao_id', $avaliacao->id)->where('matricula_id', $b['matricula']->id)->first();
        $this->assertNotNull($nota);
        $this->assertSame('15.50', $nota->valor);
        $this->assertSame($professor->id, $nota->lancado_por);
    }

    public function test_nota_fora_do_intervalo_0_20_e_rejeitada(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        $avaliacao = Avaliacao::query()->create([
            'turma_id' => $b['turma']->id,
            'disciplina_id' => $b['disciplina']->id,
            'nome' => 'Teste 1',
            'peso' => '1.00',
            'activo' => true,
        ]);

        $resp = $this->actingAs($secretaria)->from(route('avaliacoes.show', $avaliacao))->post(route('avaliacoes.notas.guardar', $avaliacao), [
            'notas' => [
                ['matricula_id' => $b['matricula']->id, 'valor' => '21', 'observacao' => null],
            ],
        ]);

        $resp->assertRedirect(route('avaliacoes.show', $avaliacao));
        $resp->assertSessionHasErrors(['notas.0.valor']);
        $this->assertSame(0, Nota::query()->count());
    }

    public function test_professor_nao_pode_aceder_avaliacao_fora_da_sua_atribuicao(): void
    {
        $professor = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $professor->syncRoles([User::PERFIL_PROFESSOR]);
        $b = $this->base();

        $outraDisciplina = Disciplina::query()->create(['codigo' => 'BIO', 'nome' => 'Biologia', 'activo' => true]);
        AtribuicaoDocente::query()->create([
            'user_id' => $professor->id,
            'turma_id' => $b['turma']->id,
            'disciplina_id' => $outraDisciplina->id,
            'activo' => true,
        ]);

        $avaliacao = Avaliacao::query()->create([
            'turma_id' => $b['turma']->id,
            'disciplina_id' => $b['disciplina']->id,
            'nome' => 'Teste 1',
            'peso' => '1.00',
            'activo' => true,
        ]);

        $this->actingAs($professor)->get(route('avaliacoes.show', $avaliacao))->assertForbidden();
        $this->actingAs($professor)->post(route('avaliacoes.notas.guardar', $avaliacao), [
            'notas' => [
                ['matricula_id' => $b['matricula']->id, 'valor' => '10', 'observacao' => null],
            ],
        ])->assertForbidden();
        $this->assertSame(0, Nota::query()->count());
    }

    public function test_direcao_pode_consultar_avaliacoes_mas_nao_criar_nem_lancar_notas(): void
    {
        $direcao = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $direcao->syncRoles([User::PERFIL_DIRECAO]);
        $b = $this->base();

        $avaliacao = Avaliacao::query()->create([
            'turma_id' => $b['turma']->id,
            'disciplina_id' => $b['disciplina']->id,
            'nome' => 'Teste 1',
            'peso' => '1.00',
            'activo' => true,
        ]);

        $this->actingAs($direcao)->get(route('avaliacoes.index'))->assertOk();
        $this->actingAs($direcao)->get(route('avaliacoes.show', $avaliacao))->assertOk();
        $this->actingAs($direcao)->get(route('avaliacoes.create'))->assertForbidden();
        $this->actingAs($direcao)->post(route('avaliacoes.notas.guardar', $avaliacao), [
            'notas' => [
                ['matricula_id' => $b['matricula']->id, 'valor' => '10', 'observacao' => null],
            ],
        ])->assertForbidden();
    }

    public function test_aluno_nao_pode_aceder_avaliacoes(): void
    {
        $aluno = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $aluno->syncRoles([User::PERFIL_ALUNO]);
        $b = $this->base();

        $avaliacao = Avaliacao::query()->create([
            'turma_id' => $b['turma']->id,
            'disciplina_id' => $b['disciplina']->id,
            'nome' => 'Teste 1',
            'peso' => '1.00',
            'activo' => true,
        ]);

        $this->actingAs($aluno)->get(route('avaliacoes.index'))->assertForbidden();
        $this->actingAs($aluno)->get(route('avaliacoes.show', $avaliacao))->assertForbidden();
    }

    public function test_matriz_cria_avaliacoes_e_guarda_notas_com_virgula_decimal(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        $resp = $this->actingAs($secretaria)->post(route('avaliacoes.matriz.guardar'), [
            'turma_id' => $b['turma']->id,
            'estudante_id' => $b['estudante']->id,
            'notas' => [
                $b['disciplina']->id => [
                    'teste_1' => '15,50',
                    'trabalho_1' => '12',
                ],
            ],
        ]);

        $resp->assertRedirect(route('avaliacoes.index', [
            'ano_lectivo_id' => $b['ano']->id,
            'curso_id' => $b['curso']->id,
            'turma_id' => $b['turma']->id,
            'estudante_id' => $b['estudante']->id,
        ]));
        $resp->assertSessionHas('status');

        $this->assertSame(2, Avaliacao::query()->count());

        $teste = Avaliacao::query()->where('nome', 'Teste 1')->firstOrFail();
        $this->assertSame($b['disciplina']->id, $teste->disciplina_id);

        $nota = Nota::query()->where('avaliacao_id', $teste->id)->where('matricula_id', $b['matricula']->id)->firstOrFail();
        $this->assertSame('15.50', $nota->valor);
        $this->assertSame($secretaria->id, $nota->lancado_por);
    }

    public function test_matriz_e_idempotente_ao_regravar_a_mesma_nota(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        $payload = [
            'turma_id' => $b['turma']->id,
            'estudante_id' => $b['estudante']->id,
            'notas' => [
                $b['disciplina']->id => ['teste_1' => '10'],
            ],
        ];

        $this->actingAs($secretaria)->post(route('avaliacoes.matriz.guardar'), $payload);
        $this->actingAs($secretaria)->post(route('avaliacoes.matriz.guardar'), array_merge($payload, [
            'notas' => [$b['disciplina']->id => ['teste_1' => '17']],
        ]));

        $this->assertSame(1, Avaliacao::query()->count());
        $this->assertSame(1, Nota::query()->count());
        $this->assertSame('17.00', Nota::query()->firstOrFail()->valor);
    }

    public function test_matriz_rejeita_nota_fora_do_intervalo(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        $resp = $this->actingAs($secretaria)
            ->from(route('avaliacoes.index'))
            ->post(route('avaliacoes.matriz.guardar'), [
                'turma_id' => $b['turma']->id,
                'estudante_id' => $b['estudante']->id,
                'notas' => [
                    $b['disciplina']->id => ['teste_1' => '21'],
                ],
            ]);

        $resp->assertRedirect(route('avaliacoes.index'));
        $resp->assertSessionHasErrors(['notas.'.$b['disciplina']->id.'.teste_1']);
        $this->assertSame(0, Avaliacao::query()->count());
        $this->assertSame(0, Nota::query()->count());
    }

    public function test_matriz_celula_vazia_remove_a_nota_existente(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        $avaliacao = Avaliacao::query()->create([
            'turma_id' => $b['turma']->id,
            'disciplina_id' => $b['disciplina']->id,
            'nome' => 'Teste 1',
            'peso' => '1.00',
            'activo' => true,
        ]);
        Nota::query()->create([
            'avaliacao_id' => $avaliacao->id,
            'matricula_id' => $b['matricula']->id,
            'valor' => '14.00',
        ]);

        $this->actingAs($secretaria)->post(route('avaliacoes.matriz.guardar'), [
            'turma_id' => $b['turma']->id,
            'estudante_id' => $b['estudante']->id,
            'notas' => [
                $b['disciplina']->id => ['teste_1' => ''],
            ],
        ]);

        $this->assertSame(0, Nota::query()->count());
    }

    public function test_professor_nao_pode_gravar_matriz_em_turma_nao_atribuida(): void
    {
        $professor = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $professor->syncRoles([User::PERFIL_PROFESSOR]);
        $b = $this->base();

        $this->actingAs($professor)->post(route('avaliacoes.matriz.guardar'), [
            'turma_id' => $b['turma']->id,
            'estudante_id' => $b['estudante']->id,
            'notas' => [
                $b['disciplina']->id => ['teste_1' => '10'],
            ],
        ])->assertForbidden();

        $this->assertSame(0, Nota::query()->count());
    }

    public function test_matriz_apresenta_medias_classificacao_e_estado(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        foreach ([['Teste 1', '12.00'], ['Teste 2', '16.00'], ['Trabalho 1', '8.00']] as [$nome, $valor]) {
            $avaliacao = Avaliacao::query()->create([
                'turma_id' => $b['turma']->id,
                'disciplina_id' => $b['disciplina']->id,
                'nome' => $nome,
                'peso' => '1.00',
                'activo' => true,
            ]);
            Nota::query()->create([
                'avaliacao_id' => $avaliacao->id,
                'matricula_id' => $b['matricula']->id,
                'valor' => $valor,
            ]);
        }

        $resp = $this->actingAs($secretaria)->get(route('avaliacoes.index', [
            'ano_lectivo_id' => $b['ano']->id,
            'curso_id' => $b['curso']->id,
            'turma_id' => $b['turma']->id,
            'estudante_id' => $b['estudante']->id,
        ]));

        $resp->assertOk();

        $linha = collect($resp->viewData('matriz'))
            ->firstWhere(fn (array $item) => $item['disciplina']->id === $b['disciplina']->id);

        $this->assertNotNull($linha);
        $this->assertEqualsWithDelta(14.0, $linha['media_testes'], 0.001);
        $this->assertEqualsWithDelta(8.0, $linha['media_trabalhos'], 0.001);
        $this->assertEqualsWithDelta(11.0, $linha['classificacao'], 0.001);
        $this->assertSame('admitido', $linha['estado']);
    }

    public function test_matriz_classifica_media_9_como_excluida(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        $avaliacao = Avaliacao::query()->create([
            'turma_id' => $b['turma']->id,
            'disciplina_id' => $b['disciplina']->id,
            'nome' => 'Teste 1',
            'peso' => '1.00',
            'activo' => true,
        ]);
        Nota::query()->create([
            'avaliacao_id' => $avaliacao->id,
            'matricula_id' => $b['matricula']->id,
            'valor' => '9.00',
        ]);

        $resp = $this->actingAs($secretaria)->get(route('avaliacoes.index', [
            'ano_lectivo_id' => $b['ano']->id,
            'curso_id' => $b['curso']->id,
            'turma_id' => $b['turma']->id,
            'estudante_id' => $b['estudante']->id,
        ]));
        $resp->assertOk()
            ->assertSee('Excluído')
            ->assertDontSee('Reprovado');

        $linha = collect($resp->viewData('matriz'))
            ->firstWhere(fn (array $item) => $item['disciplina']->id === $b['disciplina']->id);
        $this->assertNotNull($linha);
        $this->assertSame('excluido', $linha['estado']);
    }

    public function test_matriz_classifica_media_10_como_admitida(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        $avaliacao = Avaliacao::query()->create([
            'turma_id' => $b['turma']->id,
            'disciplina_id' => $b['disciplina']->id,
            'nome' => 'Teste 1',
            'peso' => '1.00',
            'activo' => true,
        ]);
        Nota::query()->create([
            'avaliacao_id' => $avaliacao->id,
            'matricula_id' => $b['matricula']->id,
            'valor' => '10.00',
        ]);

        $resp = $this->actingAs($secretaria)->get(route('avaliacoes.index', [
            'ano_lectivo_id' => $b['ano']->id,
            'curso_id' => $b['curso']->id,
            'turma_id' => $b['turma']->id,
            'estudante_id' => $b['estudante']->id,
        ]));
        $resp->assertOk()
            ->assertSee('Admitido')
            ->assertDontSee('Aprovado');

        $linha = collect($resp->viewData('matriz'))
            ->firstWhere(fn (array $item) => $item['disciplina']->id === $b['disciplina']->id);
        $this->assertNotNull($linha);
        $this->assertSame('admitido', $linha['estado']);
    }

    public function test_matriz_sem_notas_fica_pendente(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        $resp = $this->actingAs($secretaria)->get(route('avaliacoes.index', [
            'turma_id' => $b['turma']->id,
            'estudante_id' => $b['estudante']->id,
        ]));

        $resp->assertOk();

        $linha = collect($resp->viewData('matriz'))->first();

        $this->assertNotNull($linha);
        $this->assertNull($linha['media_testes']);
        $this->assertNull($linha['media_trabalhos']);
        $this->assertNull($linha['classificacao']);
        $this->assertSame('pendente', $linha['estado']);
    }

    public function test_index_filtra_turmas_por_curso(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        $outroCurso = Curso::query()->create([
            'codigo' => 'ENF',
            'nome' => 'Enfermagem',
            'prefixo_matricula' => '02',
            'activo' => true,
        ]);
        $outroNivel = NivelAcademico::query()->create([
            'curso_id' => $outroCurso->id,
            'nome' => '1º Ano',
            'ordem' => 1,
            'activo' => true,
        ]);
        $outraTurma = Turma::query()->create([
            'ano_lectivo_id' => $b['ano']->id,
            'curso_id' => $outroCurso->id,
            'nivel_academico_id' => $outroNivel->id,
            'codigo' => 'ENF-26-A',
            'nome' => 'Turma ENF A',
            'activo' => true,
        ]);

        $resp = $this->actingAs($secretaria)->get(route('avaliacoes.index', [
            'curso_id' => $outroCurso->id,
        ]));

        $resp->assertOk();
        $turmas = $resp->viewData('turmas');

        $this->assertTrue($turmas->contains('id', $outraTurma->id));
        $this->assertFalse($turmas->contains('id', $b['turma']->id));
    }

    public function test_matriz_regista_auditoria_das_notas(): void
    {
        config(['audit.console' => true]);

        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $b = $this->base();

        $payload = [
            'turma_id' => $b['turma']->id,
            'estudante_id' => $b['estudante']->id,
            'notas' => [
                $b['disciplina']->id => ['teste_1' => '14'],
            ],
        ];

        $this->actingAs($secretaria)->post(route('avaliacoes.matriz.guardar'), $payload);
        $this->assertDatabaseHas('auditorias', [
            'auditable_type' => Nota::class,
            'event' => 'created',
        ]);

        $this->actingAs($secretaria)->post(route('avaliacoes.matriz.guardar'), array_merge($payload, [
            'notas' => [$b['disciplina']->id => ['teste_1' => '18']],
        ]));
        $this->assertDatabaseHas('auditorias', [
            'auditable_type' => Nota::class,
            'event' => 'updated',
        ]);
    }
}
