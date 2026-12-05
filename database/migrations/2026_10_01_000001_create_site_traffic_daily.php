<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('site_traffic_daily')) {
            Schema::create('site_traffic_daily', function (Blueprint $table) {
                $table->id();
                $table->date('day');
                $table->string('page', 64);
                $table->string('source', 16);
                $table->unsignedBigInteger('pageviews')->default(0);
                $table->unsignedBigInteger('visitors')->default(0);
                $table->unique(['day', 'page', 'source'], 'site_traffic_bucket');
            });
        }
    }
    public function down(): void { Schema::dropIfExists('site_traffic_daily'); }
};
