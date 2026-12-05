<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'provider', 'provider_customer_id', 'provider_subscription_id',
        'plan', 'status', 'current_period_ends_at', 'cancelled_at',
        'billing_interval', 'provider_product_id', 'cancel_at_period_end', 'last_event_at',
    ];

    protected $casts = [
        'current_period_ends_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'cancel_at_period_end' => 'boolean',
        'last_event_at' => 'datetime',
    ];

    protected $dateFormat = 'Y-m-d H:i:s.u';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['active', 'cancelled'], true)
            && (($this->billing_interval === 'lifetime' && $this->current_period_ends_at === null)
                || ($this->current_period_ends_at && $this->current_period_ends_at->isFuture()));
    }
}
