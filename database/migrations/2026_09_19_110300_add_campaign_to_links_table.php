<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCampaignToLinksTable extends Migration
{
    public function up()
    {
        Schema::table('links', function (Blueprint $table) {
            $table->string('campaign', 80)->nullable();
            $table->index(['user_id', 'campaign']);
        });
    }

    public function down()
    {
        Schema::table('links', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'campaign']);
            $table->dropColumn('campaign');
        });
    }
}
