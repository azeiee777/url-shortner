<?php

return [
    'enabled' => env('GMAIL_CONNECTION_ENABLED', false),
    'owner_id' => (int) env('GMAIL_CONNECTION_OWNER_ID', 0),
    'sender' => env('GMAIL_SENDER_ADDRESS', 'zehntechnology@gmail.com'),
    'client_file' => env('GMAIL_CLIENT_FILE', storage_path('app/private/gmail/client.json')),
    'token_file' => env('GMAIL_TOKEN_FILE', storage_path('app/private/gmail/token.enc')),
    'redirect_uri' => rtrim(env('APP_URL', 'http://localhost'), '/').'/admin/mail/google/callback',
];
