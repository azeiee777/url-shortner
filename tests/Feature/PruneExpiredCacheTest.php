<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PruneExpiredCacheTest extends TestCase
{
    private string $path;

    protected function setUp(): void
    {
        parent::setUp();
        $this->path = storage_path('framework/testing/cache-'.bin2hex(random_bytes(6)));
        File::ensureDirectoryExists($this->path);
        config(['cache.default' => 'pruned', 'cache.stores.pruned' => ['driver' => 'file', 'path' => $this->path]]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->path);
        parent::tearDown();
    }

    public function test_it_removes_only_expired_entries(): void
    {
        Cache::put('short', 'gone', 30);
        Cache::put('long', 'kept', 7200);
        Cache::forever('always', 'kept');
        File::put($this->path.'/.gitignore', '*');
        $this->assertCount(3, File::allFiles($this->path));

        // Age the first entry on disk: the command must trust the stored time, not the file's age.
        foreach (File::allFiles($this->path) as $file) {
            if (str_contains($file->getContents(), 'gone')) {
                File::put($file->getPathname(), (time() - 60).substr($file->getContents(), 10));
                touch($file->getPath(), time() - 7200);
                touch(dirname($file->getPath()), time() - 7200);
            }
        }
        $this->artisan('cache:prune-expired')->expectsOutputToContain('Removed 1 expired entries')->assertSuccessful();

        $this->assertNull(Cache::get('short'));
        $this->assertSame('kept', Cache::get('long'));
        $this->assertSame('kept', Cache::get('always'));
        $this->assertFileExists($this->path.'/.gitignore');
        $this->assertCount(2, File::allFiles($this->path));
    }

    public function test_it_leaves_other_cache_drivers_alone(): void
    {
        config(['cache.default' => 'array']);
        $this->artisan('cache:prune-expired')->expectsOutputToContain('not in use')->assertSuccessful();
    }
}
