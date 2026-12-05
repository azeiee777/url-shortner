<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('email_verification_codes', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->primary();
            $table->string('email', 255);
            $table->string('code_hash');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('expires_at');
        });
        Schema::create('security_events', function (Blueprint $table) {
            $table->bigIncrements('id');
            // No cascading deletes: account/link removal must not erase evidence.
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedBigInteger('link_id')->nullable()->index();
            $table->string('event', 60)->index();
            $table->string('ip_address', 45)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('user_agent', 512)->nullable();
            $table->string('route', 120)->nullable();
            $table->unsignedSmallInteger('response_status')->nullable();
            $table->timestamp('created_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_verification_codes');
        Schema::dropIfExists('security_events');
    }
};
