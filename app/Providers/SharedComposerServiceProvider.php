<?php

namespace App\Providers;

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
        // Share visit count with all views that need it
        View::composer(['partials.footer', 'layouts.master', 'url-shortener', 'about'], function ($view) {
            $totalUserVisited = Visit::count() + 1000;
            $view->with('totalUserVisited', $totalUserVisited);
        });
    }
}
