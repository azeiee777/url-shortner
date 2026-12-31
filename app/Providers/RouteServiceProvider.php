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

        // Opening short links. Generous enough for an office sharing one address.
        RateLimiter::for('redirect', fn (Request $request) => Limit::perMinute(120)->by('redirect:' . $request->ip()));
        RateLimiter::for('report', fn (Request $request) => [Limit::perMinute(3)->by('report:' . $request->ip()), Limit::perDay(20)->by('report-day:' . $request->ip())]);

        // URL shortening: 10 requests per minute per user/IP
        RateLimiter::for('shorten', function (Request $request) {
            return Limit::perMinute(10)->by(optional($request->user())->id ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    $message = 'Too many requests. Please wait a moment before shortening another URL.';

                    return $request->expectsJson()
                        ? response()->json(['success' => false, 'error' => $message], 429, $headers)
                        : back()->with('error', $message);
                });
        });

        // Celebration page creation: 5 per minute per IP
        RateLimiter::for('celebration', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip())
                ->response(function () {
                    return back()->with('error', 'Too many celebration pages created. Please wait a moment.');
                });
        });

        // Greeting cards. Phones on one mobile network share an address, so the address limits are generous.
        RateLimiter::for('cards', fn (Request $request) => [Limit::perMinute(20)->by('cards:' . ($request->user()?->id ?: $request->session()->getId())), Limit::perMinute(120)->by('cards-ip:' . $request->ip())]);
        RateLimiter::for('card-view', fn (Request $request) => Limit::perMinute(900)->by('card-view:' . $request->ip()));

        // QR code generation: 15 per minute per user/IP
        RateLimiter::for('qr-code', function (Request $request) {
            return Limit::perMinute(15)->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
