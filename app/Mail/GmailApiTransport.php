<?php

namespace App\Mail;

use App\Services\GmailConnection;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Email;
use Throwable;

class GmailApiTransport extends AbstractTransport
{
    public function __construct(private GmailConnection $connection) { parent::__construct(); }

    protected function doSend(SentMessage $message): void
    {
        try {
            $original = $message->getOriginalMessage();
            if (!$original instanceof Email || count($original->getFrom()) !== 1
                || strtolower($original->getFrom()[0]->getAddress()) !== strtolower(config('gmail.sender'))
                || strtolower($message->getEnvelope()->getSender()->getAddress()) !== strtolower(config('gmail.sender'))) {
                throw new TransportException('Google mail sender must match the connected mailbox.');
            }
            // Gmail delivers from MIME headers; preserve envelope-only Bcc recipients.
            $mime = clone $original;
            $visible = array_map(fn ($a) => strtolower($a->getAddress()), array_merge($mime->getTo(), $mime->getCc(), $mime->getBcc()));
            foreach ($message->getEnvelope()->getRecipients() as $recipient) {
                if (!in_array(strtolower($recipient->getAddress()), $visible, true)) { $mime->addBcc($recipient); }
            }
            // Symfony intentionally strips Bcc during serialization. Gmail's raw
            // API needs that header to deliver blind recipients (SMTP has an envelope).
            $raw = $mime->toString();
            if ($mime->getBcc()) {
                $raw = 'Bcc: '.implode(', ', array_map(fn ($a) => $a->toString(), $mime->getBcc()))."\r\n".$raw;
            }
            $response = Http::withToken($this->connection->accessToken())->connectTimeout(5)->timeout(20)
                ->post('https://gmail.googleapis.com/gmail/v1/users/me/messages/send', [
                    'raw' => rtrim(strtr(base64_encode($raw), '+/', '-_'), '='),
                ]);
            // No automatic retry: ambiguous network failures must not duplicate emails.
            if (!$response->successful() || !$response->json('id')) {
                throw new TransportException('Google mail rejected delivery.');
            }
        } catch (Throwable) {
            throw new TransportException('Email could not be submitted to Google. Please retry later.');
        }
    }

    public function __toString(): string { return 'gmail-api'; }
}
