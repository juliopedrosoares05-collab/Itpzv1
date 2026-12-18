<?php

namespace Tests\Feature;

use App\Models\AnoLectivo;
use App\Models\AtribuicaoDocente;
use App\Models\Avaliacao;
use App\Models\Cobranca;
use App\Models\Curso;
use App\Models\Disciplina;
use App\Models\Estudante;
use App\Models\Matricula;
use App\Models\NivelAcademico;
use App\Models\PreRegistoEstudante;
use App\Models\TipoEmolumento;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PainelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA, User::PERFIL_TESOURARIA, User::PERFIL_PROFESSOR, User::PERFIL_ALUNO] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }
    }

    private function utilizador(string $perfil): User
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
        $tipo = TipoEmolumento::query()->create(['codigo' => 'MENSALIDADE', 'nome' => 'Mensalidade', 'activo' => true]);

        return compact('ano', 'curso', 'nivel', 'tipo');
    }

    private function criarEstudante(array $base, string $numero, string $nome, ?User $conta = null): Estudante
    {
        return Estudante::query()->create([
            'numero_estudante' => $numero,
            'nome_completo' => $nome,
            'curso_id' => $base['curso']->id,
            'ano_ingresso' => 2026,
            'estado' => 'activo',
            'activo' => true,
            'utilizador_id' => $conta?->id,
        ]);
    }

    public function test_perfis_de_gestao_veem_indicadores_reais_e_atalhos(): void
    {
        $base = $this->criarBase();
        $this->criarEstudante($base, '01.0001.2026', 'Estudante Um');
        $this->criarEstudante($base, '01.0002.2026', 'Estudante Dois');
        PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-000001',
            'utilizador_consulta' => 'candidato',
            'nome_completo' => 'Candidato Teste',
            'data_nascimento' => '2000-01-01',
            'sexo' => 'M',
            'tipo_documento' => 'BI',
            'numero_documento' => '123456',
            'telefone' => '+258123456789',
            'curso_id' => $base['curso']->id,
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA] as $perfil) {
            $this->actingAs($this->utilizador($perfil))->get(route('painel'))
                ->assertOk()
                ->assertSee('Pré-registos pendentes')
                ->assertSee('Estudantes activos')
                ->assertSee('Recibos emitidos')
                ->assertSee('Pré-registos', false)
                ->assertSee('Relatórios financeiros');
        }
    }

    public function test_tesouraria_ve_totais_monetarios_e_nao_ve_dados_de_gestao(): void
    {
        $base = $this->criarBase();
        $estudante = $this->criarEstudante($base, '01.0001.2026', 'Estudante Um');

        Cobranca::query()->create([
            'estudante_id' => $estudante->id,
            'tipo_emolumento_id' => $base['tipo']->id,
            'referencia' => 'REF-2026-000001',
            'descricao' => 'Mensalidade',
            'valor_centavos' => 250000,
            'estado' => Cobranca::ESTADO_PENDENTE,
        ]);
        Cobranca::query()->create([
            'estudante_id' => $estudante->id,
            'tipo_emolumento_id' => $base['tipo']->id,
            'referencia' => 'REF-2026-000002',
            'descricao' => 'Mensalidade',
            'valor_centavos' => 100000,
            'estado' => Cobranca::ESTADO_PAGA,
        ]);

        $this->actingAs($this->utilizador(User::PERFIL_TESOURARIA))->get(route('painel'))
            ->assertOk()
            ->assertSee('Valor pendente')
            ->assertSee('2.500,00 MZN')
            ->assertSee('1.000,00 MZN')
            ->assertSee('Recibos', false)
            ->assertDontSee('Pré-registos pendentes');
    }

    public function test_professor_ve_apenas_avaliacoes_das_suas_atribuicoes(): void
    {
        $base = $this->criarBase();
        $professor = $this->utilizador(User::PERFIL_PROFESSOR);

        $turmaPropria = Turma::query()->create([
            'ano_lectivo_id' => $base['ano']->id,
            'curso_id' => $base['curso']->id,
            'nivel_academico_id' => $base['nivel']->id,
            'codigo' => 'A',
            'nome' => 'Turma A',
            'activo' => true,
        ]);
        $turmaAlheia = Turma::query()->create([
            'ano_lectivo_id' => $base['ano']->id,
            'curso_id' => $base['curso']->id,
            'nivel_academico_id' => $base['nivel']->id,
            'codigo' => 'B',
            'nome' => 'Turma B',
            'activo' => true,
        ]);
        $disciplina = Disciplina::query()->create(['codigo' => 'BIO', 'nome' => 'Biologia', 'activo' => true]);

        AtribuicaoDocente::query()->create([
            'turma_id' => $turmaPropria->id,
            'disciplina_id' => $disciplina->id,
            'user_id' => $professor->id,
            'activo' => true,
        ]);

        foreach ([$turmaPropria, $turmaAlheia] as $turma) {
            Avaliacao::query()->create([
                'turma_id' => $turma->id,
                'disciplina_id' => $disciplina->id,
                'nome' => 'Teste 1',
                'peso' => 20,
                'data_avaliacao' => '2026-03-10',
                'activo' => true,
            ]);
        }

        $conteudo = $this->actingAs($professor)->get(route('painel'))->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/Avaliações nas minhas turmas<\/p>\s*<p[^>]*>1</s', $conteudo);
        $this->assertStringNotContainsString('Pré-registos pendentes', $conteudo);
    }

    public function test_aluno_ve_apenas_os_seus_dados(): void
    {
        $base = $this->criarBase();
        $conta = $this->utilizador(User::PERFIL_ALUNO);
        $estudante = $this->criarEstudante($base, '01.0001.2026', 'Estudante Um', $conta);
        $this->criarEstudante($base, '02.0001.2026', 'Estudante Dois');

        Matricula::query()->create([
            'estudante_id' => $estudante->id,
            'ano_lectivo_id' => $base['ano']->id,
            'curso_id' => $base['curso']->id,
            'nivel_academico_id' => $base['nivel']->id,
            'numero_matricula' => 'MAT-2026-000001',
            'data_matricula' => '2026-02-01',
            'estado' => Matricula::ESTADO_MATRICULADO,
        ]);

        $resposta = $this->actingAs($conta)->get(route('painel'))
            ->assertOk()
            ->assertSee('01.0001.2026')
            ->assertSee('MAT-2026-000001')
            ->assertSee('Situação Financeira')
            ->assertDontSee('02.0001.2026');

        $this->assertStringNotContainsString('Pré-registos pendentes', $resposta->getContent());
    }

    public function test_aluno_sem_estudante_associado_ve_aviso_amigavel(): void
    {
        $conta = $this->utilizador(User::PERFIL_ALUNO);

        $this->actingAs($conta)->get(route('painel'))
            ->assertOk()
            ->assertSee('A sua conta ainda não está associada a um registo de estudante.');
    }
}
