<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('accounts:prune-unverified --execute')->dailyAt('02:10')->withoutOverlapping()
            ->when(fn () => config('services.email_verification.enabled', false) && config('services.email_verification.cleanup_enabled', false));
        $schedule->command('accounts:remind-unverified')->dailyAt('09:00')->withoutOverlapping()
            ->when(fn () => config('services.email_verification.enabled', false));
        $schedule->command('links:scan')->everyTenMinutes()->withoutOverlapping();
        $schedule->command('alerts:notify')->everyFiveMinutes()->withoutOverlapping();
        // Hosting plans cap the number of files, and the file cache never removes unread entries itself.
        $schedule->command('cache:prune-expired')->hourly()->withoutOverlapping();
        // Catches rows written by an older release during a deployment.
        $schedule->command('pii:encrypt')->dailyAt('03:10')->withoutOverlapping();
        $schedule->command('billing:reconcile')->everyTenMinutes()->withoutOverlapping(120)
            ->when(fn () => (bool) config('services.dodo.api_key'))
            ->onFailure(fn () => \Illuminate\Support\Facades\Log::error('Scheduled billing reconciliation needs attention.'));
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
