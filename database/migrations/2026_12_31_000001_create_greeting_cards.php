<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('greeting_cards', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 10)->unique();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('occasion', 20);
            // Names and words are encrypted, so these hold ciphertext rather than what people typed.
            $table->text('to_name');
            $table->text('from_name');
            $table->text('headline');
            $table->text('message');
            $table->string('sky', 12)->nullable();
            $table->string('scene', 20);
            $table->string('music', 20);
            $table->string('lettering', 20);
            $table->string('photo_path')->nullable();
            $table->string('voice_path')->nullable();
            $table->unsignedSmallInteger('voice_seconds')->nullable();
            $table->timestamp('opens_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->unsignedInteger('opens')->default(0);
            $table->timestamp('first_opened_at')->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('created_at');
        });

        Schema::create('greeting_card_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('greeting_card_id')->constrained()->cascadeOnDelete();
            $table->char('visitor', 64);
            $table->string('reaction', 12);
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['greeting_card_id', 'visitor']);
        });

        Schema::create('greeting_card_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('greeting_card_id')->constrained()->cascadeOnDelete();
            $table->string('reason', 20);
            $table->string('details', 500)->nullable();
            $table->char('ip_index', 64)->nullable();
            $table->timestamp('created_at');
            $table->unique(['greeting_card_id', 'ip_index']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('greeting_card_reports');
        Schema::dropIfExists('greeting_card_replies');
        Schema::dropIfExists('greeting_cards');
    }
};
