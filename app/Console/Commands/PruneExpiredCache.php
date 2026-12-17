<?php

namespace App\Console\Commands;

use FilesystemIterator;
use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Laravel's file cache only removes an expired entry when the same key is read again. Rate limits
 * are keyed by visitor, so most are never read again and slowly use up the host's file limit.
 */
class PruneExpiredCache extends Command
{
    protected $signature = 'cache:prune-expired';

    protected $description = 'Delete expired entries left behind by the file cache';

    public function handle(): int
    {
        $store = config('cache.stores.'.config('cache.default'));
        if (($store['driver'] ?? null) !== 'file' || !is_dir($store['path'] ?? '')) {
            $this->info('The file cache is not in use.');
            return self::SUCCESS;
        }

        $files = $folders = 0;
        $entries = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($store['path'], FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($entries as $entry) {
            if ($entry->isLink()) {
                continue;
            }
            if ($entry->isDir()) {
                // Recently used folders stay, so a request cannot lose one while writing to it.
                if (@filemtime($entry->getPathname()) < time() - 3600 && @rmdir($entry->getPathname())) {
                    $folders++;
                }
                continue;
            }
            // Cache files are named with a SHA-1 and start with a ten-digit expiry time.
            if (!preg_match('/\A[a-f0-9]{40}\z/', $entry->getFilename())) {
                continue;
            }
            $expires = @file_get_contents($entry->getPathname(), false, null, 0, 10);
            if (is_string($expires) && preg_match('/\A\d{10}\z/', $expires) && (int) $expires < time() && @unlink($entry->getPathname())) {
                $files++;
            }
        }
        $this->info("Removed $files expired entries and $folders empty folders.");

        return self::SUCCESS;
    }
}
