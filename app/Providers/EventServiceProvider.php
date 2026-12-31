<?php

namespace App\Providers;

use App\Services\GreetingCards;
use App\Services\TrialLinks;
use App\Services\Welcome;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        // Links made before signing up belong to the visitor as soon as they have an account.
        Event::listen(Login::class, fn (Login $event) => app(TrialLinks::class)->claim($event->user));
        Event::listen(Verified::class, fn (Verified $event) => app(TrialLinks::class)->keep($event->user));
        Event::listen(Login::class, fn (Login $event) => app(GreetingCards::class)->claim($event->user));
        Event::listen(Verified::class, fn (Verified $event) => app(GreetingCards::class)->keep($event->user));
        // Runs when an address is confirmed, so the first real email always reaches its owner.
        Event::listen(Verified::class, fn (Verified $event) => app(Welcome::class)->later($event->user));
    }
}
