@extends('layouts.master')
@section('title', 'Free UTM Builder for Campaign URLs | TinyUrls')
@section('meta_description', 'Add utm_source, utm_medium and utm_campaign to any link without mistakes. Free UTM builder with presets, then shorten the result.')
@php($questions = [
    ['question' => 'Which UTM tags do I need?', 'answer' => 'Source, medium and campaign. Term and content are optional, and useful when you test two versions of the same post or advert.'],
    ['question' => 'Are UTM tags case sensitive?', 'answer' => 'Yes. Instagram and instagram appear as two different sources in most analytics tools, which is why this builder turns everything into lower case unless you ask it not to.'],
    ['question' => 'Do UTM tags affect search ranking?', 'answer' => 'Not if the page has a canonical address, which most website platforms add for you. Avoid using tagged links between pages of your own site, because they restart the visit in your reports.'],
    ['question' => 'Should I shorten a tagged link?', 'answer' => 'Yes, when people will see it. The tags still reach your website after the redirect, and the link looks much less suspicious.'],
])
@section('content')
<div class="container">
    <div class="page-intro"><x-breadcrumbs :trail="['Home' => route('home'), 'Free tools' => route('tools.index'), 'UTM builder' => null]"/><h1>Free UTM builder</h1><p>Tag a link so Google Analytics can tell you which post, email or poster brought each visit.</p></div>
    <div class="designer">
        <div class="frame"><div class="card"><form data-utm class="stack" style="--gap:18px">
            <div class="field"><label for="utm-url">Page address</label><input class="input" id="utm-url" name="url" type="url" placeholder="https://example.com/sale" maxlength="2048" required></div>
            <div class="row" style="--gap:8px" role="group" aria-label="Fill in source and medium">@foreach(['instagram,social' => 'Instagram', 'whatsapp,messaging' => 'WhatsApp', 'newsletter,email' => 'Email', 'google,cpc' => 'Google Ads', 'poster,print' => 'Printed QR'] as $preset => $label)<button type="button" class="btn quiet sm" data-utm-preset="{{ $preset }}">{{ $label }}</button>@endforeach</div>
            <div class="form-grid">@foreach(['utm_source' => ['Source', 'instagram'], 'utm_medium' => ['Medium', 'social'], 'utm_campaign' => ['Campaign', 'diwali-sale'], 'utm_term' => ['Term (optional)', 'brass lamps'], 'utm_content' => ['Content (optional)', 'story-2']] as $name => [$label, $example])<div class="field"><label for="{{ $name }}">{{ $label }}</label><input class="input" id="{{ $name }}" name="{{ $name }}" maxlength="100" placeholder="{{ $example }}" autocomplete="off"></div>@endforeach</div>
            <label class="check"><input type="checkbox" name="lower" checked><span>Use lower case</span><small>Keeps reports from splitting Instagram and instagram.</small></label>
        </form></div></div>
        <div class="designer-preview frame"><div class="card stack"><h2 style="font-size:1.2rem">Tagged link</h2><p class="destination-url" data-utm-output role="status">Your tagged link appears here.</p><p class="hint" data-utm-hint></p><div class="row" style="--gap:8px"><button type="button" class="btn grow" data-utm-copy data-copy="" disabled><x-icon name="copy"/> <span data-copy-label>Copy link</span></button><a class="btn quiet" data-utm-visit target="_blank" rel="noopener noreferrer" hidden><x-icon name="external-link"/> Visit</a><a class="btn quiet" href="{{ auth()->check() ? route('dashboard') : route('home') . '#guest-url' }}">Shorten it</a></div></div></div>
    </div>
</div>
<section class="section"><div class="container"><div class="reading" style="grid-template-columns:minmax(0,1fr);padding:0"><article class="prose"><h2>What each tag means</h2><table><thead><tr><th>Tag</th><th>Answers</th><th>Example</th></tr></thead><tbody><tr><td><code>utm_source</code></td><td>Where did the visit come from?</td><td>instagram, newsletter</td></tr><tr><td><code>utm_medium</code></td><td>What kind of channel was it?</td><td>social, email, print</td></tr><tr><td><code>utm_campaign</code></td><td>Which push was it part of?</td><td>diwali-sale</td></tr><tr><td><code>utm_term</code></td><td>Which keyword or audience?</td><td>brass lamps</td></tr><tr><td><code>utm_content</code></td><td>Which version did they click?</td><td>story-2, blue-button</td></tr></tbody></table><p>Agree the spellings once and keep a list. Consistent names matter more than clever ones. Our <a href="{{ route('guides.show', 'utm-parameters-explained') }}">guide to UTM parameters</a> has a naming plan you can copy.</p></article></div></div></section>
<section class="section white"><div class="container narrow"><div class="section-head"><h2>UTM questions</h2></div><x-faq :items="$questions"/></div></section>
<section class="section tight"><div class="container"><div class="section-head"><h2>More free tools</h2></div>@include('partials.tool-tiles')</div></section>
@endsection
@section('scripts')<script src="{{ \App\Support\Asset::url('js/utm-builder.js') }}" defer></script>@endsection
