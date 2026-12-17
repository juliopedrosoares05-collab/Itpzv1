<?php

namespace Tests\Feature\Auth;

use App\Mail\Autenticacao\CodigoVerificacaoMail;
use App\Models\CodigoDoisFactor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TwoFactorEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA, User::PERFIL_TESOURARIA, User::PERFIL_PROFESSOR, User::PERFIL_ALUNO] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }

        config([
            'acessos.dois_factores_activo' => true,
            'acessos.dois_factores_canal' => 'email',
        ]);
    }

    private function tesouraria(): User
    {
        $user = User::factory()->create([
            'utilizador' => 'tesouraria',
            'nome' => 'Utilizador Tesouraria',
            'email' => 'tesouraria@instituto.local',
            'telefone' => '+258840000000',
            'senha' => Hash::make('SenhaTesouraria@123'),
            'deve_alterar_senha' => false,
            'activo' => true,
        ]);
        $user->syncRoles([User::PERFIL_TESOURARIA]);

        return $user;
    }

    public function test_login_de_perfil_com_2fa_envia_codigo_por_email(): void
    {
        Mail::fake();
        $user = $this->tesouraria();

        $resposta = $this->post('/autenticar', [
            'utilizador' => $user->utilizador,
            'password' => 'SenhaTesouraria@123',
        ]);

        $resposta->assertRedirect(route('two-factor.show'));
        $resposta->assertSessionHas('status', 'Foi enviado um código de confirmação para o seu email.');
        $this->assertGuest();

        $this->get(route('two-factor.show'))
            ->assertOk()
            ->assertSee('email registado');

        Mail::assertSent(CodigoVerificacaoMail::class, function (CodigoVerificacaoMail $mail) use ($user): bool {
            return $mail->hasTo($user->email)
                && $mail->hasFrom(config('brevo.from.address'), config('brevo.from.name'))
                && (bool) preg_match('/^\d{6}$/', $mail->codigo);
        });

        $registo = CodigoDoisFactor::query()->firstOrFail();
        $this->assertStringContainsString('@instituto.local', (string) $registo->destino);
        $this->assertStringContainsString('***', (string) $registo->destino);
    }

    public function test_codigo_valido_por_email_completa_o_login(): void
    {
        Mail::fake();
        $user = $this->tesouraria();

        $this->post('/autenticar', [
            'utilizador' => $user->utilizador,
            'password' => 'SenhaTesouraria@123',
        ])->assertRedirect(route('two-factor.show'));

        $codigo = null;
        Mail::assertSent(CodigoVerificacaoMail::class, function (CodigoVerificacaoMail $mail) use (&$codigo): bool {
            $codigo = $mail->codigo;

            return true;
        });

        $resposta = $this->post(route('two-factor.store'), ['codigo' => $codigo]);
        $resposta->assertRedirect(route('painel'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_codigo_invalido_e_rejeitado(): void
    {
        Mail::fake();
        $user = $this->tesouraria();

        $this->post('/autenticar', [
            'utilizador' => $user->utilizador,
            'password' => 'SenhaTesouraria@123',
        ])->assertRedirect(route('two-factor.show'));

        $codigo = null;
        Mail::assertSent(CodigoVerificacaoMail::class, function (CodigoVerificacaoMail $mail) use (&$codigo): bool {
            $codigo = $mail->codigo;

            return true;
        });
        $invalido = $codigo === '999999' ? '111111' : (string) ((int) $codigo + 1);

        $this->post(route('two-factor.store'), ['codigo' => $invalido])
            ->assertSessionHasErrors('codigo');
        $this->assertGuest();
    }

    public function test_reenvio_gera_novo_codigo_por_email(): void
    {
        Mail::fake();
        $user = $this->tesouraria();

        $this->post('/autenticar', [
            'utilizador' => $user->utilizador,
            'password' => 'SenhaTesouraria@123',
        ]);

        Mail::fake();
        $this->post(route('two-factor.resend'))->assertSessionHas('status', 'Novo código enviado.');

        Mail::assertSent(CodigoVerificacaoMail::class, 1);
        $this->assertNotNull(CodigoDoisFactor::query()->firstOrFail()->reenviado_em);
    }

    public function test_sem_email_usar_sms_como_contingencia(): void
    {
        config(['acessos.dois_factores_canal' => 'email']);
        config(['acessos.dois_factores_activo' => true]);

        $user = User::factory()->create([
            'utilizador' => 'tesouraria.sms',
            'email' => null,
            'telefone' => '+258840000001',
            'senha' => Hash::make('SenhaTesouraria@123'),
            'deve_alterar_senha' => false,
            'activo' => true,
        ]);
        $user->syncRoles([User::PERFIL_TESOURARIA]);

        $resposta = $this->post('/autenticar', [
            'utilizador' => $user->utilizador,
            'password' => 'SenhaTesouraria@123',
        ])->assertRedirect(route('two-factor.show'));

        $resposta->assertSessionHas('status', 'Foi enviado um código de confirmação para o seu contacto.');

        $this->get(route('two-factor.show'))
            ->assertOk()
            ->assertSee('contacto registado');

        $this->assertStringContainsString('***01', (string) CodigoDoisFactor::query()->firstOrFail()->destino);
    }

    public function test_login_de_secretaria_e_professor_exige_dois_factores(): void
    {
        foreach ([User::PERFIL_SECRETARIA, User::PERFIL_PROFESSOR] as $indice => $perfil) {
            Mail::fake();

            $user = User::factory()->create([
                'utilizador' => 'segundo.factor.'.$indice,
                'email' => 'segundo.factor.'.$indice.'@instituto.local',
                'senha' => Hash::make('SenhaStaff@123'),
                'deve_alterar_senha' => false,
                'activo' => true,
            ]);
            $user->syncRoles([$perfil]);

            $this->post('/autenticar', [
                'utilizador' => $user->utilizador,
                'password' => 'SenhaStaff@123',
            ])->assertRedirect(route('two-factor.show'));

            $this->assertGuest();

            Mail::assertSent(CodigoVerificacaoMail::class, function (CodigoVerificacaoMail $mail) use ($user): bool {
                return $mail->hasTo($user->email);
            });
        }
    }

    public function test_falha_no_brevo_usa_sms_por_contingencia(): void
    {
        $sms = \Mockery::mock(\App\Acessos\Sms\SmsProvider::class);
        $sms->shouldReceive('enviar')
            ->once()
            ->with('+258840000000', \Mockery::on(fn (string $mensagem): bool => str_contains($mensagem, 'Código de confirmação')));
        $this->app->instance(\App\Acessos\Sms\SmsProvider::class, $sms);

        Mail::shouldReceive('mailer')
            ->once()
            ->with(config('brevo.mailer'))
            ->andThrow(new \RuntimeException('Brevo indisponível.'));

        $user = $this->tesouraria();

        $resposta = $this->post('/autenticar', [
            'utilizador' => $user->utilizador,
            'password' => 'SenhaTesouraria@123',
        ]);

        $resposta->assertRedirect(route('two-factor.show'));
        $resposta->assertSessionHas('status', 'Foi enviado um código de confirmação para o seu contacto.');
        $this->assertGuest();

        $this->assertStringContainsString('***00', (string) CodigoDoisFactor::query()->firstOrFail()->destino);
    }

    public function test_falha_no_brevo_sem_contacto_mostra_erro_e_nao_cria_codigo(): void
    {
        Mail::shouldReceive('mailer')
            ->once()
            ->with(config('brevo.mailer'))
            ->andThrow(new \RuntimeException('Brevo indisponível.'));

        $user = $this->tesouraria();
        $user->forceFill(['telefone' => null])->save();

        $resposta = $this->post('/autenticar', [
            'utilizador' => $user->utilizador,
            'password' => 'SenhaTesouraria@123',
        ]);

        $resposta->assertSessionHasErrors('utilizador');
        $this->assertSame(
            'Não foi possível enviar o código de confirmação. Contacte a secretaria.',
            session('errors')->first('utilizador')
        );
        $this->assertGuest();
        $this->assertDatabaseCount('codigos_dois_factores', 0);
    }
}
