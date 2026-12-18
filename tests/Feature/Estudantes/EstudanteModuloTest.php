<?php

namespace Tests\Feature\Estudantes;

use App\Mail\Estudantes\ConfirmacaoPreRegistoMail;
use App\Models\Centro;
use App\Models\Curso;
use App\Models\Estudante;
use App\Models\JanelaInscricao;
use App\Models\PreRegistoEstudante;
use App\Models\Regime;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class EstudanteModuloTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA, User::PERFIL_TESOURARIA, User::PERFIL_PROFESSOR, User::PERFIL_ALUNO] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }
        Curso::query()->create(['codigo' => 'TMG', 'nome' => 'TÃ©cnico de Medicina Geral', 'prefixo_matricula' => '01', 'activo' => true]);
        Curso::query()->create(['codigo' => 'EG', 'nome' => 'Enfermagem Geral', 'prefixo_matricula' => '02', 'activo' => true]);
        Curso::query()->create(['codigo' => 'ESMI', 'nome' => 'SaÃºde Materno Infantil', 'prefixo_matricula' => '03', 'activo' => true]);
        Regime::query()->create(['nome' => 'Regular', 'activo' => true]);
        Centro::query()->create(['nome' => 'Mocuba', 'activo' => true]);
    }

    private function abrirJanelaInscricao(): JanelaInscricao
    {
        return JanelaInscricao::query()->create([
            'nome' => 'Ingresso de teste',
            'ano' => 2026,
            'semestre' => 1,
            'inicio_em' => now()->subDay(),
            'fim_em' => now()->addDays(30),
            'activo' => true,
        ]);
    }

    private function aprovarDocumentosPreRegisto(PreRegistoEstudante $preRegisto, User $validador): void
    {
        foreach (array_keys(\App\Models\DocumentoInscricao::tiposObrigatorios()) as $tipo) {
            \App\Models\DocumentoInscricao::query()->create([
                'pre_registo_estudante_id' => $preRegisto->id,
                'tipo' => $tipo,
                'nome_original' => $tipo . '.pdf',
                'caminho' => 'pre-registos/' . $preRegisto->id . '/' . $tipo . '.pdf',
                'mime_type' => 'application/pdf',
                'tamanho_bytes' => 1234,
                'estado' => \App\Models\DocumentoInscricao::ESTADO_APROVADO,
                'validado_por' => $validador->id,
                'validado_em' => now(),
            ]);
        }
    }

    public function test_registo_publico_cria_apenas_pre_registo_com_utilizador_e_protocolo_sem_conta_nem_numero(): void
    {
        $this->abrirJanelaInscricao();
        $curso = Curso::where('codigo', 'TMG')->first();

        $response = $this->post(route('novo-estudante.store'), [
            'nome_completo' => 'Ana Maria Teste',
            'data_nascimento' => '2000-05-10',
            'sexo' => 'F',
            'tipo_documento' => 'BI',
            'numero_documento' => '123456789A',
            'telefone' => '841234567',
            'email' => 'ana@example.com',
            'morada' => 'Mocuba',
            'curso_id' => $curso->id,
            'regime' => 'Regular',
            'centro' => 'Mocuba',
            'utilizador_consulta' => 'ana.maria',
            'senha' => 'SenhaTemp123',
            'senha_confirmation' => 'SenhaTemp123',
        ]);

        $response->assertRedirect(route('novo-estudante.resultado'));
        $response->assertSessionHas('pre_registo_codigo');
        $response->assertSessionHas('pre_registo_utilizador', 'ana.maria');

        $this->assertDatabaseCount('pre_registos_estudantes', 1);
        $this->assertDatabaseCount('estudantes', 0);
        $this->assertDatabaseCount('utilizadores', 0);

        $pre = PreRegistoEstudante::first();
        $this->assertSame('Ana Maria Teste', $pre->nome_completo);
        $this->assertSame($curso->id, $pre->curso_id);
        $this->assertSame('ana.maria', $pre->utilizador_consulta);
        $this->assertSame(PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR, $pre->estado);
        $this->assertNotNull($pre->codigo_protocolo);
        $this->assertStringStartsWith('PRE-' . now()->format('Y') . '-', $pre->codigo_protocolo);
        $this->assertTrue(Hash::check('SenhaTemp123', $pre->senha_consulta_hash));
    }

    public function test_registo_publico_ignora_honeypot_e_nao_grava(): void
    {
        $this->abrirJanelaInscricao();
        $curso = Curso::where('codigo', 'TMG')->first();

        $response = $this->post(route('novo-estudante.store'), [
            'nome_completo' => 'Spam Bot',
            'curso_id' => $curso->id,
            'utilizador_consulta' => 'spam',
            'senha' => 'SenhaTemp123',
            'senha_confirmation' => 'SenhaTemp123',
            'website' => 'http://spam.example',
        ]);

        $response->assertRedirect(route('novo-estudante.resultado'));
        $this->assertDatabaseCount('pre_registos_estudantes', 0);
        $this->assertDatabaseCount('estudantes', 0);
    }

    public function test_registo_publico_valida_campos_obrigatorios(): void
    {
        $this->abrirJanelaInscricao();
        $response = $this->from(route('novo-estudante'))->post(route('novo-estudante.store'), []);

        $response->assertRedirect(route('novo-estudante'));
        $response->assertSessionHasErrors(['nome_completo', 'curso_id', 'utilizador_consulta', 'senha']);
        $this->assertDatabaseCount('pre_registos_estudantes', 0);
    }

    public function test_utilizador_consulta_deve_ser_unico(): void
    {
        $this->abrirJanelaInscricao();
        $curso = Curso::where('codigo', 'TMG')->first();
        PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-000001',
            'utilizador_consulta' => 'julio',
            'nome_completo' => 'Ja Existe',
            'curso_id' => $curso->id,
            'senha_consulta_hash' => Hash::make('SenhaTemp123'),
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        $response = $this->from(route('novo-estudante'))->post(route('novo-estudante.store'), [
            'nome_completo' => 'Outro',
            'curso_id' => $curso->id,
            'utilizador_consulta' => 'julio',
            'senha' => 'SenhaTemp123',
            'senha_confirmation' => 'SenhaTemp123',
        ]);

        $response->assertRedirect(route('novo-estudante'));
        $response->assertSessionHasErrors(['utilizador_consulta']);
        $this->assertDatabaseCount('pre_registos_estudantes', 1);
    }

    public function test_candidato_pode_consultar_pre_registo_com_utilizador_e_senha(): void
    {
        $curso = Curso::where('codigo', 'EG')->first();
        PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-123456',
            'utilizador_consulta' => 'joana',
            'nome_completo' => 'Joana Consulta',
            'curso_id' => $curso->id,
            'regime' => 'Regular',
            'centro' => 'Mocuba',
            'senha_consulta_hash' => Hash::make('SenhaTemp123'),
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        $response = $this->post(route('pre-registo.consultar'), [
            'utilizador_consulta' => 'joana',
            'senha' => 'SenhaTemp123',
        ]);

        $response->assertOk();
        $response->assertSee('Inscrito por cadastrar');
        $response->assertSee('Joana Consulta');
        $response->assertSee('PRE-2026-123456');
    }

    public function test_consulta_pre_registo_falha_com_credenciais_erradas(): void
    {
        $curso = Curso::where('codigo', 'EG')->first();
        PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-999999',
            'utilizador_consulta' => 'pessoa',
            'nome_completo' => 'Pessoa Teste',
            'curso_id' => $curso->id,
            'senha_consulta_hash' => Hash::make('SenhaTemp123'),
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        $response = $this->post(route('pre-registo.consultar'), [
            'utilizador_consulta' => 'pessoa',
            'senha' => 'errada',
        ]);

        $response->assertOk();
        $response->assertSee('Utilizador ou palavra-passe incorrectos.');
        $response->assertDontSee('Pessoa Teste');
    }

    public function test_consulta_pre_registo_e_bloqueada_quando_ja_confirmado(): void
    {
        $curso = Curso::where('codigo', 'EG')->first();
        PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-555555',
            'utilizador_consulta' => 'confirmado',
            'nome_completo' => 'Pessoa Confirmada',
            'curso_id' => $curso->id,
            'senha_consulta_hash' => Hash::make('SenhaTemp123'),
            'estado' => PreRegistoEstudante::ESTADO_CONFIRMADO,
        ]);

        $response = $this->post(route('pre-registo.consultar'), [
            'utilizador_consulta' => 'confirmado',
            'senha' => 'SenhaTemp123',
        ]);

        $response->assertOk();
        $response->assertSee('Este prÃ©-registo jÃ¡ nÃ£o estÃ¡ disponÃ­vel para consulta.');
        $response->assertDontSee('Pessoa Confirmada');
    }

    public function test_candidato_pode_actualizar_pre_registo_enquanto_pendente(): void
    {
        $curso = Curso::where('codigo', 'EG')->first();
        $curso2 = Curso::where('codigo', 'TMG')->first();
        $pre = PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-777777',
            'utilizador_consulta' => 'editar.me',
            'nome_completo' => 'Nome Antigo',
            'curso_id' => $curso->id,
            'regime' => 'Regular',
            'centro' => 'Mocuba',
            'senha_consulta_hash' => Hash::make('SenhaTemp123'),
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        $this->post(route('pre-registo.consultar'), [
            'utilizador_consulta' => 'editar.me',
            'senha' => 'SenhaTemp123',
        ])->assertOk();

        $response = $this->post(route('pre-registo.actualizar'), [
            'codigo_protocolo' => $pre->codigo_protocolo,
            'nome_completo' => 'Nome Novo',
            'data_nascimento' => '2001-01-01',
            'sexo' => 'F',
            'tipo_documento' => 'BI',
            'numero_documento' => '999',
            'telefone' => '841234567',
            'email' => 'novo@example.com',
            'morada' => 'Quelimane',
            'curso_id' => $curso2->id,
            'regime' => 'Regular',
            'centro' => 'Mocuba',
            'utilizador_consulta' => 'editar.me2',
        ]);

        $response->assertOk();
        $response->assertSee('Dados actualizados com sucesso.');
        $pre->refresh();
        $this->assertSame('Nome Novo', $pre->nome_completo);
        $this->assertSame($curso2->id, $pre->curso_id);
        $this->assertSame('editar.me2', $pre->utilizador_consulta);
        $this->assertSame('novo@example.com', $pre->email);
        $this->assertTrue(Hash::check('SenhaTemp123', $pre->senha_consulta_hash)); // senha mantida
    }

    public function test_candidato_pode_alterar_senha_no_acesso_de_consulta(): void
    {
        $curso = Curso::where('codigo', 'EG')->first();
        $pre = PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-888888',
            'utilizador_consulta' => 'mudarsenha',
            'nome_completo' => 'Pessoa Senha',
            'curso_id' => $curso->id,
            'senha_consulta_hash' => Hash::make('SenhaTemp123'),
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        $this->post(route('pre-registo.consultar'), [
            'utilizador_consulta' => 'mudarsenha',
            'senha' => 'SenhaTemp123',
        ])->assertOk();

        $this->post(route('pre-registo.actualizar'), [
            'codigo_protocolo' => $pre->codigo_protocolo,
            'nome_completo' => 'Pessoa Senha',
            'curso_id' => $curso->id,
            'utilizador_consulta' => 'mudarsenha',
            'senha' => 'NovaSenha123',
            'senha_confirmation' => 'NovaSenha123',
        ])->assertOk();

        $pre->refresh();
        $this->assertTrue(Hash::check('NovaSenha123', $pre->senha_consulta_hash));
    }

    public function test_secretaria_pode_confirmar_pre_registo_e_criar_estudante_com_conta(): void
    {
        Mail::fake();
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $curso = Curso::where('codigo', 'TMG')->first();

        $pre = PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-111111',
            'utilizador_consulta' => 'candidato1',
            'nome_completo' => 'Candidato Um',
            'data_nascimento' => '2002-03-04',
            'sexo' => 'M',
            'tipo_documento' => 'BI',
            'numero_documento' => 'BI123',
            'telefone' => '841234567',
            'email' => 'cand1@example.com',
            'morada' => 'Mocuba',
            'curso_id' => $curso->id,
            'regime' => 'Regular',
            'centro' => 'Mocuba',
            'senha_consulta_hash' => Hash::make('SenhaTemp123'),
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        $this->aprovarDocumentosPreRegisto($pre, $secretaria);

        $response = $this->actingAs($secretaria)->post(route('pre-registos.confirmar', $pre), [
            'ano_ingresso' => 2026,
        ]);

        $response->assertRedirect(route('pre-registos.show', $pre));
        $response->assertSessionHas('status');

        $pre->refresh();
        $this->assertSame(PreRegistoEstudante::ESTADO_CONFIRMADO, $pre->estado);
        $this->assertNotNull($pre->estudante_id);
        $this->assertSame($secretaria->id, $pre->confirmado_por);
        $this->assertNotNull($pre->confirmado_em);

        $estudante = Estudante::query()->find($pre->estudante_id);
        $this->assertNotNull($estudante);
        $this->assertSame('01.0001.2026', $estudante->numero_estudante);
        $this->assertSame('Candidato Um', $estudante->nome_completo);
        $this->assertSame($curso->id, $estudante->curso_id);
        $this->assertTrue($estudante->activo);

        $user = User::query()->find($estudante->utilizador_id);
        $this->assertNotNull($user);
        $this->assertSame('01.0001.2026', $user->utilizador);
        $this->assertFalse($user->activo); // conta s? activa ap?s pagamento da matr?cula
        $this->assertTrue($user->deve_alterar_senha);
        $this->assertTrue($user->hasRole(User::PERFIL_ALUNO));

        Mail::assertNothingSent();
        $this->assertNull($pre->fresh()->email_confirmacao_enviado_em);

        // estado confirmado bloqueia acesso do candidato (coberto tambÃ©m por teste dedicado)
        $this->assertFalse($pre->fresh()->podeConsultar());
    }

    public function test_confirmacao_de_pre_registo_e_idempotente(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $curso = Curso::where('codigo', 'EG')->first();

        $pre = PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-222222',
            'utilizador_consulta' => 'dup',
            'nome_completo' => 'Duplicado',
            'curso_id' => $curso->id,
            'senha_consulta_hash' => Hash::make('SenhaTemp123'),
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        $this->aprovarDocumentosPreRegisto($pre, $secretaria);

        $this->actingAs($secretaria)->post(route('pre-registos.confirmar', $pre), ['ano_ingresso' => 2026])->assertRedirect();
        $this->actingAs($secretaria)->post(route('pre-registos.confirmar', $pre), ['ano_ingresso' => 2026])->assertRedirect();

        $this->assertDatabaseCount('estudantes', 1);
        $this->assertSame(PreRegistoEstudante::ESTADO_CONFIRMADO, $pre->fresh()->estado);
    }

    public function test_aluno_nao_pode_aceder_lista_de_pre_registos(): void
    {
        $aluno = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $aluno->syncRoles([User::PERFIL_ALUNO]);

        $this->actingAs($aluno)->get(route('pre-registos.index'))->assertForbidden();
    }

    public function test_secretaria_pode_registar_estudante(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $curso = Curso::where('codigo', 'ESMI')->first();

        $response = $this->actingAs($secretaria)->post(route('estudantes.store'), [
            'nome_completo' => 'Carlos Manuel',
            'curso_id' => $curso->id,
            'ano_ingresso' => 2026,
            'sexo' => 'M',
        ]);

        $estudante = Estudante::first();
        $response->assertRedirect(route('estudantes.show', $estudante));
        $this->assertSame('03.0001.2026', $estudante->numero_estudante);
        $this->assertSame($secretaria->id, $estudante->registado_por);
    }

    public function test_apenas_admin_pode_desactivar_estudante(): void
    {
        $admin = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $admin->syncRoles([User::PERFIL_ADMINISTRADOR]);
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);

        $curso = Curso::where('codigo', 'EG')->first();
        $this->actingAs($admin)->post(route('estudantes.store'), [
            'nome_completo' => 'Estudante X',
            'curso_id' => $curso->id,
            'ano_ingresso' => 2026,
        ]);
        $estudante = Estudante::first();

        $this->actingAs($secretaria)->patch(route('estudantes.estado', $estudante))->assertForbidden();
        $this->assertTrue($estudante->fresh()->activo);

        $this->actingAs($admin)->patch(route('estudantes.estado', $estudante))->assertRedirect();
        $this->assertFalse($estudante->fresh()->activo);
        $this->assertFalse($estudante->fresh()->utilizador->activo);
    }

    public function test_confirmacao_sem_email_nao_falha_e_nao_envia_correio(): void
    {
        Mail::fake();
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $curso = Curso::where('codigo', 'TMG')->first();

        $pre = PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-333333',
            'utilizador_consulta' => 'sememail',
            'nome_completo' => 'Sem Email',
            'curso_id' => $curso->id,
            'senha_consulta_hash' => Hash::make('SenhaTemp123'),
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        $this->aprovarDocumentosPreRegisto($pre, $secretaria);

        $response = $this->actingAs($secretaria)->post(route('pre-registos.confirmar', $pre), [
            'ano_ingresso' => 2026,
        ]);

        $response->assertRedirect(route('pre-registos.show', $pre));
        $this->assertSame(PreRegistoEstudante::ESTADO_CONFIRMADO, $pre->fresh()->estado);
        Mail::assertNothingSent();
        $this->assertNull($pre->fresh()->email_confirmacao_enviado_em);
    }

    public function test_secretaria_pode_reenviar_email_de_confirmacao_sem_senha(): void
    {
        Mail::fake();
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $curso = Curso::where('codigo', 'EG')->first();

        $pre = PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-444444',
            'utilizador_consulta' => 'reenviar',
            'nome_completo' => 'Reenviar Email',
            'email' => 'reenviar@example.com',
            'curso_id' => $curso->id,
            'senha_consulta_hash' => Hash::make('SenhaTemp123'),
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        $this->aprovarDocumentosPreRegisto($pre, $secretaria);

        $this->actingAs($secretaria)->post(route('pre-registos.confirmar', $pre), ['ano_ingresso' => 2026])->assertRedirect();
        $pre->refresh();

        $response = $this->actingAs($secretaria)->post(route('pre-registos.reenviar-email', $pre));
        $response->assertRedirect(route('pre-registos.show', $pre));
        $response->assertSessionHas('status');

        Mail::assertSent(ConfirmacaoPreRegistoMail::class, function ($mail) {
            return $mail->hasTo('reenviar@example.com')
                && $mail->senhaTemporaria === null
                && $mail->reenviando === true;
        });
    }

    public function test_pagina_publica_mostra_inscricoes_encerradas_quando_nao_ha_janela_aberta(): void
    {
        $this->get(route('novo-estudante'))
            ->assertOk()
            ->assertSee('encerradas')
            ->assertDontSee('name="nome_completo"', false);
    }

    public function test_pagina_publica_mostra_formulario_quando_ha_janela_aberta(): void
    {
        $this->abrirJanelaInscricao();

        $this->get(route('novo-estudante'))
            ->assertOk()
            ->assertSee('name="nome_completo"', false)
            ->assertDontSee('encerradas');
    }

    public function test_submissao_publica_e_bloqueada_quando_inscricoes_estao_fechadas(): void
    {
        $curso = Curso::where('codigo', 'TMG')->first();

        $response = $this->from(route('novo-estudante'))->post(route('novo-estudante.store'), [
            'nome_completo' => 'Ana Maria Teste',
            'curso_id' => $curso->id,
            'utilizador_consulta' => 'ana.maria',
            'senha' => 'SenhaTemp123',
            'senha_confirmation' => 'SenhaTemp123',
        ]);

        $response->assertRedirect(route('novo-estudante'));
        $response->assertSessionHasErrors(['inscricao']);
        $this->assertDatabaseCount('pre_registos_estudantes', 0);
    }

    public function test_secretaria_gere_janelas_de_inscricao(): void
    {
        $secretaria = User::factory()->create(['utilizador' => 'sec.janela', 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);

        $this->actingAs($secretaria)
            ->post(route('janelas-inscricao.store'), [
                'nome' => '1.Âº ingresso 2026',
                'ano' => 2026,
                'semestre' => 1,
                'inicio_em' => now()->subDay()->format('Y-m-d\TH:i'),
                'fim_em' => now()->addMonth()->format('Y-m-d\TH:i'),
                'activo' => '1',
            ])
            ->assertRedirect(route('janelas-inscricao.index'));

        $this->assertDatabaseHas('janelas_inscricao', [
            'nome' => '1.Âº ingresso 2026',
            'ano' => 2026,
            'semestre' => 1,
            'activo' => true,
        ]);

        $this->actingAs($secretaria)
            ->get(route('janelas-inscricao.index'))
            ->assertOk()
            ->assertSee('1.Âº ingresso 2026');
    }

    public function test_professor_nao_acede_a_gestao_de_janelas_de_inscricao(): void
    {
        $professor = User::factory()->create(['utilizador' => 'prof.janela', 'activo' => true]);
        $professor->syncRoles([User::PERFIL_PROFESSOR]);

        $this->actingAs($professor)
            ->get(route('janelas-inscricao.index'))
            ->assertForbidden();
    }
    public function test_confirmacao_bloqueia_quando_documentos_nao_estao_aprovados(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $curso = Curso::where('codigo', 'TMG')->first();

        $pre = PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-555555',
            'utilizador_consulta' => 'semdocs',
            'nome_completo' => 'Sem Docs',
            'curso_id' => $curso->id,
            'senha_consulta_hash' => Hash::make('SenhaTemp123'),
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        $response = $this->actingAs($secretaria)->post(route('pre-registos.confirmar', $pre), [
            'ano_ingresso' => 2026,
        ]);

        $response->assertRedirect(route('pre-registos.show', $pre));
        $response->assertSessionHas('erro');
        $this->assertSame(PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR, $pre->fresh()->estado);
        $this->assertDatabaseCount('estudantes', 0);
    }

    public function test_secretaria_valida_documento_de_pre_registo(): void
    {
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $curso = Curso::where('codigo', 'TMG')->first();

        $pre = PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-666666',
            'utilizador_consulta' => 'docval',
            'nome_completo' => 'Doc Val',
            'curso_id' => $curso->id,
            'senha_consulta_hash' => Hash::make('SenhaTemp123'),
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        $doc = \App\Models\DocumentoInscricao::query()->create([
            'pre_registo_estudante_id' => $pre->id,
            'tipo' => 'bilhete_identidade',
            'nome_original' => 'bi.pdf',
            'caminho' => 'pre-registos/'.$pre->id.'/bi.pdf',
            'mime_type' => 'application/pdf',
            'tamanho_bytes' => 100,
            'estado' => \App\Models\DocumentoInscricao::ESTADO_PENDENTE,
        ]);

        $response = $this->actingAs($secretaria)->patch(route('pre-registos.documentos.validar', [$pre, $doc]), [
            'estado' => 'aprovado',
            'observacao' => 'Documento legível.',
        ]);

        $response->assertRedirect(route('pre-registos.show', $pre));
        $doc->refresh();
        $this->assertSame('aprovado', $doc->estado);
        $this->assertSame('Documento legível.', $doc->observacao);
        $this->assertSame($secretaria->id, $doc->validado_por);
        $this->assertNotNull($doc->validado_em);
    }

    public function test_confirmacao_pagamento_matricula_activa_conta_do_estudante(): void
    {
        Mail::fake();
        $tesouraria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $tesouraria->syncRoles([User::PERFIL_TESOURARIA]);
        $secretaria = User::factory()->create(['deve_alterar_senha' => false, 'activo' => true]);
        $secretaria->syncRoles([User::PERFIL_SECRETARIA]);
        $curso = Curso::where('codigo', 'TMG')->first();

        $pre = PreRegistoEstudante::query()->create([
            'codigo_protocolo' => 'PRE-2026-777777',
            'utilizador_consulta' => 'pagar',
            'nome_completo' => 'Vai Pagar Matricula',
            'email' => 'pagar@example.com',
            'curso_id' => $curso->id,
            'senha_consulta_hash' => Hash::make('SenhaTemp123'),
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        $this->aprovarDocumentosPreRegisto($pre, $secretaria);
        $this->actingAs($secretaria)->post(route('pre-registos.confirmar', $pre), ['ano_ingresso' => 2026])->assertRedirect();

        $pre->refresh();
        $estudante = Estudante::query()->findOrFail($pre->estudante_id);
        $user = User::query()->findOrFail($estudante->utilizador_id);
        $this->assertFalse($user->activo);

        $tipoMatricula = \App\Models\TipoEmolumento::query()->create([
            'codigo' => 'MATRICULA',
            'nome' => 'Matr?cula',
            'activo' => true,
        ]);

        $cobranca = \App\Models\Cobranca::query()->create([
            'estudante_id' => $estudante->id,
            'tipo_emolumento_id' => $tipoMatricula->id,
            'referencia' => 'REF-TEST-0001',
            'descricao' => 'Taxa de matr?cula',
            'valor_centavos' => 500000,
            'estado' => \App\Models\Cobranca::ESTADO_PENDENTE,
            'registado_por' => $tesouraria->id,
        ]);

        $response = $this->actingAs($tesouraria)->patch(route('financeiro.cobrancas.confirmar', $cobranca), [
            'metodo_pagamento' => 'numerario',
        ]);

        $response->assertRedirect();
        $user->refresh();
        $this->assertTrue($user->activo);
        $this->assertTrue($user->deve_alterar_senha);

        Mail::assertSent(ConfirmacaoPreRegistoMail::class, function ($mail) use ($pre) {
            return $mail->hasTo('pagar@example.com')
                && $mail->senhaTemporaria !== null
                && $mail->preRegisto->id === $pre->id;
        });
    }
}