<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->string('key', 64)->primary();
            $table->json('value');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('security_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('type', 40);
            $table->string('severity', 10);
            $table->unsignedSmallInteger('score')->default(0);
            $table->string('status', 12)->default('open');
            $table->unsignedBigInteger('link_id')->nullable()->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('host')->nullable();
            $table->string('summary', 300);
            $table->json('reasons');
            $table->unsignedInteger('occurrences')->default(1);
            $table->timestamp('last_seen_at');
            $table->timestamp('notified_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->unsignedBigInteger('resolved_by')->nullable();
            $table->string('resolution', 300)->nullable();
            $table->timestamps();
            $table->index(['status', 'severity', 'last_seen_at']);
        });

        Schema::create('link_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('link_id')->index();
            $table->string('reason', 20);
            $table->string('details', 500)->nullable();
            $table->char('ip_index', 64)->nullable();
            $table->timestamp('created_at');
            $table->unique(['link_id', 'ip_index']);
        });

        Schema::table('links', function (Blueprint $table) {
            // 255 characters rejected many ordinary shopping, map and campaign URLs.
            $table->text('url')->change();
        });
        Schema::table('links', function (Blueprint $table) {
            $table->boolean('trial')->default(false);
            $table->timestamp('blocked_at')->nullable();
            $table->string('blocked_reason', 300)->nullable();
            $table->unsignedSmallInteger('risk_score')->default(0);
            $table->timestamp('risk_scanned_at')->nullable()->index();
            $table->index('created_at');
            $table->index(['user_id', 'created_at']);
        });
        Schema::table('qr_codes', fn (Blueprint $table) => $table->unsignedBigInteger('link_id')->nullable()->index());
        Schema::table('celebrations', fn (Blueprint $table) => $table->unsignedBigInteger('user_id')->nullable()->index());

        // Reporting queries scan these tables by date; older installs may lack the first index.
        if (!Schema::hasIndex('link_clicks', ['link_id', 'created_at'])) {
            Schema::table('link_clicks', fn (Blueprint $table) => $table->index(['link_id', 'created_at']));
        }
        Schema::table('link_clicks', fn (Blueprint $table) => $table->index('created_at'));
        Schema::table('security_events', fn (Blueprint $table) => $table->index(['link_id', 'event', 'created_at']));
    }

    public function down(): void
    {
        // links.url stays widened: shrinking it would truncate longer destinations.
        Schema::table('security_events', fn (Blueprint $table) => $table->dropIndex(['link_id', 'event', 'created_at']));
        Schema::table('link_clicks', fn (Blueprint $table) => $table->dropIndex(['created_at']));
        Schema::table('celebrations', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropColumn('user_id');
        });
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->dropIndex(['link_id']);
            $table->dropColumn('link_id');
        });
        Schema::table('links', function (Blueprint $table) {
            $table->dropIndex(['risk_scanned_at']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['user_id', 'created_at']);
            $table->dropColumn(['trial', 'blocked_at', 'blocked_reason', 'risk_score', 'risk_scanned_at']);
        });
        Schema::dropIfExists('link_reports');
        Schema::dropIfExists('security_alerts');
        Schema::dropIfExists('site_settings');
    }
};
