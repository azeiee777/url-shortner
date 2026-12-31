<?php

namespace App\Models;

use App\Casts\EncryptedString;
use Illuminate\Database\Eloquent\Model;

class GreetingCard extends Model
{
    use \App\Models\Concerns\RecoverableDeletion;

    protected $fillable = ['slug', 'user_id', 'occasion', 'to_name', 'from_name', 'headline', 'message', 'sky', 'scene', 'music', 'lettering', 'colour',
        'photo_path', 'voice_path', 'voice_seconds', 'opens_at', 'expires_at', 'alert_email', 'alerts_off', 'replies_seen_at'];

    protected $casts = [
        'to_name' => EncryptedString::class,
        'from_name' => EncryptedString::class,
        'headline' => EncryptedString::class,
        'message' => EncryptedString::class,
        'alert_email' => EncryptedString::class,
        'alerts_off' => 'boolean',
        'replies_seen_at' => 'datetime',
        'opens_at' => 'datetime',
        'expires_at' => 'datetime',
        'first_opened_at' => 'datetime',
        'blocked_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function replies()
    {
        return $this->hasMany(GreetingCardReply::class)->latest('updated_at');
    }

    public function reports()
    {
        return $this->hasMany(GreetingCardReport::class)->latest('id');
    }

    /** Cards that may be opened: not removed by us, not past their date, and not from a suspended or closed account. */
    public function scopeLive($query)
    {
        return $query->whereNull('blocked_at')
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->where(fn ($query) => $query->whereNull('user_id')
                ->orWhereExists(fn ($owner) => $owner->selectRaw('1')->from('users')->whereColumn('users.id', 'greeting_cards.user_id')
                    ->where('is_banned', false)->whereNull('users.deleted_at')));
    }

    public function sealed(): bool
    {
        return $this->opens_at !== null && $this->opens_at->isFuture();
    }

    public function url(): string
    {
        return route('cards.show', $this->slug);
    }

    /** @return array<string, string|list<string>> The colours of the envelope, the paper and the name in the sky. */
    public function look(): array
    {
        return \App\Services\GreetingCards::look((string) $this->scene, $this->colour);
    }

    /** What the card player needs. Never send this for a sealed card. */
    public function toPlayer(): array
    {
        return [
            'to' => $this->to_name, 'from' => $this->from_name, 'headline' => $this->headline, 'message' => $this->message,
            'sky' => $this->sky, 'occasion' => $this->occasion, 'scene' => $this->scene, 'music' => $this->music, 'lettering' => $this->lettering, 'look' => $this->look(), 'art' => \App\Support\Asset::url("images/cards/{$this->scene}-tall.jpg"),
            'photo' => $this->photo_path ? route('cards.media', [$this->slug, 'photo']) . '?v=' . substr(md5($this->photo_path), 0, 8) : null,
            'voice' => $this->voice_path ? route('cards.media', [$this->slug, 'voice']) . '?v=' . substr(md5($this->voice_path), 0, 8) : null,
            'voiceSeconds' => $this->voice_seconds,
        ];
    }

    /** The message that travels with the link. */
    public function shareText(): string
    {
        return $this->to_name . ', I made you a card. ' . ($this->sealed() ? 'It is sealed for now and opens by itself when the time comes.' : 'It has music, so turn your sound on.');
    }
}
