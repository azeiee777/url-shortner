<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    use HasFactory, \App\Models\Concerns\RecoverableDeletion;

    protected $fillable = ['url', 'shortened_url', 'user_id', 'expires_at', 'password_hash', 'campaign', 'direct', 'trial'];

    protected $hidden = ['password_hash'];

    protected $casts = ['expires_at' => 'datetime', 'direct' => 'boolean', 'trial' => 'boolean', 'blocked_at' => 'datetime', 'risk_scanned_at' => 'datetime'];

    public function host(): string
    {
        return preg_replace('/^www\./i', '', (string) parse_url($this->url, PHP_URL_HOST)) ?: 'link';
    }

    /** Disabled by an administrator, directly or by suspending the account that owns it. */
    public function isDisabled(): bool
    {
        return $this->blocked_at !== null || (bool) $this->user?->isBanned();
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
