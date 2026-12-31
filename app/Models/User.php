<?php

namespace App\Models;

use App\Casts\EncryptedString;
use App\Support\Pii;
use App\Support\PiiBackfill;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Schema;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, \App\Models\Concerns\RecoverableDeletion;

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
    protected $hidden = ['password', 'remember_token', 'email_index'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'name'              => EncryptedString::class,
        'email'             => EncryptedString::class,
        'email_verified_at' => 'datetime',
        'verification_due_at' => 'datetime',
        'verification_reminded_at' => 'datetime',
        'welcomed_at'       => 'datetime',
        'is_admin'          => 'boolean',
        'is_banned'         => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (!$user->email_verified_at && !$user->verification_due_at) {
                $user->verification_due_at = now()->addMonthNoOverflow();
            }
        });
        // Name and email are encrypted, so lookups rely on keyed indexes kept in step here.
        static::saving(function (User $user) {
            if ($user->isDirty('email') || !$user->email_index) {
                $user->email_index = Pii::email($user->email);
            }
        });
        static::saved(function (User $user) {
            if ($user->wasRecentlyCreated || $user->wasChanged(['name', 'email'])) {
                PiiBackfill::syncSearchTokens($user->id, $user->name, $user->email);
            }
        });
    }

    public function scopeWhereEmailIs($query, string $email)
    {
        return $query->where($this->qualifyColumn('email_index'), Pii::email($email));
    }

    /** Matches accounts whose name words or email parts start with every search word. */
    public function scopeMatching($query, string $search)
    {
        $tokens = Pii::queryTokens($search);
        if ($tokens === []) {
            return $query->whereRaw('1 = 0');
        }
        foreach ($tokens as $token) {
            $query->whereIn($this->qualifyColumn('id'), fn ($sub) => $sub->select('user_id')->from('user_search_tokens')->where('token', $token));
        }

        return $query;
    }

    /** Keeps readable addresses out of the password_resets table. Mail still goes to $this->email. */
    public function getEmailForPasswordReset()
    {
        return Pii::email($this->email);
    }

    public function firstName(): string
    {
        return explode(' ', trim((string) $this->name))[0] ?: 'there';
    }

    public function initial(): string
    {
        return mb_strtoupper(mb_substr(trim((string) $this->name), 0, 1)) ?: 'T';
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new \App\Notifications\VerifyAccountEmail());
    }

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
            ->where(function ($query) {
                $query->where('current_period_ends_at', '>', now())
                    ->orWhere(function ($lifetime) {
                        $lifetime->where('billing_interval', 'lifetime')
                            ->whereNull('current_period_ends_at');
                    });
            })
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
        if (!$this->exists || !self::billingReady()) {
            return 'free';
        }
        $subscription = $this->activeSubscription()->first();
        if (!$subscription || !$subscription->isActive()) {
            return 'free';
        }
        $plan = config('plans.legacy.' . $subscription->plan, $subscription->plan);

        return array_key_exists($plan, config('plans.tiers', [])) ? $plan : 'free';
    }

    /** Schema lookups are slow on MySQL and this runs several times per page. */
    private static function billingReady(): bool
    {
        static $ready = false;

        return $ready = $ready || Schema::hasTable('subscriptions');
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
