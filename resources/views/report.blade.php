@extends('layouts.master', ['suppressAds' => true])
@section('title', 'Report a Suspicious Short Link | TinyUrls')
@section('meta_description', 'Report a TinyUrls link that looks like a scam, phishing page or malware. A person reviews every report. No account needed.')
@section('content')
<div class="auth">
    <div class="auth-form"><div class="stack" style="--gap:20px">
        <div><h1>Report a link</h1><p class="muted" style="margin-top:10px">You do not need an account. A person reviews every report.</p></div>
        <x-flash/>
        <div class="frame"><div class="card"><form method="POST" action="{{ route('report.store') }}" class="stack" style="--gap:18px">@csrf
            <x-field name="link" label="TinyUrls link" :value="$alias ? 'tinyurls.in/' . $alias : null" placeholder="tinyurls.in/example" maxlength="300" required/>
            <fieldset><legend>What is wrong with it?</legend><div class="choice">@foreach($reasons as $value => $label)<label><input type="radio" name="reason" value="{{ $value }}" required @checked(old('reason') === $value)><span>{{ $label }}</span></label>@endforeach</div>@error('reason')<p class="error"><x-icon name="circle-alert"/> {{ $message }}</p>@enderror</fieldset>
            <x-field name="details" type="textarea" label="Anything else? (optional)" maxlength="500" hint="How you got the link helps. Leave out personal details."/>
            <button type="submit" class="btn iris lg" data-busy="Sending…"><span>Send report</span></button>
        </form></div></div>
    </div></div>
    <div class="auth-side coral"><div><h2>Already clicked?</h2><ul class="ticks">
            <li><x-icon name="check"/><span>Entered a password? Change it now, and anywhere else you use it.</span></li>
            <li><x-icon name="check"/><span>Shared card or UPI details? Call your bank straight away.</span></li>
            <li><x-icon name="check"/><span>Lost money in India? Call the cybercrime helpline on 1930 or file at <a href="https://cybercrime.gov.in" target="_blank" rel="noopener noreferrer">cybercrime.gov.in</a>.</span></li>
            <li><x-icon name="check"/><span>Installed an app? Remove it and check which permissions it had.</span></li>
        </ul><p><a href="{{ route('guides.index') }}">Read our link safety guides</a></p></div><div class="cast one" aria-hidden="true"><x-buddy who="shield"/></div></div>
</div>
@endsection
