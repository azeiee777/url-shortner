<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('security_events', fn (Blueprint $table) => $table->text('destination_url')->nullable());
        Schema::table('link_clicks', function (Blueprint $table) { $table->unsignedBigInteger('viewer_user_id')->nullable(); $table->text('destination_url')->nullable(); });
    }
    public function down(): void
    {
        Schema::table('link_clicks', fn (Blueprint $table) => $table->dropColumn(['viewer_user_id','destination_url']));
        Schema::table('security_events', fn (Blueprint $table) => $table->dropColumn('destination_url'));
    }
};
