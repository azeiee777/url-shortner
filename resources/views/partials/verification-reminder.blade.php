@if(config('services.email_verification.enabled', false) && auth()->check() && !auth()->user()->hasVerifiedEmail())
<aside class="verification-reminder" role="status" aria-label="Email verification reminder">
    <span class="verification-reminder-icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
    <div class="verification-reminder-copy">
        <strong>Please verify your email</strong>
        <p>Verify an email you can access
            @if(auth()->user()->verification_due_at)
                by {{ auth()->user()->verification_due_at->copy()->timezone('Asia/Kolkata')->format('j M Y, H:i') }} IST
            @endif
            to avoid account removal. Admin and billing-linked accounts require manual review.
        </p>
    </div>
    <a class="verification-reminder-action" href="{{ route('verification.notice') }}">Verify or change email <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
</aside>
@endif
