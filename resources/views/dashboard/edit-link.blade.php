@extends('layouts.workspace', ['suppressAds' => true])
@php($canEdit = auth()->user()->hasFeature('link_controls'))
@section('title', 'Edit link | TinyUrls')
@section('heading', '/' . $link->shortened_url)
@section('lead', 'The short link and its QR codes stay the same when you change these settings.')
@section('head-actions')<a class="btn quiet sm" href="{{ url($link->shortened_url) }}" target="_blank" rel="noopener" title="Visit"><x-icon name="external-link"/> Visit</a><a class="btn quiet sm" href="{{ route('dashboard') }}"><x-icon name="arrow-left"/> Your links</a>@endsection
@section('content')
<form method="POST" action="{{ route('dashboard.link.update', $link->id) }}" class="stack" style="--gap:20px;max-width:860px">@csrf @method('PUT')
@if($canEdit)
    <section class="panel"><div class="panel-head"><h2>Destination</h2></div><div class="panel-body"><x-field name="url" id="destination" type="url" label="Web address" :value="$link->url" maxlength="2048" hint="Every change goes through the same safety checks as a new link." required/></div></section>
    <section class="panel"><div class="panel-head"><div><h2>Access</h2><p>Limit who can open the link, or for how long.</p></div></div><div class="panel-body stack">
        <div class="form-grid">
            <x-field name="expires_at" type="datetime-local" label="Stop working on (optional)" :value="$link->expires_at?->format('Y-m-d\TH:i')" hint="Time zone: {{ config('app.timezone') }}. Leave empty to keep it open."/>
            <x-field name="password" id="link-password" type="password" :label="$link->password_hash ? 'New password (optional)' : 'Password (optional)'" autocomplete="new-password" minlength="8" maxlength="100" :hint="$link->password_hash ? 'Leave empty to keep the current one.' : 'Visitors must enter it to continue.'"/>
        </div>
        @if($link->password_hash)<label class="check"><input type="checkbox" name="remove_password" value="1" @checked(old('remove_password'))><span>Remove the password</span></label>@endif
    </div></section>
    @if(auth()->user()->hasFeature('campaigns'))<section class="panel"><div class="panel-head"><div><h2>Campaign</h2><p>Group related links. Only you see this label.</p></div></div><div class="panel-body"><x-field name="campaign" label="Label" :value="$link->campaign" maxlength="80" placeholder="Diwali 2026"/></div></section>@endif
    @if(auth()->user()->hasFeature('utm_builder'))
    <details class="panel" @if($utm) open @endif><summary class="panel-head"><h2>UTM tags for your website analytics</h2><x-icon name="chevron-down"/></summary><div class="panel-body stack">
        <div class="form-grid">@foreach(['utm_source' => ['Source', 'instagram'], 'utm_medium' => ['Medium', 'social'], 'utm_campaign' => ['Campaign', 'diwali-sale'], 'utm_term' => ['Term', 'Optional'], 'utm_content' => ['Content', 'Optional']] as $field => [$label, $example])<x-field :name="$field" :label="$label" :value="$utm[$field] ?? ''" :placeholder="$example" maxlength="100"/>@endforeach</div>
        <p class="hint">Empty a field to remove that tag. Skip these on signed addresses, which can break when changed.</p>
    </div></details>
    @endif
    <div class="row"><button class="btn iris" type="submit" data-busy="Saving…"><span>Save changes</span></button><a class="btn ghost" href="{{ route('dashboard') }}">Cancel</a></div>
@else
    <section class="panel"><div class="panel-body stack">
        <p>Editing destinations and adding new limits needs Pro. You can always remove limits you set earlier.</p>
        <p class="muted break">Goes to {{ $link->url }}</p>
        @if($link->password_hash)<label class="check"><input type="checkbox" name="remove_password" value="1"><span>Remove the password</span></label>@endif
        @if($link->expires_at)<label class="check"><input type="checkbox" name="remove_expiry" value="1"><span>Remove the end date</span></label>@endif
        <div class="row">@if($link->password_hash || $link->expires_at)<button class="btn" type="submit">Save changes</button>@endif<a class="btn quiet" href="{{ route('pricing') }}">See Pro</a></div>
    </div></section>
@endif
</form>
@endsection
