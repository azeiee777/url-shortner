@extends('layouts.workspace')
@section('title', 'Security alerts | TinyUrls admin')
@section('heading', 'Security alerts')
@section('lead', 'Links that look like scams, links visitors reported, and attacks on accounts. Nothing here is blocked until you decide.')
@section('content')
<div class="stat-strip">
    <a class="stat" href="{{ route('admin.alerts', ['severity' => 'high']) }}" @if(request('severity') === 'high') aria-current="page" @endif><span>High risk, open</span><strong>{{ number_format($summary['high']) }}</strong></a>
    <a class="stat" href="{{ route('admin.alerts', ['severity' => 'medium']) }}" @if(request('severity') === 'medium') aria-current="page" @endif><span>Medium risk, open</span><strong>{{ number_format($summary['medium']) }}</strong></a>
    <div class="stat"><span>Links you blocked</span><strong>{{ number_format($summary['blocked']) }}</strong></div>
    <div class="stat"><span>Older links left to scan</span><strong>{{ number_format($summary['unscanned']) }}</strong><small>Runs every 10 minutes</small></div>
</div>

<div class="row between">
    <nav class="tabs" aria-label="Alert status">@foreach(['open' => 'Open', 'resolved' => 'Resolved', 'all' => 'All'] as $key => $label)<a href="{{ route('admin.alerts', array_filter(['status' => $key, 'type' => request('type')])) }}" @if($status === $key) aria-current="page" @endif>{{ $label }}</a>@endforeach</nav>
    <form method="GET" class="toolbar"><input type="hidden" name="status" value="{{ $status }}"><label class="sr-only" for="alert-type">Alert type</label><select class="input" id="alert-type" name="type" data-autosubmit><option value="">Every type</option>@foreach(\App\Models\SecurityAlert::TYPES as $key => $label)<option value="{{ $key }}" @selected(request('type') === $key)>{{ $label }}</option>@endforeach</select><noscript><button class="btn sm">Apply</button></noscript></form>
</div>

@forelse($alerts as $alert)
@php($link = $alert->link)
@php($owner = $alert->user ?? $link?->user)
<article class="alert-card {{ $alert->severity }}">
    <div class="row between" style="align-items:flex-start">
        <div class="grow stack" style="--gap:7px">
            <div class="row" style="--gap:6px"><span class="badge {{ ['high' => 'bad', 'medium' => 'warn'][$alert->severity] ?? '' }}"><x-icon name="{{ $alert->severity === 'high' ? 'shield-alert' : 'triangle-alert' }}"/> {{ ucfirst($alert->severity) }} risk</span><span class="badge">{{ $alert->label() }}</span>@if($alert->status === 'resolved')<span class="badge good"><x-icon name="check"/> {{ $alert->resolution }}</span>@elseif($link?->blocked_at)<span class="badge ink">Blocked</span>@endif</div>
            <h2>{{ $alert->summary }}</h2>
        </div>
        @if($link)<div class="row" style="--gap:8px"><x-visit-link :url="$link->url" :risky="$alert->status === 'open' || $link->blocked_at" label="Visit link"/><a class="btn quiet sm" href="{{ route('admin.link.analytics', $link->id) }}"><x-icon name="chart-column"/> Full record</a></div>@endif
    </div>
    @if($link)<p class="destination-url">{{ $link->url }}</p>@endif
    <ul class="why">@foreach($alert->reasons as $reason)<li><x-icon name="flag"/><span>{{ $reason }}</span></li>@endforeach
        @foreach(($link ? $reports->get($link->id, collect()) : collect())->whereNotNull('details')->take(3) as $report)<li><x-icon name="message-circle"/><span>A visitor wrote: “{{ $report->details }}”</span></li>@endforeach
    </ul>
    <p class="facts">@if($link)<span>Short link <b>/{{ $link->shortened_url }}</b></span><span>Clicks <b>{{ number_format($link->click_count) }}</b></span>@endif @if($owner)<span>Owner <b><a href="{{ route('admin.user.links', $owner->id) }}">{{ $owner->name }}</a></b>{{ $owner->is_banned ? ' (suspended)' : '' }}, joined {{ $owner->created_at->diffForHumans() }}</span>@endif<span>Seen <b>{{ $alert->last_seen_at->diffForHumans() }}</b>@if($alert->occurrences > 1), {{ number_format($alert->occurrences) }} times @endif</span></p>
    @if($alert->status === 'open')
    <div class="row" style="--gap:8px">
        @if($link)<form method="POST" action="{{ route('admin.alerts.resolve', $alert) }}" data-confirm="Visitors will see a warning page instead of the destination. You can unblock it later." data-confirm-title="Block this link?" data-confirm-label="Block link">@csrf<input type="hidden" name="action" value="block"><button class="btn danger sm" type="submit"><x-icon name="ban"/> Block link</button></form>@endif
        @if($owner && !$owner->isAdmin() && !$owner->is_banned)<form method="POST" action="{{ route('admin.alerts.resolve', $alert) }}" data-confirm="The account is signed out and every link it owns stops opening." data-confirm-title="Block the link and suspend this account?" data-confirm-label="Suspend account">@csrf<input type="hidden" name="action" value="ban"><button class="btn danger-quiet sm" type="submit"><x-icon name="user-x"/> Block and suspend owner</button></form>@endif
        <form method="POST" action="{{ route('admin.alerts.resolve', $alert) }}">@csrf<input type="hidden" name="action" value="safe"><button class="btn quiet sm" type="submit"><x-icon name="check"/> Mark safe</button></form>
    </div>
    @elseif($link?->blocked_at)
    <form method="POST" action="{{ route('admin.link.unblock', $link->id) }}">@csrf<button class="btn quiet sm" type="submit"><x-icon name="rotate-ccw"/> Unblock link</button></form>
    @endif
</article>
@empty
<div class="panel"><div class="empty"><x-sticker icon="shield-check" tone="mint"/><strong>{{ $status === 'open' ? 'Nothing needs review' : 'No alerts here' }}</strong><p>New links are checked as they are created. Anything suspicious shows up on this page.</p></div></div>
@endforelse
{{ $alerts->links() }}

<form method="POST" action="{{ route('admin.alerts.notifications') }}" class="panel">@csrf @method('PUT')
    <div class="panel-head"><div><h2>Email me about high-risk alerts</h2><p>One summary email at most every five minutes.</p></div></div>
    <div class="panel-body stack" style="max-width:520px">
        <label class="switch"><span><b>Send alert emails</b><small>Uses the site’s existing email sender.</small></span><input type="checkbox" role="switch" name="email_enabled" value="1" @checked($emailEnabled)></label>
        <x-field name="email" type="email" label="Send to" :value="$emailAddress" maxlength="255" required/>
        <div><button class="btn" type="submit">Save</button></div>
    </div>
</form>
@endsection
