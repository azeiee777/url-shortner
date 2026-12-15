@extends('layouts.workspace')
@section('title', 'Google Ads | TinyUrls admin')
@section('heading', 'Google Ads')
@section('lead', 'Turn advertising on or off. Changes apply to the whole site straight away.')
@section('content')
@unless($clientReady)<x-notice tone="warn">No valid AdSense publisher ID is configured, so ads cannot run. Set ADSENSE_CLIENT on the server.</x-notice>@endunless
@if(config('app.env') === 'staging')<x-notice>Google ads never run on staging.</x-notice>@endif
<form method="POST" action="{{ route('admin.ads.update') }}" class="stack" style="--gap:20px;max-width:800px">@csrf @method('PUT')
    <section class="panel setting-list">
        <label class="switch"><span><b>Google ads</b><small>The main switch. When off, no Google advertising code loads anywhere.</small></span><input type="checkbox" role="switch" name="enabled" value="1" @checked($ads['enabled'])></label>
        <label class="switch"><span><b>Auto ads</b><small>Google chooses where ads go, including the middle of a page. Switch this off to use only the ad units below. Your AdSense account must also have Auto ads off, because Google can add them wherever its code runs.</small></span><input type="checkbox" role="switch" name="auto" value="1" @checked($ads['auto'])></label>
        <label class="switch"><span><b>TinyUrls Pro promotions</b><small>A small banner for Pro where no Google ad is showing.</small></span><input type="checkbox" role="switch" name="house" value="1" @checked($ads['house'])></label>
    </section>
    <section class="panel">
        <div class="panel-head"><div><h2>Where Google ads may appear</h2><p>Pro members never see ads. Sign-in, billing, legal and link preview pages are always ad-free.</p></div></div>
        <div class="setting-list" style="border-top:1px solid var(--line)">
        @foreach(\App\Support\Advertising::GROUPS as $key => $group)
            <label class="switch"><span><b>{{ $group['label'] }}</b>@if($key === 'home')<small>Best left off. Auto ads push the shortener down the page, which hurts sign-ups and search ranking.</small>@endif</span><input type="checkbox" role="switch" name="pages[{{ $key }}]" value="1" @checked($ads['pages'][$key])></label>
        @endforeach
        </div>
    </section>
    <section class="panel">
        <div class="panel-head"><div><h2>Your ad units</h2><p>Optional. Paste the number from data-ad-slot in your AdSense ad unit.</p></div></div>
        <div class="panel-body form-grid">
            @foreach(['inline' => ['Within the page', 'Homepage and guides'], 'bottom' => ['Below the content', 'Tools and workspace']] as $slot => [$label, $hint])
            <div class="field"><label for="slot-{{ $slot }}">{{ $label }}</label><input class="input mono" id="slot-{{ $slot }}" name="slots[{{ $slot }}]" value="{{ old("slots.$slot", $ads['slots'][$slot]) }}" inputmode="numeric" maxlength="20" placeholder="1234567890" aria-describedby="slot-{{ $slot }}-hint">@error("slots.$slot")<p class="error"><x-icon name="circle-alert"/> {{ $message }}</p>@enderror<p class="hint" id="slot-{{ $slot }}-hint">{{ $hint }}</p></div>
            @endforeach
        </div>
        <p class="panel-foot">Publisher ID <code>{{ $client }}</code>. It must match ads.txt, so it is changed on the server.</p>
    </section>
    <div><button class="btn iris" type="submit" data-busy="Saving…"><span>Save ad settings</span></button></div>
</form>
@endsection
