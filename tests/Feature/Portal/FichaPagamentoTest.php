<?php

namespace Tests\Feature\Portal;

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

class FichaPagamentoTest extends TestCase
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
        $curso = Curso::query()->create(['codigo' => 'TMG', 'nome' => 'Técnico de Medicina Geral', 'prefixo_matricula' => '01', 'activo' => true]);
        $nivel = NivelAcademico::query()->create(['curso_id' => $curso->id, 'nome' => '1º Ano', 'ordem' => 1, 'activo' => true]);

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
            'numero_matricula' => 'MAT-2026-000001',
            'data_matricula' => '2026-02-01',
            'estado' => Matricula::ESTADO_MATRICULADO,
        ]);

        return compact('ano', 'curso', 'conta', 'estudante', 'matricula');
    }

    private function criarMensalidade(array $base, string $periodo = '2026-03'): Cobranca
    {
        $tipo = TipoEmolumento::query()->create([
            'codigo' => 'MENSALIDADE',
            'nome' => 'Mensalidade',
            'permite_auto_servico_aluno' => true,
            'activo' => true,
        ]);
        TabelaPreco::query()->create([
            'tipo_emolumento_id' => $tipo->id,
            'curso_id' => $base['curso']->id,
            'ano_lectivo_id' => $base['ano']->id,
            'valor_centavos' => 250000,
            'activo' => true,
        ]);

        return Cobranca::query()->create([
            'estudante_id' => $base['estudante']->id,
            'matricula_id' => $base['matricula']->id,
            'tipo_emolumento_id' => $tipo->id,
            'ano_lectivo_id' => $base['ano']->id,
            'periodo_referencia' => $periodo,
            'referencia' => 'REF-2026-000001',
            'descricao' => $tipo->nome,
            'valor_centavos' => 250000,
            'estado' => Cobranca::ESTADO_PENDENTE,
        ]);
    }

    public function test_ficha_de_mensalidade_usa_os_dados_de_pagamento_do_pre_registo_e_muda_o_referente_a(): void
    {
        $base = $this->criarBase();
        $cobranca = $this->criarMensalidade($base);

        $this->actingAs($base['conta'])->get(route('portal.cobrancas.ficha', $cobranca))
            ->assertOk()
            ->assertSee('Guia de Pagamento')
            ->assertSee(config('instituto.pre_inscricao_pagamento.entidade'))
            ->assertSee('REF-2026-000001')
            ->assertSee('2.500,00 MZN')
            ->assertSee('Mensalidade de Março de 2026')
            ->assertDontSee('Taxa de pré-inscrição');
    }

    public function test_ao_gerar_mensalidade_o_aluno_e_encaminhado_para_a_ficha(): void
    {
        $base = $this->criarBase();
        $tipo = TipoEmolumento::query()->create([
            'codigo' => 'MENSALIDADE',
            'nome' => 'Mensalidade',
            'permite_auto_servico_aluno' => true,
            'activo' => true,
        ]);
        TabelaPreco::query()->create([
            'tipo_emolumento_id' => $tipo->id,
            'curso_id' => $base['curso']->id,
            'ano_lectivo_id' => $base['ano']->id,
            'valor_centavos' => 250000,
            'activo' => true,
        ]);

        $resposta = $this->actingAs($base['conta'])->post(route('portal.mensalidades.gerar'), [
            'tipo_emolumento_id' => $tipo->id,
            'matricula_id' => $base['matricula']->id,
            'periodo_referencia' => '2026-04',
        ]);

        $cobranca = Cobranca::query()->firstOrFail();
        $resposta->assertRedirect(route('portal.cobrancas.ficha', $cobranca));

        $this->actingAs($base['conta'])->get(route('portal.cobrancas.ficha', $cobranca))
            ->assertOk()
            ->assertSee('Mensalidade de Abril de 2026')
            ->assertSee($cobranca->referencia);
    }

    public function test_aluno_nao_pode_ver_ficha_de_outro_estudante(): void
    {
        $base = $this->criarBase();
        $cobranca = $this->criarMensalidade($base);

        $outraConta = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $outraConta->syncRoles([User::PERFIL_ALUNO]);
        Estudante::query()->create([
            'numero_estudante' => '02.0002.2026',
            'nome_completo' => 'Outro Estudante',
            'curso_id' => $base['curso']->id,
            'ano_ingresso' => 2026,
            'estado' => 'activo',
            'activo' => true,
            'utilizador_id' => $outraConta->id,
        ]);

        $this->actingAs($outraConta)->get(route('portal.cobrancas.ficha', $cobranca))->assertNotFound();
        $this->actingAs($outraConta)->get(route('portal.cobrancas.ficha.pdf', $cobranca))->assertNotFound();
    }

    public function test_ficha_pode_ser_descarregada_em_pdf(): void
    {
        $base = $this->criarBase();
        $cobranca = $this->criarMensalidade($base);

        $resposta = $this->actingAs($base['conta'])->get(route('portal.cobrancas.ficha.pdf', $cobranca));

        $resposta->assertOk();
        $this->assertStringContainsString('application/pdf', $resposta->headers->get('Content-Type'));
    }
}
