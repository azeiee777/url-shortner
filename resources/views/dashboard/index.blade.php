@extends('layouts.workspace')
@section('title', ($tab === 'qr' ? 'QR codes' : 'Your links') . ' | TinyUrls')
@section('heading', $tab === 'qr' ? 'QR codes' : 'Your links')
@section('head-actions')<button type="button" class="btn quiet sm" id="workspace-guide-launch"><x-icon name="circle-help"/> Workspace guide</button>@endsection
@php
    $query = request()->only(['period', 'start_date', 'end_date', 'q', 'campaign']);
    $filtered = request()->filled('q') || request()->filled('campaign') || $dateRange['period'] !== 'all';
    $host = parse_url(url('/'), PHP_URL_HOST);
@endphp
@section('content')
@include('dashboard.partials.workspace-create')
@include('dashboard.partials.onboarding')

<div class="stat-strip">
    <div class="stat"><span>Short links</span><strong>{{ number_format($dashboardStats['links']) }}</strong></div>
    <div class="stat"><span>QR codes</span><strong>{{ number_format($dashboardStats['qr']) }}</strong></div>
    <div class="stat"><span>Created today</span><strong>{{ number_format($dashboardStats['today']) }}</strong></div>
    <div class="stat"><span>Created this week</span><strong>{{ number_format($dashboardStats['week']) }}</strong></div>
</div>

