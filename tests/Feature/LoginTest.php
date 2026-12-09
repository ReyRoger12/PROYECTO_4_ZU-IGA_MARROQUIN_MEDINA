<?php

namespace Tests\Feature;

use App\Mail\LoginCodeMail;
use App\Models\LoginChallenge;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Monolog\Handler\TestHandler;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_alone_does_not_grant_access_and_the_code_is_used_once(): void
    {
        Mail::fake();
        $audit = $this->captureAudit();
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'username' => strtoupper($user->username),
            'password' => 'password',
        ])->assertRedirect(route('login.verify'));

        $this->assertGuest();
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('login.verify'))->assertOk()->assertSee('Verifica tu acceso');

        $mail = Mail::sent(LoginCodeMail::class)->sole();
        $this->assertTrue($mail->hasTo($user->email));
        $challenge = LoginChallenge::sole();
        $this->assertMatchesRegularExpression('/\A[0-9]{6}\z/', $mail->code);
        $this->assertTrue(Hash::check($mail->code, $challenge->code_hash));
        $this->assertFalse($audit->hasInfoThatContains('auth.login.succeeded'));

        $this->post(route('login.verify.store'), ['code' => $mail->code])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertModelMissing($challenge);
        $this->assertTrue($audit->hasInfoThatContains('auth.login.succeeded'));

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->withSession([LoginChallenge::SESSION_KEY => $challenge->id])
            ->post(route('login.verify.store'), ['code' => $mail->code])
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_wrong_and_unknown_credentials_are_logged_but_have_the_same_user_message(): void
    {
        Mail::fake();
        $audit = $this->captureAudit();
        $user = User::factory()->create();

        foreach (['sin-registro', $user->username] as $username) {
            $this->post(route('login.store'), ['username' => $username, 'password' => 'incorrecta'])
                ->assertRedirect(route('login'))
                ->assertSessionHasErrors(['username' => 'El usuario o la contraseña son incorrectos.'])
                ->assertSessionMissing('_old_input.password');
        }

        $this->assertTrue($audit->hasWarningThatContains('auth.login.user_not_found'));
        $this->assertTrue($audit->hasWarningThatContains('auth.login.password_incorrect'));
        Mail::assertNothingOutgoing();
        $this->assertGuest();
    }

    public function test_wrong_and_malformed_codes_are_logged_and_the_expiry_is_enforced(): void
    {
        Mail::fake();
        $audit = $this->captureAudit();
        $user = User::factory()->create();
        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password']);
        $code = Mail::sent(LoginCodeMail::class)->sole()->code;

        $this->post(route('login.verify.store'), ['code' => '123abc'])
            ->assertSessionHasErrors(['code' => 'Escribe el código de 6 dígitos que recibiste por correo.'])
            ->assertSessionMissing('_old_input.code');

        $this->post(route('login.verify.store'), ['code' => $code === '000000' ? '999999' : '000000'])
            ->assertRedirect(route('login.verify'))
            ->assertSessionHasErrors(['code' => 'El código es incorrecto.']);
        $this->assertTrue($audit->hasWarningThatContains('auth.otp.invalid'));

        $this->travel(5)->minutes();
        $this->post(route('login.verify.store'), ['code' => $code])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['username' => 'El código venció. Inicia sesión para pedir otro.']);
        $this->assertTrue($audit->hasWarningThatContains('auth.otp.expired'));
        $this->assertGuest();
    }

    public function test_the_code_is_cancelled_after_five_wrong_attempts(): void
    {
        Mail::fake();
        $user = User::factory()->create();
        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password']);
        $code = Mail::sent(LoginCodeMail::class)->sole()->code;
        $wrongCode = $code === '000000' ? '999999' : '000000';

        for ($attempt = 1; $attempt <= 4; $attempt++) {
            $this->post(route('login.verify.store'), ['code' => $wrongCode])
                ->assertRedirect(route('login.verify'));
        }

        $this->post(route('login.verify.store'), ['code' => $wrongCode])
            ->assertRedirect(route('login'))
            ->assertSessionMissing(LoginChallenge::SESSION_KEY);
        $this->assertDatabaseCount('login_challenges', 0);
        $this->assertGuest();
    }

    public function test_a_mail_failure_keeps_the_user_signed_out(): void
    {
        $user = User::factory()->create();
        Mail::shouldReceive('to')->with($user->email)->andReturnSelf();
        Mail::shouldReceive('send')->withArgs(fn (LoginCodeMail $mail) => true)
            ->andThrow(new TransportException('Servidor no disponible'));

        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('username')
            ->assertSessionMissing(LoginChallenge::SESSION_KEY);

        $this->assertDatabaseCount('login_challenges', 0);
        $this->assertGuest();
    }

    public function test_the_admin_command_creates_a_user_with_a_hashed_password(): void
    {
        $this->artisan('app:crear-admin')
            ->expectsQuestion('Nombre', 'Julio')
            ->expectsQuestion('Usuario', 'Julio')
            ->expectsQuestion('Correo', 'julio@example.com')
            ->expectsQuestion('Contraseña', 'ClaveDePrueba123')
            ->expectsQuestion('Confirma la contraseña', 'ClaveDePrueba123')
            ->assertSuccessful();

        $user = User::sole();
        $this->assertSame('julio', $user->username);
        $this->assertTrue($user->can('manage-users'));
        $this->assertTrue(Hash::check('ClaveDePrueba123', $user->password));
    }

    private function captureAudit(): TestHandler
    {
        $handler = new TestHandler;
        Log::channel('auth')->getLogger()->setHandlers([$handler]);

        return $handler;
    }
}
