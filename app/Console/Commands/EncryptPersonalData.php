<?php

namespace App\Console\Commands;

use App\Support\PiiBackfill;
use Illuminate\Console\Command;

class EncryptPersonalData extends Command
{
    protected $signature = 'pii:encrypt';
    protected $description = 'Encrypt any account or visitor details still stored in readable form (safe to re-run).';

    public function handle(): int
    {
        $users = PiiBackfill::encryptUsers();
        $visitors = PiiBackfill::encryptVisitorData();
        $this->info("Encrypted: {$users} accounts, {$visitors} visitor records. No personal data was printed.");

        return self::SUCCESS;
    }
}
