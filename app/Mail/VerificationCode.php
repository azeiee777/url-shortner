<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class VerificationCode extends Mailable
{
    public function __construct(public string $code) {}

    public function build()
    {
        return $this->from(config('account_security.sender'), 'Zehn Technology')
            ->subject('Your TinyUrls verification code')
            ->text('mail.verification-code');
    }
}
