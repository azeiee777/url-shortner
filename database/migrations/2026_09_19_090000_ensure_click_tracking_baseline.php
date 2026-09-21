<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnsureClickTrackingBaseline extends Migration
{
    public function up()
    {
        // Older installations created these manually. Preserve those tables;
        // also make an empty database reproducible from the migration history.
        if (!Schema::hasTable('link_clicks')) {
            Schema::create('link_clicks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('link_id')->constrained('links')->cascadeOnDelete();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->text('referrer')->nullable();
                $table->string('country')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->index(['link_id', 'created_at']);
            });
        }
        if (!Schema::hasColumn('links', 'click_count')) {
            Schema::table('links', function (Blueprint $table) {
                $table->unsignedBigInteger('click_count')->default(0);
            });
        }
    }

    public function down()
    {
        // Intentionally non-destructive: the baseline may predate migrations.
    }
}
