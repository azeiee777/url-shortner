<?php

use App\Support\PiiBackfill;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Widens personal-data columns for ciphertext and adds keyed indexes for lookups.
 *
 * Accounts are encrypted here because sign-in depends on the index. The larger visit
 * tables are encrypted by `php artisan pii:encrypt`, which is resumable and scheduled
 * nightly; the application reads both forms in the meantime.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->char('email_index', 64)->nullable();
        });
        Schema::table('users', fn (Blueprint $table) => $table->dropUnique(['email']));
        Schema::table('users', function (Blueprint $table) {
            $table->text('name')->change();
            $table->text('email')->change();
        });
        Schema::create('user_search_tokens', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->char('token', 32);
            $table->primary(['user_id', 'token']);
            $table->index('token');
        });

        foreach (['link_clicks', 'security_events'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->text('ip_address')->nullable()->change());
            Schema::table($name, function (Blueprint $table) {
                $table->char('ip_index', 64)->nullable();
                $table->index('ip_index');
            });
        }
        Schema::table('unsafe_urls', fn (Blueprint $table) => $table->text('ip_address')->nullable()->change());

        PiiBackfill::encryptUsers();
        Schema::table('users', fn (Blueprint $table) => $table->unique('email_index'));
    }

    public function down(): void
    {
        // Restore readable values first; otherwise an older release could not sign anyone in.
        PiiBackfill::decryptAll();

        Schema::table('users', fn (Blueprint $table) => $table->dropUnique(['email_index']));
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('email_index');
            $table->string('name')->change();
            $table->string('email')->change();
        });
        Schema::table('users', fn (Blueprint $table) => $table->unique('email'));
        Schema::dropIfExists('user_search_tokens');
        foreach (['link_clicks', 'security_events'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropIndex(['ip_index']));
            Schema::table($name, function (Blueprint $table) {
                $table->dropColumn('ip_index');
                $table->string('ip_address', 45)->nullable()->change();
            });
        }
        Schema::table('unsafe_urls', fn (Blueprint $table) => $table->string('ip_address', 45)->nullable()->change());
    }
};
