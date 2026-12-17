<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** The lifetime launch price is now for the first 10 customers, and an offer can have an end date. */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('founding_offers', fn (Blueprint $table) => $table->timestamp('ends_at')->nullable());

        // Never shrink below places already sold.
        $sold = DB::table('founding_offer_purchases')->where('billing_interval', 'lifetime')->count();
        DB::table('founding_offers')->where('billing_interval', 'lifetime')->update(['capacity' => max(10, $sold), 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('founding_offers')->where('billing_interval', 'lifetime')->update(['capacity' => 50, 'updated_at' => now()]);
        Schema::table('founding_offers', fn (Blueprint $table) => $table->dropColumn('ends_at'));
    }
};
