<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyAccountEmail extends VerifyEmail
{
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Verify your email for TinyUrls')
            ->greeting('Welcome to TinyUrls')
            ->line('You can keep using your workspace. Confirm this email address before your account deadline to keep access and support account recovery.')
            ->action('Verify email address', $this->verificationUrl($notifiable))
            ->line('This secure link expires in 60 minutes. You can request a new link from the verification page.')
            ->line('Please verify by '.($notifiable->verification_due_at?->format('j M Y, H:i').' UTC').'. Unverified accounts are scheduled for removal after one month.')
            ->line('Used the wrong address? Sign in and choose another email on the verification page. Changing an unverified email does not extend the deadline.')
            ->line('If you did not create this account, you can ignore this email.');
    }
}
