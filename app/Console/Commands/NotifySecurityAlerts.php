<?php

namespace App\Console\Commands;

use App\Mail\SecurityAlertDigest;
use App\Models\SecurityAlert;
use App\Support\Settings;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotifySecurityAlerts extends Command
{
    protected $signature = 'alerts:notify';
    protected $description = 'Email one summary of new high-risk alerts, when an administrator has turned this on.';

    public function handle(): int
    {
        if (!Settings::get('alerts.email_enabled', false)) {
            return self::SUCCESS;
        }
        $alerts = SecurityAlert::open()->where('severity', 'high')->whereNull('notified_at')->latest('last_seen_at')->limit(25)->get();
        if ($alerts->isEmpty()) {
            return self::SUCCESS;
        }
        try {
            Mail::to(Settings::get('alerts.email') ?: config('brand.support_email'))->send(new SecurityAlertDigest($alerts));
        } catch (\Throwable $exception) {
            Log::error('Security alert email failed', ['exception' => $exception::class]);

            return self::FAILURE;
        }
        SecurityAlert::whereKey($alerts->modelKeys())->update(['notified_at' => now()]);
        $this->info("Sent a summary of {$alerts->count()} alerts.");

        return self::SUCCESS;
    }
}
