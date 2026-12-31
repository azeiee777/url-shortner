<?php

namespace App\Models;

use App\Casts\EncryptedString;
use Illuminate\Database\Eloquent\Model;

class GreetingCardReply extends Model
{
    public const REACTIONS = ['love' => '❤️', 'joy' => '🥰', 'laugh' => '😂', 'tears' => '🥹', 'party' => '🎉'];

    protected $fillable = ['greeting_card_id', 'visitor', 'reaction', 'note'];

    protected $casts = ['note' => EncryptedString::class, 'alerted_at' => 'datetime'];

    /** What the reaction means, for people who cannot see the picture. */
    public function said(): string
    {
        return ['love' => 'their love', 'joy' => 'a happy smile', 'laugh' => 'a laugh', 'tears' => 'happy tears', 'party' => 'a cheer'][$this->reaction] ?? 'their love';
    }

    public function emoji(): string
    {
        return self::REACTIONS[$this->reaction] ?? '❤️';
    }
}
