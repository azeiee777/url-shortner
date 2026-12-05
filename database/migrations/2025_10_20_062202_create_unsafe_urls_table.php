<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUnsafeUrlsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('unsafe_urls', function (Blueprint $table) {
            $table->id();

            // URL data
            $table->text('url'); // can be long
            $table->string('reason', 255)->nullable();
            $table->string('source', 50)->default('google'); // google, ipqs, custom, etc.
            $table->string('status', 50)->default('blocked'); // future-proof for moderation

            // Additional auditing info (optional but good for tracking)
            $table->string('ip_address', 45)->nullable(); // supports IPv4 + IPv6
            $table->string('user_agent')->nullable();

            // Foreign key relation to users (nullable for guests)
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->timestamps();
            // Add foreign key constraint for referential integrity
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null')->onUpdate('cascade');

            // TEXT cannot be a full unique index in MySQL. Repeated safety
            // events are valid audit records; index the moderation filters.
            // Existing installations do not rerun this historical migration.
            $table->index(['source', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unsafe_urls');
    }
}
