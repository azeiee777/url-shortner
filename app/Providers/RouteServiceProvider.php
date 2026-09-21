<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * The controller namespace for the application.
     *
     * When present, controller route declarations will automatically be prefixed with this namespace.
     *
     * @var string|null
     */
    // protected $namespace = 'App\\Http\\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::prefix('api')
                ->middleware('api')
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('login', function (Request $request) {
            return [Limit::perMinute(10)->by($request->ip()),
                Limit::perMinute(5)->by(strtolower((string) $request->input('email')) . '|' . $request->ip())];
        });
        RateLimiter::for('unlock', function (Request $request) {
            return [Limit::perMinute(15)->by($request->ip()),
                Limit::perMinute(5)->by($request->ip() . '|' . $request->route('shortened_url'))];
        });
        RateLimiter::for('api-links', function (Request $request) {
            return Limit::perMinute(60)->by('links:' . (optional($request->user())->id ?: $request->ip()));
        });
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(optional($request->user())->id ?: $request->ip());
        });

        // URL shortening: 10 requests per minute per user/IP
        RateLimiter::for('shorten', function (Request $request) {
            return Limit::perMinute(10)->by(optional($request->user())->id ?: $request->ip())
                ->response(function () {
                    return back()->with('error', 'Too many requests. Please wait a moment before shortening another URL.');
                });
        });

        // Celebration page creation: 5 per minute per IP
        RateLimiter::for('celebration', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip())
                ->response(function () {
                    return back()->with('error', 'Too many celebration pages created. Please wait a moment.');
                });
        });

        // QR code generation: 15 per minute per user/IP
        RateLimiter::for('qr-code', function (Request $request) {
            return Limit::perMinute(15)->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
