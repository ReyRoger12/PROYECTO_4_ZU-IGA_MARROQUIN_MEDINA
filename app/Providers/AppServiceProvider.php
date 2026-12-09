<?php

namespace App\Providers;

use App\Enums\Role;
use App\Models\LoginChallenge;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('manage-users', fn (User $user): bool => $user->role === Role::Administrator);
        Gate::define('operate-store', fn (User $user): bool => in_array($user->role, [Role::Administrator, Role::Manager], true));

        RateLimiter::for('login', function (Request $request): array {
            $username = $request->input('username');
            $username = is_string($username) ? strtolower($username) : '';

            return [
                Limit::perMinute(15)->by('ip:'.$request->ip()),
                Limit::perMinute(8)->by('username:'.hash('sha256', $username)),
            ];
        });

        RateLimiter::for('login-code', fn (Request $request) => [
            Limit::perMinute(20)->by('ip:'.$request->ip()),
            Limit::perMinute(8)->by('challenge:'.$request->session()->get(LoginChallenge::SESSION_KEY, $request->session()->getId())),
        ]);
    }
}
