<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(fn ($user, string $ability): ?bool => $user->hasRole('super-admin') ? true : null);

        Password::defaults(fn (): Password => Password::min(12)->letters()->mixedCase()->numbers()->symbols()->uncompromised());
    }
}
