<?php

namespace App\Providers;

use App\Models\Link;
use App\Models\Visit;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        // Share data with multiple views
        View::composer(['partials.footer', 'layouts.master'], function ($view) {
            $totalUserVisited = Visit::all()->count() + 1000;
            $view->with('totalUserVisited', $totalUserVisited);
        });
    }
}
