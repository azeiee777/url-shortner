@if($created = session('shortened') ? $user->links()->where('shortened_url', basename((string) parse_url(session('shortened'), PHP_URL_PATH)))->first() : null)
<div role="status"><x-link-card :link="$created" fresh/></div>
@endif
<section class="composer frame" id="workspace-create" aria-label="Create a short link"><div class="card">
    <form action="{{ route('shorten') }}" method="POST">
        @csrf
        <div class="field"><label for="quick-url">Long web address</label><input class="input" id="quick-url" type="url" name="url" value="{{ old('url', session('pending_link')) }}" placeholder="https://example.com/your-page" maxlength="2048" autocomplete="off" required @error('url') aria-invalid="true" aria-describedby="quick-url-error" @enderror>@error('url')<p class="error" id="quick-url-error"><x-icon name="circle-alert"/> {{ $message }}</p>@enderror</div>
        <div class="field"><label for="quick-alias">Custom key <span class="faint" style="font-weight:400">(optional)</span></label><div class="input-group"><span class="prefix">/</span><input class="input" id="quick-alias" name="customLink" value="{{ old('customLink') }}" placeholder="diwali-sale" minlength="3" maxlength="80" pattern="[a-zA-Z0-9_\-]+" autocomplete="off" @error('alias') aria-invalid="true" aria-describedby="quick-alias-error" @enderror></div>@error('alias')<p class="error" id="quick-alias-error"><x-icon name="circle-alert"/> {{ $message }}</p>@enderror</div>
        <button class="btn iris" type="submit" data-busy="Shortening…"><span>Shorten link</span></button>
    </form>
</div></section>
