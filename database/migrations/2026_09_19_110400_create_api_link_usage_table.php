<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApiLinkUsageTable extends Migration
{
    public function up()
    {
        Schema::create('api_link_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('month', 7);
            $table->unsignedInteger('created_count')->default(0);
            $table->timestamp('updated_at')->nullable();
            $table->unique(['user_id', 'month']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('api_link_usage');
    }
}
