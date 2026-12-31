<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('greeting_cards', function (Blueprint $table) {
            $table->string('colour', 20)->default('match');
            // Where to write when someone answers. Encrypted. Members use their account address when this is empty.
            $table->text('alert_email')->nullable();
            $table->boolean('alerts_off')->default(false);
            $table->timestamp('replies_seen_at')->nullable();
        });
        Schema::table('greeting_card_replies', function (Blueprint $table) {
            $table->timestamp('alerted_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('greeting_card_replies', fn (Blueprint $table) => $table->dropColumn('alerted_at'));
        Schema::table('greeting_cards', fn (Blueprint $table) => $table->dropColumn(['colour', 'alert_email', 'alerts_off', 'replies_seen_at']));
    }
};
