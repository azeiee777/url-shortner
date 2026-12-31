<?php

namespace App\Mail;

use App\Models\GreetingCard;
use App\Models\GreetingCardReply;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\URL;

/** Tells whoever made a card that somebody answered it. */
class CardReplyEmail extends Mailable
{
    public function __construct(public GreetingCard $card, public GreetingCardReply $reply)
    {
    }

    public function build()
    {
        $site = rtrim(config('app.url'), '/');
        // Signed for the path alone, then joined to the configured address, never the Host header of the request being answered.
        $signed = fn (string $route) => $site . URL::signedRoute($route, $this->card->slug, null, false);
        // An address typed on a card page is not proven to belong to the person who typed it, so a stranger's words are not sent to it.
        $member = !$this->card->alert_email;

        return $this->from(config('account_security.sender'), 'TinyUrls')
            ->subject($this->reply->emoji() . ' Someone answered your card for ' . $this->card->to_name)
            ->view('mail.card-reply')->text('mail.card-reply-text')
            ->with([
                'to' => $this->card->to_name, 'emoji' => $this->reply->emoji(), 'said' => $this->reply->said(),
                'note' => $member ? $this->reply->note : null, 'hasNote' => (bool) $this->reply->note,
                'opens' => $this->card->opens, 'look' => $this->card->look(),
                'url' => $signed('cards.answers'), 'stop' => $signed('cards.answers') . '#alerts', 'site' => $site,
            ]);
    }
}
