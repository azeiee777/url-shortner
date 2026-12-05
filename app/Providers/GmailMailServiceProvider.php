<?php

namespace App\Providers;

use App\Mail\GmailApiTransport;
use App\Services\GmailConnection;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;

class GmailMailServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        config(['mail.mailers.gmail' => ['transport' => 'gmail-api']]);
        Mail::extend('gmail-api', fn () => new GmailApiTransport(app(GmailConnection::class)));
    }
}
