<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddDetailedTrackingToLinkClicksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('link_clicks', function (Blueprint $table) {
            // These columns track detailed geographic and demographic data
            $table->string('city')->nullable()->after('country');
            $table->string('os')->nullable()->after('city');
            $table->string('browser')->nullable()->after('os');
            $table->string('device')->nullable()->after('browser'); // Desktop, Mobile, Tablet, Bot
        });
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE link_clicks MODIFY country VARCHAR(255) NULL');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('link_clicks', function (Blueprint $table) {
            $table->dropColumn(['city', 'os', 'browser', 'device']);
        });
        
        // Do not truncate existing country names during rollback.
    }
}
