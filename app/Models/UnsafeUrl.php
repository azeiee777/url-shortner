<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UnsafeUrl extends Model
{
    use HasFactory, \App\Models\Concerns\RecoverableDeletion;

    protected $fillable = [
        'user_id',
        'url',
        'reason',
        'source',
        'status',
        'ip_address',
        'user_agent'
    ];

    protected $casts = ['ip_address' => \App\Casts\EncryptedString::class];

    public static function isUnblocked(string $url): bool
    {
        // SQL collations may ignore case; URL paths and query strings must not.
        return static::where('url', $url)->where('status', 'unblocked')->get(['url'])
            ->contains(fn ($attempt) => $attempt->url === $url);
    }

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
