@extends('layouts.master')
@section('title', 'Link controls — TinyUrls')
@section('robots', 'noindex, nofollow')
@section('styles')
@include('dashboard.partials.link-tools-style')
@endsection
@section('content')
@php($canEdit = auth()->user()->hasFeature('link_controls'))
<section class="tools-page"><div class="container"><div class="tools-wrap">
    <a class="tools-back" href="{{ route('dashboard') }}"><i class="fas fa-arrow-left" aria-hidden="true"></i> Back to your workspace</a>
    <div class="tools-hero"><span class="tools-eyebrow">Your link / Controls</span><h1>Keep the link. Change what happens next.</h1><p>Update your destination, measure your campaign, or control who gets access. Your short URL and the QR codes pointing to it stay the same.</p><span class="tools-link-badge">{{ url($link->shortened_url) }}</span></div>
    @if($errors->any())<div class="alert alert-danger" role="alert"><strong>Your changes have not been saved.</strong> {{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('dashboard.link.update', $link->id) }}">@csrf @method('PUT')
    @if($canEdit)
        <div class="tools-panel"><h2><i class="fas fa-arrow-up-right-from-square me-2 text-muted" aria-hidden="true"></i> Destination</h2><p class="tools-description">Fix a broken destination or switch a campaign landing page without sharing a new link.</p><label class="tools-label" for="destination">Destination URL</label><input class="tools-input" id="destination" name="url" type="url" maxlength="255" value="{{ old('url', $link->url) }}" required @error('url') aria-invalid="true" @enderror><p class="tools-help">HTTP or HTTPS, up to 255 characters including campaign parameters. Every change passes our destination safety checks.</p></div>
        @if(auth()->user()->hasFeature('utm_builder'))
        <div class="tools-panel"><h2><i class="fas fa-chart-line me-2 text-muted" aria-hidden="true"></i> Campaign URL builder</h2><p class="tools-description">Add UTM parameters so your website analytics can identify where a visit came from. Existing non-UTM parameters and URL fragments are preserved. Avoid adding UTMs to signed URLs, whose signatures may depend on the full query.</p><div class="tools-grid">
            @foreach(['utm_source' => ['Source', 'instagram, newsletter, partner'], 'utm_medium' => ['Medium', 'social, email, referral'], 'utm_campaign' => ['Campaign name', 'summer-launch'], 'utm_term' => ['Term', 'Optional keyword'], 'utm_content' => ['Content', 'Optional variation, e.g. blue-button']] as $field => $details)
            <div><label class="tools-label" for="{{ $field }}">{{ $details[0] }}</label><input class="tools-input" id="{{ $field }}" name="{{ $field }}" maxlength="100" placeholder="{{ $details[1] }}" value="{{ old($field, $utm[$field] ?? '') }}"></div>
            @endforeach
        </div><p class="tools-help mt-3 mb-0">Leave a UTM field blank to remove that parameter. These tags are read by analytics on your destination website.</p></div>
        @endif
        <div class="tools-panel"><h2><i class="fas fa-shield-alt me-2 text-muted" aria-hidden="true"></i> Access and availability</h2><p class="tools-description">Share a private resource or give a time-sensitive offer a clear end date.</p><div class="tools-grid"><div><label class="tools-label" for="expires_at">Expiry <span class="text-muted fw-normal">optional</span></label><input class="tools-input" id="expires_at" name="expires_at" type="datetime-local" value="{{ old('expires_at', $link->expires_at ? $link->expires_at->format('Y-m-d\TH:i') : '') }}"><p class="tools-help">Timezone: {{ config('app.timezone', 'UTC') }}. Leave blank to keep your link active indefinitely.</p></div><div><label class="tools-label" for="link-password">{{ $link->password_hash ? 'Replace password' : 'Set a password' }} <span class="text-muted fw-normal">optional</span></label><input class="tools-input" id="link-password" name="password" type="password" minlength="8" maxlength="100" autocomplete="new-password" placeholder="At least 8 characters"><p class="tools-help">{{ $link->password_hash ? 'Leave blank to keep your existing password. Changing it asks all visitors to unlock again.' : 'Visitors will need this password before they can continue.' }}</p></div></div>
        @if($link->password_hash)<div class="mt-3"><label class="tools-checkbox-label"><input class="tools-checkbox" type="checkbox" name="remove_password" value="1" {{ old('remove_password') ? 'checked' : '' }}>Remove the current password</label></div>@endif</div>
        @if(auth()->user()->hasFeature('campaigns'))<div class="tools-panel"><h2><i class="fas fa-folder-open me-2 text-muted" aria-hidden="true"></i> Organize your links</h2><p class="tools-description">A private label helps you find related links in your workspace. This does not change your destination URL.</p><label class="tools-label" for="campaign">Campaign label</label><input class="tools-input" id="campaign" name="campaign" maxlength="80" value="{{ old('campaign', $link->campaign) }}" placeholder="e.g. Product launch"></div>@endif
        <div class="tools-note mb-4"><i class="fas fa-check-circle me-1" aria-hidden="true"></i> If you move to Free later, existing password and expiry settings continue to work. You can always remove them.</div>
        <div class="tools-actions"><button class="btn-brand" type="submit"><i class="fas fa-check" aria-hidden="true"></i> Save link changes</button><a class="tools-button-secondary" href="{{ route('dashboard') }}">Cancel</a></div>
    @else
        <div class="tools-panel"><h2>Your existing link keeps working.</h2><p class="tools-description">Destination editing, the campaign URL builder, and new access controls are included with Creator and Growth. Existing protections stay active on Free, and you can remove them here at any time.</p><p class="tools-help" style="overflow-wrap:anywhere">Current destination: {{ $link->url }}</p>
        @if($link->password_hash)<div class="mt-3"><label class="tools-checkbox-label"><input class="tools-checkbox" type="checkbox" name="remove_password" value="1">Remove the current password</label></div>@endif
        @if($link->expires_at)<div class="mt-3"><label class="tools-checkbox-label"><input class="tools-checkbox" type="checkbox" name="remove_expiry" value="1">Remove the expiry and keep this link active</label></div>@endif
        <div class="tools-actions mt-4">@if($link->password_hash || $link->expires_at)<button class="btn-brand" type="submit">Remove selected restrictions</button>@endif<a class="tools-button-secondary" href="{{ route('pricing') }}">Explore Creator and Growth</a></div></div>
    @endif
    </form>
</div></div></section>
@endsection
