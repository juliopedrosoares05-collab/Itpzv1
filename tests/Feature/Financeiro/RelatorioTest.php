<?php

namespace Tests\Feature\Financeiro;

use App\Models\AnoLectivo;
use App\Models\Cobranca;
use App\Models\Curso;
use App\Models\Estudante;
use App\Models\NivelAcademico;
use App\Models\TipoEmolumento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RelatorioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA, User::PERFIL_TESOURARIA, User::PERFIL_PROFESSOR, User::PERFIL_ALUNO] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }
    }

    private function utilizadorComPerfil(string $perfil): User
    {
        $user = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $user->syncRoles([$perfil]);

        return $user;
    }

    private function criarBase(): array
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

        $mensalidade = TipoEmolumento::query()->create(['codigo' => 'MENSALIDADE', 'nome' => 'Mensalidade', 'activo' => true]);
        $certificado = TipoEmolumento::query()->create(['codigo' => 'CERT', 'nome' => 'Certificado', 'activo' => true]);

        $this->cobranca($estudante, $ano, $mensalidade, '2026-03', 250000, Cobranca::ESTADO_PENDENTE, 'REF-2026-000001');
        $this->cobranca($estudante, $ano, $mensalidade, '2026-02', 100000, Cobranca::ESTADO_PAGA, 'REF-2026-000002');
        $this->cobranca($estudante, $ano, $certificado, null, 50000, Cobranca::ESTADO_PAGA, 'REF-2026-000003');
        $this->cobranca($estudante, $ano, $certificado, null, 30000, Cobranca::ESTADO_CANCELADA, 'REF-2026-000004');

        return compact('ano', 'curso', 'nivel', 'estudante', 'mensalidade', 'certificado');
    }

    private function cobranca(Estudante $estudante, AnoLectivo $ano, TipoEmolumento $tipo, ?string $periodo, int $centavos, string $estado, string $referencia): Cobranca
    {
        return Cobranca::query()->create([
            'estudante_id' => $estudante->id,
            'tipo_emolumento_id' => $tipo->id,
            'ano_lectivo_id' => $ano->id,
            'periodo_referencia' => $periodo,
            'referencia' => $referencia,
            'descricao' => $tipo->nome,
            'valor_centavos' => $centavos,
            'estado' => $estado,
        ]);
    }

    public function test_tesouraria_ve_totais_por_estado(): void
    {
        $this->criarBase();
        $tesouraria = $this->utilizadorComPerfil(User::PERFIL_TESOURARIA);

        $this->actingAs($tesouraria)->get(route('financeiro.relatorios.index'))
            ->assertOk()
            ->assertSee('2.500,00 MZN')
            ->assertSee('1.500,00 MZN')
            ->assertSee('300,00 MZN')
            ->assertSee('4.300,00 MZN')
            ->assertSee('Mensalidade')
            ->assertSee('Certificado');
    }

    public function test_filtros_por_estado_e_periodo(): void
    {
        $this->criarBase();
        $tesouraria = $this->utilizadorComPerfil(User::PERFIL_TESOURARIA);

        $this->actingAs($tesouraria)->get(route('financeiro.relatorios.index', ['estado' => 'paga']))
            ->assertOk()
            ->assertSee('1.500,00 MZN')
            ->assertDontSee('2.500,00 MZN');

        $this->actingAs($tesouraria)->get(route('financeiro.relatorios.index', ['periodo_referencia' => '2026-03']))
            ->assertOk()
            ->assertSee('2.500,00 MZN');
    }

    public function test_agrupamento_por_periodo(): void
    {
        $this->criarBase();
        $tesouraria = $this->utilizadorComPerfil(User::PERFIL_TESOURARIA);

        $this->actingAs($tesouraria)->get(route('financeiro.relatorios.index', ['agrupar' => 'periodo']))
            ->assertOk()
            ->assertSee('2026-03')
            ->assertSee('2026-02')
            ->assertSee('Sem período');
    }

    public function test_exportacao_csv_respeita_filtros(): void
    {
        $this->criarBase();
        $tesouraria = $this->utilizadorComPerfil(User::PERFIL_TESOURARIA);

        $resposta = $this->actingAs($tesouraria)->get(route('financeiro.relatorios.exportar'));
        $resposta->assertOk();

        $conteudo = $resposta->streamedContent();
        $this->assertStringContainsString('Grupo;Quantidade', $conteudo);
        $this->assertStringContainsString('Mensalidade;2;2500.00;1000.00;0.00;3500.00', $conteudo);
        $this->assertStringContainsString('Certificado;2;0.00;500.00;300.00;800.00', $conteudo);
    }

    public function test_permissoes_dos_relatorios(): void
    {
        $this->criarBase();

        $this->actingAs($this->utilizadorComPerfil(User::PERFIL_ALUNO))
            ->get(route('financeiro.relatorios.index'))->assertForbidden();
        $this->actingAs($this->utilizadorComPerfil(User::PERFIL_PROFESSOR))
            ->get(route('financeiro.relatorios.index'))->assertForbidden();
        $this->actingAs($this->utilizadorComPerfil(User::PERFIL_SECRETARIA))
            ->get(route('financeiro.relatorios.index'))->assertForbidden();

        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_TESOURARIA, User::PERFIL_DIRECAO] as $perfil) {
            $this->actingAs($this->utilizadorComPerfil($perfil))
                ->get(route('financeiro.relatorios.index'))->assertOk();
        }
    }

    public function test_data_fim_sozinha_e_aceite(): void
    {
        $this->criarBase();
        $tesouraria = $this->utilizadorComPerfil(User::PERFIL_TESOURARIA);

        $this->actingAs($tesouraria)
            ->get(route('financeiro.relatorios.index', ['data_fim' => now()->format('Y-m-d')]))
            ->assertOk();
    }

    public function test_periodo_invalido_e_rejeitado(): void
    {
        $this->criarBase();
        $tesouraria = $this->utilizadorComPerfil(User::PERFIL_TESOURARIA);

        $this->actingAs($tesouraria)
            ->get(route('financeiro.relatorios.index', ['periodo_referencia' => '2026-13']))
            ->assertSessionHasErrors('periodo_referencia');
    }
}