<section class="panel" aria-label="{{ $tab === 'qr' ? 'QR codes' : 'Links' }}">
    <div class="panel-head">
        <nav class="tabs dash-tabs" aria-label="Saved items">
            <a href="{{ route('dashboard', $query + ['tab' => 'links']) }}" @if($tab === 'links') aria-current="page" @endif>Links <small>{{ number_format($links->total()) }}</small></a>
            <a href="{{ route('dashboard', $query + ['tab' => 'qr']) }}" @if($tab === 'qr') aria-current="page" @endif>QR codes <small>{{ number_format($qrCodes->total()) }}</small></a>
        </nav>
        @if($tab === 'links')
        <form method="GET" action="{{ route('dashboard') }}" class="toolbar grow" role="search">
            <input type="hidden" name="tab" value="links">
            @foreach(request()->only(['period', 'start_date', 'end_date']) as $key => $value)@if(is_string($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif @endforeach
            <div class="search"><x-icon name="search"/><label for="link-search" class="sr-only">Search links</label><input class="input" id="link-search" type="search" name="q" value="{{ request('q') }}" maxlength="200" placeholder="Search links"></div>
            @if($user->hasFeature('campaigns') && $campaigns->isNotEmpty())
                <label for="campaign-filter" class="sr-only">Campaign</label>
                <select class="input" id="campaign-filter" name="campaign" data-autosubmit><option value="">All campaigns</option>@foreach($campaigns as $campaign)<option value="{{ $campaign }}" @selected(request('campaign') === $campaign)>{{ $campaign }}</option>@endforeach</select>
            @endif
        </form>
        @else<a class="btn sm" href="{{ route('tools.qr-code') }}"><x-icon name="plus"/> New QR code</a>@endif
    </div>
    <div class="panel-body" style="padding-block:12px"><details class="filters workspace-filters" @if($dateRange['period'] !== 'all') open @endif><summary><x-icon name="calendar"/> {{ $dateRange['period'] === 'all' ? 'Any date' : $dateRange['label'] }}</summary>@include('partials.dashboard-date-filter')</details></div>

    @if($tab === 'links')
        @if($links->isEmpty())
            <div class="empty"><x-buddy :who="$filtered ? 'qr' : 'link'"/><strong>{{ $filtered ? 'No matching links' : 'No links yet' }}</strong><p>{{ $filtered ? 'Try another search, or clear the filters.' : 'Paste a long address above and your first short link appears here.' }}</p>@if($filtered)<a class="btn quiet sm" href="{{ route('dashboard') }}">Clear filters</a>@endif</div>
        @else
            <div class="table-wrap"><table class="table cards">
                <thead><tr><th scope="col">Short link</th><th scope="col">Goes to</th><th scope="col" class="right">Clicks</th><th scope="col">Created</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
                <tbody>
                @foreach($links as $link)
                    <tr>
                        <td data-label="Short link">
                            <a class="short-link" href="{{ route('link.preview', $link->shortened_url) }}" target="_blank" rel="noopener" title="Open {{ $host }}/{{ $link->shortened_url }}">/{{ $link->shortened_url }}</a>
                            <div class="tags">@if($link->blocked_at)<span class="badge bad"><x-icon name="ban"/> Disabled for safety</span>@endif @if($link->password_hash)<span class="badge"><x-icon name="lock"/> Password</span>@endif @if($link->expires_at)<span class="badge {{ $link->expires_at->isPast() ? 'bad' : '' }}"><x-icon name="clock"/> {{ $link->expires_at->isPast() ? 'Expired' : 'Until ' . $link->expires_at->format('d M') }}</span>@endif @if($link->campaign)<span class="badge iris">{{ $link->campaign }}</span>@endif</div>
                        </td>
                        <td data-label="Goes to"><span class="truncate muted" title="{{ $link->url }}">{{ preg_replace('~^https?://(www\.)?~', '', $link->url) }}</span></td>
                        <td data-label="Clicks" class="right num">{{ number_format($link->click_count) }}</td>
                        <td data-label="Created" class="num faint">{{ $link->created_at->format('d M Y') }}</td>
                        <td data-label=""><div class="actions">
                            <a class="icon-btn" href="{{ url($link->shortened_url) }}" target="_blank" rel="noopener" title="Visit" aria-label="Visit {{ $link->shortened_url }}"><x-icon name="external-link"/></a>
                            <button type="button" class="icon-btn" data-copy="{{ url($link->shortened_url) }}" title="Copy link" aria-label="Copy {{ $link->shortened_url }}"><x-icon name="copy"/></button>
                            <a class="icon-btn" href="{{ route($user->is_admin ? 'admin.link.analytics' : 'dashboard.link.analytics', $link->id) }}" title="Analytics" aria-label="Analytics for {{ $link->shortened_url }}"><x-icon name="chart-column"/></a>
                            <button type="button" class="icon-btn" data-link-qr="{{ url($link->shortened_url) }}" title="QR code" aria-label="QR code for {{ $link->shortened_url }}"><x-icon name="qr-code"/></button>
                            <button type="button" class="icon-btn" data-link-share="{{ url($link->shortened_url) }}" title="Share" aria-label="Share {{ $link->shortened_url }}"><x-icon name="share-2"/></button>
                            @if(!$link->blocked_at && ($user->hasFeature('link_controls') || $link->password_hash || $link->expires_at))<a class="icon-btn" href="{{ route('dashboard.link.edit', $link->id) }}" title="Edit" aria-label="Edit {{ $link->shortened_url }}"><x-icon name="pencil"/></a>@endif
                            <form method="POST" action="{{ route('dashboard.link.delete', $link->id) }}" data-confirm="/{{ $link->shortened_url }} will stop working everywhere it was shared." data-confirm-title="Delete this link?" data-confirm-label="Delete link">@csrf @method('DELETE')<button type="submit" class="icon-btn danger" title="Delete" aria-label="Delete {{ $link->shortened_url }}"><x-icon name="trash-2"/></button></form>
                        </div></td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
            {{ $links->appends(['tab' => 'links'])->links() }}
        @endif
    @elseif($qrCodes->isEmpty())
        <div class="empty"><x-buddy who="qr"/><strong>No QR codes yet</strong><p>Design one with your colours and logo. It is saved here so you can download it again.</p><a class="btn sm" href="{{ route('tools.qr-code') }}">Create a QR code</a></div>
    @else
        <div class="qr-grid">
            @foreach($qrCodes as $qr)
            <article class="qr-card">
                <div class="qr-thumb" data-qr="{{ $qr->url }}"></div>
                <div><span class="truncate" title="{{ $qr->url }}">{{ preg_replace('~^https?://(www\.)?~', '', $qr->url) }}</span><small class="faint">{{ $qr->created_at->format('d M Y') }}</small></div>
                <div class="actions" style="justify-content:flex-start">
                    <x-visit-link :url="$qr->url"/>
                    <a class="icon-btn" href="{{ route('tools.qr-code', ['code' => $qr->id]) }}" title="Design and download" aria-label="Design and download"><x-icon name="download"/></a>
                    <button type="button" class="icon-btn" data-copy="{{ $qr->url }}" title="Copy address" aria-label="Copy address"><x-icon name="copy"/></button>
                    <form method="POST" action="{{ route('dashboard.qr.delete', $qr->id) }}" data-confirm="Printed copies will keep working. Only the saved design is removed." data-confirm-title="Delete this QR code?" data-confirm-label="Delete">@csrf @method('DELETE')<button type="submit" class="icon-btn danger" title="Delete" aria-label="Delete QR code"><x-icon name="trash-2"/></button></form>
                </div>
            </article>
            @endforeach
        </div>
        {{ $qrCodes->appends(['tab' => 'qr'])->links() }}
    @endif
</section>
@include('partials.link-dialogs')
@endsection
@section('scripts')<script nonce="{{ app(\App\Support\Csp::class)->nonce() }}" src="{{ \App\Support\Asset::url('vendor/qrcode/qrcode.js') }}" defer></script>@endsection
