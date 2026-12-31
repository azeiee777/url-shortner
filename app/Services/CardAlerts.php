<?php

namespace App\Services;

use App\Mail\CardReplyEmail;
use App\Models\GreetingCard;
use App\Models\GreetingCardReply;
use App\Support\Pii;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

/** Emails whoever made a card when somebody answers it, after the page has been delivered so the reader never waits. */
class CardAlerts
{
    public function later(GreetingCardReply $reply): void
    {
        $id = $reply->id;
        // Cleared as it runs, so a server that keeps the app in memory cannot send it twice.
        app()->terminating(function () use (&$id) {
            [$now, $id] = [$id, null];
            if ($now) {
                $this->send($now);
            }
        });
    }

    public function send(int $replyId): bool
    {
        $reply = GreetingCardReply::find($replyId);
        $card = $reply ? GreetingCard::live()->find($reply->greeting_card_id) : null;
        $address = $card ? self::address($card) : null;
        if (!$address) {
            return false;
        }
        // Watching the page right now: they have seen it already.
        if (Cache::has(self::watching($card))) {
            return false;
        }
        // The shared mailbox also carries sign-up codes, which must always get through.
        $limits = ['card-mail:site' => [config('cards.alerts.site_per_day'), 86400], 'card-mail:to:' . Pii::email($address) => [config('cards.alerts.address_per_day'), 86400], 'card-mail:card:' . $card->id => [config('cards.alerts.card_per_hour'), 3600]];
        foreach ($limits as $key => [$most]) {
            if (RateLimiter::tooManyAttempts($key, $most)) {
                if ($key === 'card-mail:site') {
                    Log::warning('Card alerts paused: daily limit reached');
                }

                return false;
            }
        }
        foreach ($limits as $key => [, $seconds]) {
            RateLimiter::hit($key, $seconds);
        }
        try {
            Mail::to($address)->send(new CardReplyEmail($card, $reply));
            GreetingCardReply::withoutTimestamps(fn () => $reply->forceFill(['alerted_at' => now()])->save());

            return true;
        } catch (\Throwable $exception) {
            // Mail errors can contain the address, so only the type is recorded.
            Log::error('Card alert failed', ['exception' => $exception::class]);

            return false;
        }
    }

    /** Set while the sender has the card's page open. */
    public static function watching(GreetingCard $card): string
    {
        return 'card-watched:' . $card->id;
    }

    /** Where alerts for this card go, or null when nobody asked for them. */
    public static function address(GreetingCard $card): ?string
    {
        if ($card->alerts_off) {
            return null;
        }

        return $card->alert_email ?: ($card->user && $card->user->hasVerifiedEmail() ? $card->user->email : null);
    }
}
