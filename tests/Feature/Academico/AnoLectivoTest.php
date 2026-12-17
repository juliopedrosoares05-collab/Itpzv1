<?php

namespace Tests\Feature\Academico;

use App\Models\AnoLectivo;
use App\Models\PeriodoAcademico;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AnoLectivoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA, User::PERFIL_TESOURARIA, User::PERFIL_PROFESSOR, User::PERFIL_ALUNO] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }
    }

    public function test_secretaria_pode_criar_ano_lectivo_e_periodo(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);

        $this->actingAs($secretaria)->post(route('anos-lectivos.store'), [
            'nome' => '2026',
            'data_inicio' => '2026-01-15',
            'data_fim' => '2026-12-15',
            'actual' => '1',
            'activo' => '1',
        ])->assertRedirect(route('anos-lectivos.index'));

        $ano = AnoLectivo::query()->first();
        $this->assertNotNull($ano);
        $this->assertSame('2026', $ano->nome);
        $this->assertTrue($ano->actual);
        $this->assertTrue($ano->activo);

        $this->actingAs($secretaria)->post(route('anos-lectivos.periodos.store', $ano), [
            'nome' => '1º Semestre',
            'ordem' => 1,
            'data_inicio' => '2026-01-15',
            'data_fim' => '2026-06-30',
        ])->assertRedirect(route('anos-lectivos.show', $ano));

        $this->assertDatabaseHas('periodos_academicos', [
            'ano_lectivo_id' => $ano->id,
            'nome' => '1º Semestre',
            'ordem' => 1,
        ]);
    }

    public function test_apenas_um_ano_lectivo_fica_actual(): void
    {
        $admin = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $admin->syncRoles([User::PERFIL_ADMINISTRADOR]);

        AnoLectivo::query()->create(['nome' => '2025', 'actual' => true, 'activo' => true]);
        $ano2026 = AnoLectivo::query()->create(['nome' => '2026', 'actual' => false, 'activo' => true]);

        $this->actingAs($admin)->patch(route('anos-lectivos.actual', $ano2026))->assertRedirect();

        $this->assertFalse(AnoLectivo::query()->where('nome', '2025')->first()->actual);
        $this->assertTrue($ano2026->fresh()->actual);
    }

    public function test_direcao_pode_ver_mas_nao_criar_ano_lectivo(): void
    {
        $direcao = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $direcao->syncRoles([User::PERFIL_DIRECAO]);

        $ano = AnoLectivo::query()->create(['nome' => '2026', 'actual' => false, 'activo' => true]);

        $this->actingAs($direcao)->get(route('anos-lectivos.index'))->assertOk();
        $this->actingAs($direcao)->get(route('anos-lectivos.show', $ano))->assertOk();
        $this->actingAs($direcao)->get(route('anos-lectivos.create'))->assertForbidden();
        $this->actingAs($direcao)->post(route('anos-lectivos.store'), ['nome' => '2027'])->assertForbidden();
    }

    public function test_aluno_nao_pode_aceder_anos_lectivos(): void
    {
        $aluno = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $aluno->syncRoles([User::PERFIL_ALUNO]);

        $this->actingAs($aluno)->get(route('anos-lectivos.index'))->assertForbidden();
    }
}
