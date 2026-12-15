<?php

namespace App\Providers;

use App\Auth\EncryptedUserProvider;
use App\Support\Csp;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->scoped(Csp::class);
        $this->app->register(GmailMailServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Replaces the stock driver by name, so a cached auth config keeps working.
        Auth::provider('eloquent', fn ($app, array $config) => new EncryptedUserProvider($app['hash'], $config['model']));
        Paginator::defaultView('pagination.tinyurls');
        // Live sign-ups also reject passwords known from public breaches (checked anonymously).
        Password::defaults(fn () => $this->app->environment('production') ? Password::min(8)->uncompromised() : Password::min(8));
        \Illuminate\Session\Middleware\AuthenticateSession::redirectUsing(fn () => route('login'));
        // Do not use the incoming Host header to construct a password-reset link.
        ResetPassword::createUrlUsing(function ($user, string $token): string {
            return rtrim(config('app.url'), '/') . route('password.reset', [
                'token' => $token,
                // Addresses in URLs end up in server logs and browser history.
                'for' => Crypt::encryptString($user->email),
            ], false);
        });
    }
}
