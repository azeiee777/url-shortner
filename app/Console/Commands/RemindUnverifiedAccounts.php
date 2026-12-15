<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\AccountVerification;
use Illuminate\Console\Command;

class RemindUnverifiedAccounts extends Command
{
    protected $signature = 'accounts:remind-unverified';
    protected $description = 'Send one verification reminder in the final week before removal.';

    public function handle(AccountVerification $verification): int
    {
        if (!config('services.email_verification.enabled', false)) return self::SUCCESS;
        $sent = 0;
        User::whereNull('email_verified_at')->whereNull('verification_reminded_at')
            ->where('verification_due_at', '>', now())->where('verification_due_at', '<=', now()->addDays(7))
            ->chunkById(100, function ($users) use ($verification, &$sent) {
                foreach ($users as $user) {
                    if ($verification->send($user)) {
                        User::whereKey($user->id)->where('email_index', $user->email_index)->whereNull('email_verified_at')
                            ->update(['verification_reminded_at' => now()]);
                        $sent++;
                    }
                }
            });
        $this->info("Verification reminders submitted: {$sent}.");
        return self::SUCCESS;
    }
}
