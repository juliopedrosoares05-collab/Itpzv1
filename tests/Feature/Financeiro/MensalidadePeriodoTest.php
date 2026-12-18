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

class MensalidadePeriodoTest extends TestCase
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

        $userAluno = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $userAluno->syncRoles([User::PERFIL_ALUNO]);

        $estudante = Estudante::query()->create([
            'numero_estudante' => '01.0001.2026',
            'nome_completo' => 'Estudante Teste',
            'curso_id' => $curso->id,
            'ano_ingresso' => 2026,
            'estado' => 'activo',
            'activo' => true,
            'utilizador_id' => $userAluno->id,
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

        $tipo = TipoEmolumento::query()->create([
            'codigo' => 'MENSALIDADE',
            'nome' => 'Mensalidade',
            'permite_auto_servico_aluno' => true,
            'activo' => true,
        ]);
        TabelaPreco::query()->create([
            'tipo_emolumento_id' => $tipo->id,
            'curso_id' => $curso->id,
            'ano_lectivo_id' => $ano->id,
            'valor_centavos' => 250000,
            'activo' => true,
        ]);

        $tesouraria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $tesouraria->syncRoles([User::PERFIL_TESOURARIA]);

        return compact('ano', 'curso', 'nivel', 'userAluno', 'estudante', 'matricula', 'tipo', 'tesouraria');
    }

    public function test_aluno_gera_mensalidade_com_periodo_valido(): void
    {
        $b = $this->criarBase();

        $resposta = $this->actingAs($b['userAluno'])->post(route('portal.minhas-cobrancas.gerar'), [
            'tipo_emolumento_id' => $b['tipo']->id,
            'matricula_id' => $b['matricula']->id,
            'periodo_referencia' => '2026-03',
        ]);

        $cobranca = Cobranca::query()->firstOrFail();
        $resposta->assertRedirect(route('portal.cobrancas.ficha', $cobranca));
        $this->assertSame('2026-03', $cobranca->periodo_referencia);
        $this->assertSame(Cobranca::ESTADO_PENDENTE, $cobranca->estado);
    }

    public function test_aluno_nao_gera_duplicado_pendente_para_o_mesmo_periodo(): void
    {
        $b = $this->criarBase();

        $payload = [
            'tipo_emolumento_id' => $b['tipo']->id,
            'matricula_id' => $b['matricula']->id,
            'periodo_referencia' => '2026-03',
        ];

        $this->actingAs($b['userAluno'])->post(route('portal.minhas-cobrancas.gerar'), $payload)->assertRedirect();
        $this->assertSame(1, Cobranca::query()->count());

        $this->actingAs($b['userAluno'])->post(route('portal.minhas-cobrancas.gerar'), $payload)
            ->assertRedirect()
            ->assertSessionHasErrors('periodo_referencia');

        $this->assertSame(1, Cobranca::query()->count());
    }

    public function test_periodo_invalido_e_rejeitado(): void
    {
        $b = $this->criarBase();

        $this->actingAs($b['userAluno'])->post(route('portal.minhas-cobrancas.gerar'), [
            'tipo_emolumento_id' => $b['tipo']->id,
            'periodo_referencia' => '2026-13',
        ])->assertSessionHasErrors('periodo_referencia');

        $this->assertSame(0, Cobranca::query()->count());
    }

    public function test_staff_nao_regista_duplicado_manual_para_o_mesmo_periodo(): void
    {
        $b = $this->criarBase();

        $payload = [
            'estudante_id' => $b['estudante']->id,
            'tipo_emolumento_id' => $b['tipo']->id,
            'ano_lectivo_id' => $b['ano']->id,
            'periodo_referencia' => '2026-04',
            'descricao' => 'Mensalidade Abril',
            'valor_mzn' => '2500.00',
        ];

        $this->actingAs($b['tesouraria'])->post(route('financeiro.cobrancas.store'), $payload)->assertRedirect();
        $this->assertSame(1, Cobranca::query()->count());

        $this->actingAs($b['tesouraria'])->post(route('financeiro.cobrancas.store'), $payload)
            ->assertRedirect()
            ->assertSessionHasErrors('periodo_referencia');

        $this->assertSame(1, Cobranca::query()->count());
    }

    public function test_lista_de_cobrancas_mostra_o_periodo(): void
    {
        $b = $this->criarBase();

        Cobranca::query()->create([
            'estudante_id' => $b['estudante']->id,
            'tipo_emolumento_id' => $b['tipo']->id,
            'ano_lectivo_id' => $b['ano']->id,
            'periodo_referencia' => '2026-06',
            'referencia' => 'REF-2026-000002',
            'descricao' => 'Mensalidade Junho',
            'valor_centavos' => 250000,
            'estado' => Cobranca::ESTADO_PENDENTE,
        ]);

        $this->actingAs($b['tesouraria'])->get(route('financeiro.cobrancas.index'))
            ->assertOk()
            ->assertSee('2026-06');

        $this->actingAs($b['userAluno'])->get(route('portal.minhas-cobrancas'))
            ->assertOk()
            ->assertSee('2026-06');
    }

    public function test_cobranca_cancelada_nao_bloqueia_novo_periodo(): void
    {
        $b = $this->criarBase();

        Cobranca::query()->create([
            'estudante_id' => $b['estudante']->id,
            'tipo_emolumento_id' => $b['tipo']->id,
            'ano_lectivo_id' => $b['ano']->id,
            'periodo_referencia' => '2026-05',
            'referencia' => 'REF-2026-000001',
            'descricao' => 'Mensalidade Maio',
            'valor_centavos' => 250000,
            'estado' => Cobranca::ESTADO_CANCELADA,
        ]);

        $resposta = $this->actingAs($b['userAluno'])->post(route('portal.minhas-cobrancas.gerar'), [
            'tipo_emolumento_id' => $b['tipo']->id,
            'matricula_id' => $b['matricula']->id,
            'periodo_referencia' => '2026-05',
        ]);
        $resposta->assertRedirect(route('portal.cobrancas.ficha', Cobranca::query()->orderByDesc('id')->firstOrFail()));

        $this->assertSame(2, Cobranca::query()->count());
    }

    public function test_aluno_gera_todas_as_mensalidades_do_ano_e_nao_duplica(): void
    {
        $b = $this->criarBase();

        $payload = [
            'tipo_emolumento_id' => $b['tipo']->id,
            'ano_referencia' => 2026,
        ];

        $this->actingAs($b['userAluno'])->post(route('portal.mensalidades.gerar-ano'), $payload)
            ->assertRedirect(route('portal.mensalidades'))
            ->assertSessionHas('status');

        $this->assertSame(12, Cobranca::query()->count());
        $this->assertSame(
            ['2026-01', '2026-12'],
            [
                Cobranca::query()->orderBy('periodo_referencia')->first()->periodo_referencia,
                Cobranca::query()->orderByDesc('periodo_referencia')->first()->periodo_referencia,
            ]
        );

        $this->actingAs($b['userAluno'])->post(route('portal.mensalidades.gerar-ano'), $payload)
            ->assertRedirect(route('portal.mensalidades'));

        $this->assertSame(12, Cobranca::query()->count());
    }
}
