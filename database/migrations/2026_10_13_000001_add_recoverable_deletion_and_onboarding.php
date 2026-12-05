<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach (['links', 'qr_codes', 'unsafe_urls', 'celebrations'] as $name) {
            if (!Schema::hasColumn($name, 'deleted_at')) {
                Schema::table($name, function (Blueprint $table) { $table->softDeletes(); });
            }
        }
        if (!Schema::hasColumn('users', 'onboarding_completed_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('onboarding_completed_at')->nullable();
            });
        }
        if (!Schema::hasTable('record_deletion_events')) Schema::create('record_deletion_events', function (Blueprint $table) {
            $table->id();
            $table->string('record_type', 40);
            $table->unsignedBigInteger('record_id');
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('action', 20);
            $table->string('reason', 500)->nullable();
            $table->timestamp('created_at');
            $table->index(['record_type', 'record_id']);
        });
    }

    public function down(): void
    {
        throw new RuntimeException('Recoverable deletion requires an explicit data-preserving rollback.');
    }
};
