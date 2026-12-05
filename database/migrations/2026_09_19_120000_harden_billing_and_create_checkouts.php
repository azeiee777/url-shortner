<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class HardenBillingAndCreateCheckouts extends Migration
{
    public function up()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('billing_interval')->nullable();
            $table->string('provider_product_id')->nullable();
            $table->boolean('cancel_at_period_end')->default(false);
            $table->timestamp('last_event_at', 6)->nullable();
        });
        Schema::table('payment_webhook_events', function (Blueprint $table) {
            $table->string('processing_result')->nullable();
        });
        Schema::create('billing_checkouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('token', 64)->unique();
            $table->string('plan');
            $table->string('billing_interval');
            $table->string('provider_product_id');
            $table->string('provider_session_id')->nullable()->unique();
            $table->string('provider_subscription_id')->nullable()->unique();
            $table->text('checkout_url')->nullable();
            $table->timestamp('expires_at');
            $table->timestamps();
            $table->index(['user_id', 'expires_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('billing_checkouts');
        Schema::table('payment_webhook_events', function (Blueprint $table) {
            $table->dropColumn('processing_result');
        });
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn(['billing_interval', 'provider_product_id', 'cancel_at_period_end', 'last_event_at']);
        });
    }
}
