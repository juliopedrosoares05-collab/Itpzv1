<?php

namespace Tests\Feature\Financeiro;

use App\Models\AnoLectivo;
use App\Models\Cobranca;
use App\Models\Curso;
use App\Models\Estudante;
use App\Models\Matricula;
use App\Models\NivelAcademico;
use App\Models\Recibo;
use App\Models\TabelaPreco;
use App\Models\TipoEmolumento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ReciboTest extends TestCase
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

        $cobranca = Cobranca::query()->create([
            'estudante_id' => $estudante->id,
            'matricula_id' => $matricula->id,
            'tipo_emolumento_id' => $tipo->id,
            'ano_lectivo_id' => $ano->id,
            'periodo_referencia' => '2026-03',
            'referencia' => 'REF-2026-000001',
            'descricao' => 'Mensalidade',
            'valor_centavos' => 250000,
            'estado' => Cobranca::ESTADO_PENDENTE,
        ]);

        $tesouraria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $tesouraria->syncRoles([User::PERFIL_TESOURARIA]);

        return compact('ano', 'curso', 'nivel', 'userAluno', 'estudante', 'matricula', 'tipo', 'cobranca', 'tesouraria');
    }

    public function test_confirmacao_gera_recibo_unico_e_idempotente(): void
    {
        $b = $this->criarBase();

        $this->actingAs($b['tesouraria'])->patch(route('financeiro.cobrancas.confirmar', $b['cobranca']), [
            'metodo_pagamento' => 'numerario',
        ])->assertRedirect();

        $b['cobranca']->refresh();
        $this->assertSame(Cobranca::ESTADO_PAGA, $b['cobranca']->estado);
        $this->assertSame('2026-03', $b['cobranca']->periodo_referencia);

        $this->assertSame(1, Recibo::query()->count());
        $recibo = Recibo::query()->first();
        $this->assertSame($b['cobranca']->id, $recibo->cobranca_id);
        $this->assertSame(250000, $recibo->valor_centavos);
        $this->assertStringStartsWith('REC-2026-', $recibo->numero_recibo);
        $this->assertSame($b['tesouraria']->id, $recibo->emitido_por);

        // idempotente: confirma de novo não cria outro recibo
        $this->actingAs($b['tesouraria'])->patch(route('financeiro.cobrancas.confirmar', $b['cobranca']), [
            'metodo_pagamento' => 'transferencia',
        ])->assertRedirect();

        $this->assertSame(1, Recibo::query()->count());
        $recibo->refresh();
        $this->assertSame(250000, $recibo->valor_centavos);
    }

    public function test_cobranca_pendente_nao_tem_recibo(): void
    {
        $b = $this->criarBase();
        $this->assertSame(0, Recibo::query()->count());
        $this->assertNull($b['cobranca']->fresh()->recibo);
    }

    public function test_staff_autorizado_ve_recibo_e_aluno_nao_acede_rota_staff(): void
    {
        $b = $this->criarBase();
        $this->actingAs($b['tesouraria'])->patch(route('financeiro.cobrancas.confirmar', $b['cobranca']));
        $recibo = Recibo::query()->firstOrFail();

        $this->actingAs($b['tesouraria'])->get(route('financeiro.recibos.show', $recibo))
            ->assertOk()
            ->assertSee($recibo->numero_recibo)
            ->assertSee('Estudante Teste');

        $this->actingAs($b['tesouraria'])->get(route('financeiro.recibos.download', $recibo))
            ->assertOk()
            ->assertDownload('recibo-' . $recibo->numero_recibo . '.pdf');

        // aluno não acede a rota staff
        $this->actingAs($b['userAluno'])->get(route('financeiro.recibos.show', $recibo))->assertForbidden();
    }

    public function test_aluno_dono_pode_descarregar_o_proprio_recibo_e_outro_aluno_nao(): void
    {
        $b = $this->criarBase();
        $this->actingAs($b['tesouraria'])->patch(route('financeiro.cobrancas.confirmar', $b['cobranca']));
        $recibo = Recibo::query()->firstOrFail();

        $this->actingAs($b['userAluno'])->get(route('portal.minhas-cobrancas'))
            ->assertOk()
            ->assertSee($recibo->numero_recibo);

        $this->actingAs($b['userAluno'])->get(route('portal.minhas-cobrancas.recibo', $recibo))
            ->assertOk()
            ->assertDownload('recibo-' . $recibo->numero_recibo . '.pdf');

        $outroAluno = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $outroAluno->syncRoles([User::PERFIL_ALUNO]);
        Estudante::query()->create([
            'numero_estudante' => '01.0002.2026',
            'nome_completo' => 'Outro Aluno',
            'curso_id' => $b['curso']->id,
            'ano_ingresso' => 2026,
            'estado' => 'activo',
            'activo' => true,
            'utilizador_id' => $outroAluno->id,
        ]);

        $this->actingAs($outroAluno)->get(route('portal.minhas-cobrancas.recibo', $recibo))->assertForbidden();
    }

    public function test_cobranca_paga_mostra_recibo_na_pagina_de_detalhe(): void
    {
        $b = $this->criarBase();
        $this->actingAs($b['tesouraria'])->patch(route('financeiro.cobrancas.confirmar', $b['cobranca']));
        $recibo = Recibo::query()->firstOrFail();

        $this->actingAs($b['tesouraria'])->get(route('financeiro.cobrancas.show', $b['cobranca']))
            ->assertOk()
            ->assertSee($recibo->numero_recibo)
            ->assertSee('Recibo emitido');
    }
}
