<?php

return [
    // Activate together only after migration and a real SMTP delivery test.
    'enforce_verified' => env('ACCOUNT_REQUIRE_VERIFIED', false),
    'otp_enabled' => env('EMAIL_VERIFICATION_OTP', false),
    'audit_enabled' => env('SECURITY_AUDIT_ENABLED', false),
    'link_audit_enabled' => env('LINK_SECURITY_AUDIT_ENABLED', true),
    'otp_mailer' => env('EMAIL_VERIFICATION_MAILER', 'smtp'),
    'sender' => 'zehntechnology@gmail.com',
];
