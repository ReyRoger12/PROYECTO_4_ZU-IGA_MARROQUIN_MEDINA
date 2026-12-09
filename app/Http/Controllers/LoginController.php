<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\VerifyLoginCodeRequest;
use App\Mail\LoginCodeMail;
use App\Models\LoginChallenge;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Timebox;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();
        $user = (new Timebox)->call(function () use ($credentials, $request): ?User {
            $user = User::query()->where('username', $credentials['username'])->first();

            if ($user === null) {
                $this->audit($request, 'auth.login.user_not_found');

                return null;
            }

            if (! Hash::check($credentials['password'], $user->getAuthPassword())) {
                $this->audit($request, 'auth.login.password_incorrect', $user->id);

                return null;
            }

            return $user;
        }, 300_000);

        if ($user === null) {
            return to_route('login')->withInput($request->only('username'))->withErrors([
                'username' => 'El usuario o la contraseña son incorrectos.',
            ]);
        }

        $previous = $request->session()->pull(LoginChallenge::SESSION_KEY);

        if ($previous !== null) {
            LoginChallenge::query()->whereKey($previous)->delete();
        }

        $request->session()->regenerate(true);

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $challenge = LoginChallenge::create([
            'user_id' => $user->id,
            'code_hash' => Hash::make($code),
            'credential_fingerprint' => $user->loginFingerprint(),
            'expires_at' => now()->addMinutes(LoginChallenge::EXPIRATION_MINUTES),
        ]);

        try {
            Mail::to($user->email)->send(new LoginCodeMail($code));
        } catch (TransportExceptionInterface) {
            $challenge->delete();
            $this->audit($request, 'auth.otp.mail_failed', $user->id);

            return to_route('login')->withInput($request->only('username'))->withErrors([
                'username' => 'No se pudo enviar el código. Intenta iniciar sesión de nuevo.',
            ]);
        }

        $request->session()->put(LoginChallenge::SESSION_KEY, $challenge->id);

        return to_route('login.verify');
    }

    public function showVerification(Request $request): View|RedirectResponse
    {
        return $request->session()->has(LoginChallenge::SESSION_KEY)
            ? view('auth.verify')
            : to_route('login');
    }

    public function verify(VerifyLoginCodeRequest $request): RedirectResponse
    {
        $id = $request->session()->get(LoginChallenge::SESSION_KEY);
        $challenge = $id === null ? null : LoginChallenge::with('user')->find($id);

        if ($challenge === null || $challenge->user === null) {
            return $this->restart($request, 'auth.otp.invalid', 'Inicia sesión para pedir un código.');
        }

        $checkedAt = now();

        if ($challenge->expires_at->lte($checkedAt)) {
            return $this->expire($request, $challenge);
        }

        $acceptedAttempt = LoginChallenge::query()->whereKey($id)
            ->where('expires_at', '>', $checkedAt)
            ->where('attempts', '<', LoginChallenge::MAX_ATTEMPTS)
            ->increment('attempts');

        if (! $acceptedAttempt) {
            return $this->restart($request, 'auth.otp.invalid', 'Inicia sesión para pedir otro código.', $challenge->user_id);
        }

        $user = $challenge->user;

        if (! hash_equals($challenge->credential_fingerprint, $user->loginFingerprint())) {
            $challenge->delete();

            return $this->restart($request, 'auth.otp.invalid', 'Los datos de la cuenta cambiaron. Inicia sesión de nuevo.', $user->id);
        }

        if (! Hash::check($request->validated('code'), $challenge->code_hash)) {
            if ($challenge->attempts + 1 >= LoginChallenge::MAX_ATTEMPTS) {
                $challenge->delete();

                return $this->restart($request, 'auth.otp.invalid', 'Agotaste los intentos. Inicia sesión para pedir otro código.', $user->id);
            }

            $this->audit($request, 'auth.otp.invalid', $user->id);

            return to_route('login.verify')->withErrors(['code' => 'El código es incorrecto.']);
        }

        $verifiedAt = now();

        if ($challenge->expires_at->lte($verifiedAt)) {
            return $this->expire($request, $challenge);
        }

        if (! LoginChallenge::query()->whereKey($id)->where('expires_at', '>', $verifiedAt)->delete()) {
            return $this->restart($request, 'auth.otp.invalid', 'Inicia sesión para pedir otro código.', $user->id);
        }

        $request->session()->forget(LoginChallenge::SESSION_KEY);
        Auth::login($user);
        $request->session()->regenerate();
        $this->audit($request, 'auth.login.succeeded', $user->id, 'info');

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login');
    }

    private function expire(VerifyLoginCodeRequest $request, LoginChallenge $challenge): RedirectResponse
    {
        $challenge->delete();

        return $this->restart($request, 'auth.otp.expired', 'El código venció. Inicia sesión para pedir otro.', $challenge->user_id);
    }

    private function restart(Request $request, string $event, string $message, ?int $userId = null): RedirectResponse
    {
        $request->session()->forget(LoginChallenge::SESSION_KEY);
        $this->audit($request, $event, $userId);

        return to_route('login')->withErrors(['username' => $message]);
    }

    private function audit(Request $request, string $event, ?int $userId = null, string $level = 'warning'): void
    {
        Log::channel('auth')->log($level, $event, [
            'ip' => $request->ip(),
            'user_id' => $userId,
        ]);
    }
}
