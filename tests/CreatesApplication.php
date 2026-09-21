<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        // Integration tests must never use a developer or production database,
        // including when an old configuration cache exists on the machine.
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('app.env', 'testing');
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('t', 32)));
        $app['config']->set('database.connections.sqlite.database', ':memory:');
        $app['config']->set('database.connections.sqlite.url', null);
        $app['config']->set('cache.default', 'array');
        $app['config']->set('session.driver', 'array');
        $app['config']->set('mail.default', 'array');
        $app['config']->set('services.dodo.api_key', null);
        $app['config']->set('services.dodo.webhook_key', null);
        $app['config']->set('services.google.safe_browsing_key', null);
        $app['db']->purge('sqlite');

        return $app;
    }
}
