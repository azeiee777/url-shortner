<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Collection;

class SecurityAlertDigest extends Mailable
{
    public function __construct(public Collection $alerts)
    {
    }

    public function build()
    {
        $count = $this->alerts->count();

        return $this->from(config('account_security.sender'), 'TinyUrls')
            ->subject($count === 1 ? 'TinyUrls: 1 suspicious link needs review' : "TinyUrls: {$count} suspicious links need review")
            ->text('mail.security-alerts');
    }
}
