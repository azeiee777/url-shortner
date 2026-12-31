<?php

namespace App\Models;

use App\Casts\EncryptedString;
use Illuminate\Database\Eloquent\Model;

class GreetingCardReply extends Model
{
    public const REACTIONS = ['love' => '❤️', 'joy' => '🥰', 'laugh' => '😂', 'tears' => '🥹', 'party' => '🎉'];

    protected $fillable = ['greeting_card_id', 'visitor', 'reaction', 'note'];

    protected $casts = ['note' => EncryptedString::class];

    public function emoji(): string
    {
        return self::REACTIONS[$this->reaction] ?? '❤️';
    }
}
