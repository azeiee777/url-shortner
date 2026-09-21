<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class SharedComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Marketing pages deliberately do not manufacture visitor statistics.
    }
}
