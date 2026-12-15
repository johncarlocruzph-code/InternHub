<?php

namespace App\Providers;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Password::defaults(function () {
            return Password::min(12)->mixedCase()->numbers()->symbols();
        });

        Event::listen(Failed::class, function (Failed $event) {
            Log::warning('SECURITY: failed login', [
                'email' => $event->credentials['email'] ?? null,
                'ip' => request()->ip(),
            ]);
        });

        Event::listen(Lockout::class, function (Lockout $event) {
            Log::warning('SECURITY: login lockout', [
                'ip' => $event->request->ip(),
            ]);
        });

        Gate::after(function ($user, string $ability, ?bool $result, array $arguments) {
            if ($result === false) {
                Log::warning('SECURITY: unauthorized access blocked', [
                    'user_id' => $user?->id,
                    'ability' => $ability,
                    'path' => request()->path(),
                    'ip' => request()->ip(),
                ]);
            }
        });
    }
}