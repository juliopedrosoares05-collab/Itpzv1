<?php

namespace Tests\Feature\Auth;

use App\Mail\Autenticacao\CodigoVerificacaoMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_ecra_de_login_e_a_pagina_inicial_para_visitantes(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Autenticar');
        $response->assertSee('Utilizador');
        $response->assertSee('Senha');
    }

    public function test_visitante_nao_acede_a_pagina_interna(): void
    {
        $response = $this->get('/painel');

        $response->assertRedirect('/');
    }

    public function test_login_invalido_mostra_erro_generico(): void
    {
        $user = User::factory()->create([
            'utilizador' => '2026001',
            'senha' => Hash::make('SenhaCerta123'),
            'activo' => true,
            'deve_alterar_senha' => false,
        ]);
        $user->syncRoles([User::PERFIL_ALUNO]);

        $response = $this->from('/')->post('/autenticar', [
            'utilizador' => '2026001',
            'password' => 'senha-errada',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors('utilizador');
        $this->assertStringContainsString('Utilizador ou senha inválidos', session('errors')->first('utilizador'));
        $this->assertGuest();
    }

    public function test_conta_desactivada_nao_autentica(): void
    {
        User::factory()->create([
            'utilizador' => 'inactivo',
            'senha' => Hash::make('SenhaCerta123'),
            'activo' => false,
            'deve_alterar_senha' => false,
        ]);

        $response = $this->from('/')->post('/autenticar', [
            'utilizador' => 'inactivo',
            'password' => 'SenhaCerta123',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors('utilizador');
        $this->assertGuest();
    }

    public function test_primeiro_acesso_obriga_troca_de_senha(): void
    {
        $user = User::factory()->create([
            'utilizador' => 'novo',
            'senha' => Hash::make('SenhaInicial123'),
            'deve_alterar_senha' => true,
            'activo' => true,
        ]);
        $user->syncRoles([User::PERFIL_ALUNO]);

        $response = $this->post('/autenticar', [
            'utilizador' => 'novo',
            'password' => 'SenhaInicial123',
        ]);

        $response->assertRedirect(route('password.change'));
        $this->assertAuthenticatedAs($user);

        $this->get('/painel')->assertRedirect(route('password.change'));
    }

    public function test_utilizador_altera_senha_no_primeiro_acesso(): void
    {
        $user = User::factory()->create([
            'senha' => Hash::make('SenhaInicial123'),
            'deve_alterar_senha' => true,
            'activo' => true,
        ]);
        $user->syncRoles([User::PERFIL_ALUNO]);

        $this->actingAs($user);

        $response = $this->put('/senha/alterar', [
            'current_password' => 'SenhaInicial123',
            'password' => 'NovaSenha123',
            'password_confirmation' => 'NovaSenha123',
        ]);

        $response->assertRedirect(route('painel'));

        $user->refresh();
        $this->assertFalse($user->mustChangePassword());
        $this->assertTrue(Hash::check('NovaSenha123', $user->senha));
    }

    public function test_login_valido_redireciona_aluno_para_painel(): void
    {
        $user = User::factory()->create([
            'utilizador' => '20260001',
            'senha' => Hash::make('SenhaAluno123'),
            'deve_alterar_senha' => false,
            'activo' => true,
        ]);
        $user->syncRoles([User::PERFIL_ALUNO]);

        $response = $this->post('/autenticar', [
            'utilizador' => '20260001',
            'password' => 'SenhaAluno123',
        ]);

        $response->assertRedirect(route('painel'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_de_secretaria_exige_dois_factores(): void
    {
        config(['acessos.dois_factores_activo' => true]);
        Mail::fake();

        $user = User::factory()->create([
            'utilizador' => 'secretaria',
            'senha' => Hash::make('SenhaStaff123'),
            'deve_alterar_senha' => false,
            'activo' => true,
        ]);
        $user->syncRoles([User::PERFIL_SECRETARIA]);

        $response = $this->post('/autenticar', [
            'utilizador' => 'secretaria',
            'password' => 'SenhaStaff123',
        ]);

        $response->assertRedirect(route('two-factor.show'));
        $this->assertGuest();

        Mail::assertSent(CodigoVerificacaoMail::class, function (CodigoVerificacaoMail $mail) use ($user): bool {
            return $mail->hasTo($user->email);
        });
    }

    public function test_muitas_tentativas_de_login_sao_bloqueadas(): void
    {
        $user = User::factory()->create([
            'utilizador' => 'bloqueio',
            'senha' => Hash::make('SenhaCerta123'),
            'deve_alterar_senha' => false,
            'activo' => true,
        ]);
        $user->syncRoles([User::PERFIL_ALUNO]);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/')->post('/autenticar', [
                'utilizador' => 'bloqueio',
                'password' => 'errada',
            ]);
        }

        $response = $this->from('/')->post('/autenticar', [
            'utilizador' => 'bloqueio',
            'password' => 'errada',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors('utilizador');
        $this->assertStringContainsString('Muitas tentativas', session('errors')->first('utilizador'));
        $this->assertGuest();

        RateLimiter::clear('bloqueio127.0.0.1');
    }

    public function test_aluno_autenticado_acede_ao_painel_base(): void
    {
        $aluno = User::factory()->create([
            'deve_alterar_senha' => false,
            'activo' => true,
        ]);
        $aluno->syncRoles([User::PERFIL_ALUNO]);

        $response = $this->actingAs($aluno)->get('/painel');

        $response->assertOk();
    }

    public function test_utilizador_inactivo_em_sessao_e_terminado(): void
    {
        $user = User::factory()->create([
            'utilizador' => 'aluno1',
            'senha' => Hash::make('SenhaAluno123'),
            'deve_alterar_senha' => false,
            'activo' => true,
        ]);
        $user->syncRoles([User::PERFIL_ALUNO]);

        $this->post('/autenticar', [
            'utilizador' => 'aluno1',
            'password' => 'SenhaAluno123',
        ])->assertRedirect(route('painel'));

        $user->forceFill(['activo' => false])->save();

        $this->get('/painel')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_logout_termina_a_sessao(): void
    {
        $user = User::factory()->create([
            'deve_alterar_senha' => false,
            'activo' => true,
        ]);
        $user->syncRoles([User::PERFIL_ALUNO]);

        $response = $this->actingAs($user)->post('/sair');

        $response->assertRedirect('/');
        $this->assertGuest();
    }
}
