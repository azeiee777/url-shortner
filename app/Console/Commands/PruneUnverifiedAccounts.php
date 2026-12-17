<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PruneUnverifiedAccounts extends Command
{
    protected $signature = 'accounts:prune-unverified {--execute : Apply recoverable deletion; otherwise report counts only}';
    protected $description = 'Remove overdue unverified accounts without destroying links or billing records.';

    public function handle(): int
    {
        if (!config('services.email_verification.enabled', false)) {
            $this->info('Verification is disabled. No accounts changed.');
            return self::SUCCESS;
        }
        $execute = $this->option('execute');
        if ($execute && !config('services.email_verification.cleanup_enabled', false)) {
            $this->error('Cleanup is disabled. No accounts changed.');
            return self::FAILURE;
        }
        $removed = $protected = 0;
        User::whereNull('email_verified_at')->whereNotNull('verification_due_at')
            ->where('verification_due_at', '<=', now())->select('id')->chunkById(100, function ($users) use ($execute, &$removed, &$protected) {
                foreach ($users as $candidate) {
                    DB::transaction(function () use ($candidate, $execute, &$removed, &$protected) {
                        $user = User::whereKey($candidate->id)->lockForUpdate()->first();
                        if (!$user || $user->hasVerifiedEmail() || !$user->verification_due_at || $user->verification_due_at->isFuture()) return;
                        // Never orphan recurring charges, financial history or the
                        // only admin. These require an explicit billing-safe review.
                        if ($user->isAdmin() || $user->subscriptions()->exists()
                            || DB::table('billing_checkouts')->where('user_id', $user->id)->exists()
                            || DB::table('founding_offer_purchases')->where('user_id', $user->id)->exists()) {
                            $protected++;
                            return;
                        }
                        $removed++;
                        if (!$execute) return;
                        $user->tokens()->delete();
                        $user->remember_token = null;
                        $user->save();
                        $user->delete(); // Recoverable; links/QR ownership and stats remain.
                        DB::table(config('auth.passwords.users.table', 'password_resets'))->where('email', $user->getEmailForPasswordReset())->delete();
                    });
                }
            });
        $this->info(($execute ? 'Removed' : 'Eligible').": {$removed}; protected for manual review: {$protected}.");
        if ($execute) Log::info('Unverified account cleanup completed', ['removed' => $removed, 'protected' => $protected]);
        return self::SUCCESS;
    }
}
