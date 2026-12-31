@if(config('services.email_verification.enabled', false) && auth()->check() && !auth()->user()->hasVerifiedEmail())
<aside class="verification-reminder" aria-label="Email verification reminder">
    <x-icon name="mail"/>
    <div><strong>Please verify your email</strong>@if(auth()->user()->verification_due_at) by {{ auth()->user()->verification_due_at->copy()->timezone('Asia/Kolkata')->format('j M Y, H:i') }} IST @endif to keep your account.</div>
    <a href="{{ route('verification.notice') }}">Verify or change email</a>
</aside>
@endif
