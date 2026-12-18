<?php

namespace Tests\Feature\Financeiro;

use App\Models\AnoLectivo;
use App\Models\Cobranca;
use App\Models\Curso;
use App\Models\Estudante;
use App\Models\Matricula;
use App\Models\NivelAcademico;
use App\Models\TabelaPreco;
use App\Models\TipoEmolumento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CobrancaPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA, User::PERFIL_TESOURARIA, User::PERFIL_PROFESSOR, User::PERFIL_ALUNO] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }
    }

    private function criarEstudanteComConta(): array
    {
        $ano = AnoLectivo::query()->create(['nome' => '2026', 'actual' => true, 'activo' => true]);
        $curso = Curso::query()->create(['codigo' => 'TMG', 'nome' => 'Técnico de Medicina Geral', 'prefixo_matricula' => '01', 'activo' => true]);
        $nivel = NivelAcademico::query()->create(['curso_id' => $curso->id, 'nome' => '1º Ano', 'ordem' => 1, 'activo' => true]);

        $user = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $user->syncRoles([User::PERFIL_ALUNO]);

        $estudante = Estudante::query()->create([
            'numero_estudante' => '01.0001.2026',
            'nome_completo' => 'Estudante Teste',
            'curso_id' => $curso->id,
            'ano_ingresso' => 2026,
            'estado' => 'activo',
            'activo' => true,
            'utilizador_id' => $user->id,
        ]);

        $matricula = Matricula::query()->create([
            'estudante_id' => $estudante->id,
            'ano_lectivo_id' => $ano->id,
            'curso_id' => $curso->id,
            'nivel_academico_id' => $nivel->id,
            'numero_matricula' => 'MAT-2026-000001',
            'data_matricula' => '2026-02-01',
            'estado' => Matricula::ESTADO_MATRICULADO,
        ]);

        return compact('ano', 'curso', 'nivel', 'user', 'estudante', 'matricula');
    }

    public function test_aluno_pode_ver_as_suas_notas_e_cobrancas(): void
    {
        $b = $this->criarEstudanteComConta();

        $this->actingAs($b['user'])->get(route('portal.minhas-notas'))->assertOk();
        $this->actingAs($b['user'])->get(route('portal.minhas-cobrancas'))->assertOk();
    }

    public function test_pagina_mensalidades_mostra_botao_de_gerar_todos_os_meses_mesmo_sem_tipos(): void
    {
        $b = $this->criarEstudanteComConta();

        $this->actingAs($b['user'])->get(route('portal.mensalidades'))
            ->assertOk()
            ->assertSee('Gerar mensalidades do ano')
            ->assertSee('Não existe um tipo de mensalidade configurado');
    }

    public function test_pagina_mensalidades_mostra_formulario_de_gerar_todos_os_meses_com_tipo_configurado(): void
    {
        $b = $this->criarEstudanteComConta();

        $tipo = TipoEmolumento::query()->create([
            'codigo' => 'MENSALIDADE',
            'nome' => 'Mensalidade',
            'permite_auto_servico_aluno' => true,
            'activo' => true,
        ]);

        $resposta = $this->actingAs($b['user'])->get(route('portal.mensalidades'))
            ->assertOk()
            ->assertSee('Gerar mensalidades do ano')
            ->assertSee(route('portal.mensalidades.gerar-ano'))
            ->assertSee($tipo->nome);

        $this->assertStringNotContainsString('Não existe um tipo de mensalidade configurado', $resposta->getContent());
    }

    public function test_aluno_pode_gerar_referencia_para_emolumento_de_auto_servico(): void
    {
        $b = $this->criarEstudanteComConta();

        $tipo = TipoEmolumento::query()->create([
            'codigo' => 'MENSALIDADE',
            'nome' => 'Mensalidade',
            'permite_auto_servico_aluno' => true,
            'activo' => true,
        ]);
        TabelaPreco::query()->create([
            'tipo_emolumento_id' => $tipo->id,
            'curso_id' => $b['curso']->id,
            'ano_lectivo_id' => $b['ano']->id,
            'valor_centavos' => 250000,
            'activo' => true,
        ]);

        $resp = $this->actingAs($b['user'])->post(route('portal.minhas-cobrancas.gerar'), [
            'tipo_emolumento_id' => $tipo->id,
            'matricula_id' => $b['matricula']->id,
            'periodo_referencia' => '2026-03',
        ]);

        $cobranca = Cobranca::query()->first();
        $resp->assertRedirect(route('portal.cobrancas.ficha', $cobranca));
        $this->assertNotNull($cobranca);
        $this->assertSame($b['estudante']->id, $cobranca->estudante_id);
        $this->assertSame(250000, $cobranca->valor_centavos);
        $this->assertSame(Cobranca::ESTADO_PENDENTE, $cobranca->estado);
        $this->assertStringStartsWith('REF-', $cobranca->referencia);
    }

    public function test_aluno_nao_gera_referencia_para_tipo_sem_auto_servico(): void
    {
        $b = $this->criarEstudanteComConta();

        $tipo = TipoEmolumento::query()->create([
            'codigo' => 'INTERNO',
            'nome' => 'Taxa interna',
            'permite_auto_servico_aluno' => false,
            'activo' => true,
        ]);
        TabelaPreco::query()->create([
            'tipo_emolumento_id' => $tipo->id,
            'valor_centavos' => 10000,
            'activo' => true,
        ]);

        $this->actingAs($b['user'])->post(route('portal.minhas-cobrancas.gerar'), [
            'tipo_emolumento_id' => $tipo->id,
            'periodo_referencia' => '2026-03',
        ])->assertNotFound();

        $this->assertSame(0, Cobranca::query()->count());
    }

    public function test_tesouraria_pode_confirmar_pagamento_de_forma_idempotente(): void
    {
        $b = $this->criarEstudanteComConta();
        $tesouraria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $tesouraria->syncRoles([User::PERFIL_TESOURARIA]);

        $tipo = TipoEmolumento::query()->create(['codigo' => 'CERT', 'nome' => 'Certificado', 'permite_auto_servico_aluno' => true, 'activo' => true]);
        $cobranca = Cobranca::query()->create([
            'estudante_id' => $b['estudante']->id,
            'tipo_emolumento_id' => $tipo->id,
            'referencia' => 'REF-2026-000001',
            'descricao' => 'Certificado',
            'valor_centavos' => 50000,
            'estado' => Cobranca::ESTADO_PENDENTE,
        ]);

        $this->actingAs($tesouraria)->patch(route('financeiro.cobrancas.confirmar', $cobranca), [
            'metodo_pagamento' => 'numerario',
        ])->assertRedirect();

        $cobranca->refresh();
        $this->assertSame(Cobranca::ESTADO_PAGA, $cobranca->estado);
        $this->assertSame($tesouraria->id, $cobranca->confirmado_por);
        $this->assertNotNull($cobranca->pago_em);

        // idempotente
        $this->actingAs($tesouraria)->patch(route('financeiro.cobrancas.confirmar', $cobranca), [
            'metodo_pagamento' => 'transferencia',
        ])->assertRedirect();
        $cobranca->refresh();
        $this->assertSame('numerario', $cobranca->metodo_pagamento);
    }

    public function test_utilizador_sem_perfil_aluno_nao_acede_portal(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);

        $this->actingAs($secretaria)->get(route('portal.minhas-cobrancas'))->assertForbidden();
    }
}
