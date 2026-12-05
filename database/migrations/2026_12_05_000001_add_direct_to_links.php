<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Opt-in: skip the destination preview for safe HTTPS links (Pro, via the API).
        Schema::table('links', fn (Blueprint $table) => $table->boolean('direct')->default(false));
    }
    public function down(): void
    {
        Schema::table('links', fn (Blueprint $table) => $table->dropColumn('direct'));
    }
};
