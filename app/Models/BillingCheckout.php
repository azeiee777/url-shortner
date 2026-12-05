<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillingCheckout extends Model
{
    protected $fillable = [
        'user_id', 'token', 'plan', 'billing_interval', 'provider_product_id',
        'provider_session_id', 'provider_subscription_id', 'checkout_url', 'expires_at',
    ];

    protected $hidden = ['token', 'checkout_url'];

    protected $casts = ['expires_at' => 'datetime'];
}
