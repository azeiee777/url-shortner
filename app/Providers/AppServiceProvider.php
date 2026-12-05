<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(GmailMailServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrapFive();
        Paginator::defaultView('pagination.tinyurls');
        \Illuminate\Session\Middleware\AuthenticateSession::redirectUsing(fn () => route('login'));
        // Do not use the incoming Host header to construct a password-reset link.
        ResetPassword::createUrlUsing(function ($user, string $token): string {
            return rtrim(config('app.url'), '/') . route('password.reset', [
                'token' => $token,
                'email' => $user->getEmailForPasswordReset(),
            ], false);
        });
    }
}
