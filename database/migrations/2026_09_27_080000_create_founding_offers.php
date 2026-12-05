<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('founding_offers')) {
            Schema::create('founding_offers', function (Blueprint $table) {
                $table->string('billing_interval', 16)->primary();
                $table->unsignedInteger('capacity');
                $table->timestamps();
            });
        }
        foreach (['monthly' => 100, 'lifetime' => 50] as $interval => $capacity) {
            DB::table('founding_offers')->insertOrIgnore([
                'billing_interval' => $interval, 'capacity' => $capacity,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        // Explicit short index names also allow a safe retry after a partial
        // MySQL DDL failure, without dropping the newly created tables.
        if (!Schema::hasTable('founding_offer_purchases')) {
            Schema::create('founding_offer_purchases', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('billing_interval', 16);
                $table->string('provider_customer_id');
                $table->string('provider_transaction_id');
                $table->timestamp('purchased_at');
                $table->timestamps();
            });
        }
        if (!Schema::hasIndex('founding_offer_purchases', 'fo_purchase_txn_unique')) {
            Schema::table('founding_offer_purchases', fn (Blueprint $table) => $table->unique('provider_transaction_id', 'fo_purchase_txn_unique'));
        }
        if (!Schema::hasIndex('founding_offer_purchases', 'fo_purchase_customer_unique')) {
            Schema::table('founding_offer_purchases', fn (Blueprint $table) => $table->unique(['billing_interval', 'provider_customer_id'], 'fo_purchase_customer_unique'));
        }
        if (!Schema::hasIndex('founding_offer_purchases', 'fo_purchase_user_unique')) {
            Schema::table('founding_offer_purchases', fn (Blueprint $table) => $table->unique(['billing_interval', 'user_id'], 'fo_purchase_user_unique'));
        }

        // Backfill only verified purchases of the current founding-price products.
        // Complimentary access, pending payments and older differently priced
        // products never consume a paid founding spot.
        foreach (['monthly', 'lifetime'] as $interval) {
            $productId = config("services.dodo.pro_{$interval}_product_id");
            if (!$productId) {
                continue;
            }
            $query = DB::table('subscriptions')->where('provider', 'dodo')
                ->where('billing_interval', $interval)->where('provider_product_id', $productId)
                ->whereNotNull('provider_customer_id')->whereNotNull('provider_subscription_id')
                ->whereIn('status', $interval === 'monthly'
                    ? ['active', 'cancelled', 'on_hold', 'paused', 'past_due', 'expired']
                    : ['active', 'expired']);
            if ($interval === 'monthly') {
                $query->whereNotNull('current_period_ends_at');
            }
            $query->orderBy('id')->chunkById(100, function ($subscriptions) use ($interval) {
                foreach ($subscriptions as $subscription) {
                    DB::table('founding_offer_purchases')->insertOrIgnore([
                        'user_id' => $subscription->user_id,
                        'billing_interval' => $interval,
                        'provider_customer_id' => $subscription->provider_customer_id,
                        'provider_transaction_id' => $subscription->provider_subscription_id,
                        'purchased_at' => $subscription->created_at ?? now(),
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('founding_offer_purchases');
        Schema::dropIfExists('founding_offers');
    }
};
