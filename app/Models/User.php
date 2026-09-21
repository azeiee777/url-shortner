<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Schema;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['name', 'email', 'password'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = ['password', 'remember_token'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_admin'          => 'boolean',
        'is_banned'         => 'boolean',
    ];

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function isBanned(): bool
    {
        return (bool) $this->is_banned;
    }

    public function unsafeUrls()
    {
        return $this->hasMany(UnsafeUrl::class);
    }

    public function links()
    {
        return $this->hasMany(Link::class)->latest();
    }

    public function qrCodes()
    {
        return $this->hasMany(QrCode::class)->latest();
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class)->latest();
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->whereIn('status', ['active', 'cancelled'])
            ->where('current_period_ends_at', '>', now())
            ->latest('id');
    }

    public function isPro(): bool
    {
        return $this->plan() !== 'free';
    }

    public function plan(): string
    {
        // During a rolling deployment old users can still use the Free app before
        // the additive billing migration has been applied.
        if (!$this->exists || !Schema::hasTable('subscriptions')) {
            return 'free';
        }
        $subscription = $this->activeSubscription()->first();
        if (!$subscription || !$subscription->isActive()) {
            return 'free';
        }
        $plan = config('plans.legacy.' . $subscription->plan, $subscription->plan);

        return array_key_exists($plan, config('plans.tiers', [])) ? $plan : 'free';
    }

    public function hasFeature(string $feature): bool
    {
        return (bool) config('plans.tiers.' . $this->plan() . '.entitlements.' . $feature, false);
    }

    public function analyticsRetentionDays(): int
    {
        return (int) config('plans.tiers.' . $this->plan() . '.analytics_days', 30);
    }
}
