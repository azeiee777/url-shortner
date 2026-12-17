@extends('layouts.workspace')
@section('title', 'Launch offer | TinyUrls admin')
@section('heading', 'Launch offer')
@section('lead', 'The limited lifetime price shown on the homepage and in the welcome email. Checkout stops by itself when the places run out.')
@section('content')
<div class="stat-strip">
    <div class="stat"><span>Lifetime places left</span><strong>{{ number_format(max(0, $lifetime['remaining'] - $lifetime['in_progress'])) }}</strong><small>of {{ number_format($lifetime['capacity']) }}</small></div>
    <div class="stat"><span>Lifetime sold</span><strong>{{ number_format($lifetime['purchased']) }}</strong><small>{{ number_format($lifetime['in_progress']) }} in checkout now</small></div>
    <div class="stat"><span>Monthly places left</span><strong>{{ number_format($monthly['remaining']) }}</strong><small>of {{ number_format($monthly['capacity']) }}</small></div>
    <div class="stat"><span>Homepage offer</span><strong>{{ $live ? 'Showing' : 'Hidden' }}</strong></div>
</div>
@if($enabled && !$live)<x-notice tone="warn">The offer is switched on but hidden, because lifetime checkout is not available. Check that the places have not run out, the end date has not passed, and Dodo Payments is set up.</x-notice>@endif
<form method="POST" action="{{ route('admin.offers.update') }}" class="stack" style="--gap:20px">@csrf @method('PUT')
    <section class="panel setting-list"><label class="switch"><span><b>Show the offer on the homepage</b><small>Adds the bar at the top and a pop-up that each visitor sees at most once every three days. Pro members never see it.</small></span><input type="checkbox" role="switch" name="enabled" value="1" @checked($enabled)></label></section>
    <section class="panel"><div class="panel-head"><div><h2>Places and deadline</h2><p>These are real limits. Visitors see the number that is actually left.</p></div></div><div class="panel-body form-grid">
        <x-field name="lifetime_places" type="number" label="Lifetime places" :value="$lifetime['capacity']" min="0" hint="Set this to 3 and the site says 3 places, then closes the offer after 3 sales." required/>
        <x-field name="monthly_places" type="number" label="Monthly founding places" :value="$monthly['capacity']" min="0" required/>
        <x-field name="ends_at" type="datetime-local" label="Lifetime offer ends (optional)" :value="$lifetime['ends_at']?->format('Y-m-d\TH:i')" hint="Shows a countdown and closes checkout at this time, {{ config('app.timezone') }}."/>
    </div></section>
    <div><button class="btn iris" type="submit" data-busy="Saving…"><span>Save offer</span></button></div>
</form>
<section class="panel">
    <div class="panel-head"><div><h2>Welcome email</h2><p>Goes to each new member once, as soon as they confirm their address. It sells Pro with the price and places above.</p></div><span class="badge {{ $welcome ? 'good' : '' }}">{{ $welcome ? 'On' : 'Off' }}</span></div>
    <div class="panel-body stack" style="--gap:18px">
        <p>{{ $welcomed === 1 ? '1 new member was welcomed' : number_format($welcomed) . ' new members were welcomed' }} in the last 7 days. Visits that come from it are listed as "email" in <a href="{{ route('admin.growth') }}">Website growth</a>.</p>
        <div class="row">
            <a class="btn" href="{{ route('admin.offers.welcome.preview') }}" target="_blank" rel="noopener"><x-icon name="eye"/> See the email</a>
            <form method="POST" action="{{ route('admin.offers.welcome.test') }}">@csrf<button class="btn quiet" type="submit" data-busy="Sending…"><x-icon name="mail"/> <span>Send it to me</span></button></form>
            <form method="POST" action="{{ route('admin.offers.welcome') }}">@csrf @method('PUT')<input type="hidden" name="enabled" value="{{ $welcome ? 0 : 1 }}"><button class="btn quiet" type="submit">{{ $welcome ? 'Turn it off' : 'Turn it on' }}</button></form>
        </div>
    </div>
</section>
@endsection
