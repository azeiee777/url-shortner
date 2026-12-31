<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Remembers who has had the welcome email. */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->timestamp('welcomed_at')->nullable());

        // Members who joined before this existed must not be "welcomed" when they next confirm an address.
        // The old date keeps them out of the count of recent welcomes.
        DB::table('users')->whereNotNull('email_verified_at')->update(['welcomed_at' => '2026-01-01 00:00:00']);
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('welcomed_at'));
    }
};
