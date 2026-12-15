@extends('layouts.workspace', ['suppressAds' => true])
@php($limit = (int) config('plans.tiers.pro.api_monthly_limit', 1000))
@section('title', 'API keys | TinyUrls')
@section('heading', 'API keys')
@section('lead', 'Create and manage links from your own software.')
@section('content')
@if(session('api_token'))
<div class="key-once" role="status"><strong>Copy this key now. It is shown only once.</strong><code>{{ session('api_token') }}</code><div><button type="button" class="btn quiet sm" data-copy="{{ session('api_token') }}"><x-icon name="copy"/> <span data-copy-label>Copy key</span></button></div></div>
@endif
@if(auth()->user()->hasFeature('api_access'))
<form method="POST" action="{{ route('dashboard.api.store') }}" class="panel">@csrf
    <div class="panel-head"><div><h2>New key</h2><p>{{ number_format($used) }} of {{ number_format($limit) }} links created by API this month. Resets on the 1st, UTC.</p></div></div>
    <div class="panel-body stack">
        <div class="form-grid">
            <x-field name="name" id="key-name" label="Name" maxlength="60" placeholder="Newsletter tool" required/>
            <div class="field"><label for="key-access">Can do</label><select class="input" id="key-access" name="access"><option value="read" @selected(old('access') === 'read')>Read links</option><option value="write" @selected(old('access') === 'write')>Read, create and edit links</option></select></div>
            <div class="field"><label for="key-expires">Stops working after</label><select class="input" id="key-expires" name="expires"><option value="90">90 days</option><option value="365" selected>1 year</option><option value="never">Never</option></select></div>
        </div>
        <div><button class="btn" type="submit"><x-icon name="key-round"/> Create key</button></div>
    </div>
</form>
@else
<x-notice>API access comes with Pro. You can still revoke keys you made earlier. <a href="{{ route('pricing') }}">See Pro</a></x-notice>
@endif
<section class="panel">
    <div class="panel-head"><h2>Your keys</h2><span class="faint small">{{ $tokens->count() }} of 5</span></div>
    @if($tokens->isEmpty())<div class="empty"><x-sticker icon="key-round" tone="marigold"/><strong>No keys yet</strong><p>Create one when you are ready to connect something.</p></div>
    @else
    <div class="table-wrap"><table class="table cards"><thead><tr><th scope="col">Name</th><th scope="col">Can do</th><th scope="col">Last used</th><th scope="col">Expires</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead><tbody>
        @foreach($tokens as $token)<tr><td data-label="Name"><strong>{{ substr($token->name, 6) }}</strong></td><td data-label="Can do">{{ in_array('links:write', $token->abilities, true) ? 'Read, create and edit' : 'Read' }}</td><td data-label="Last used" class="faint">{{ $token->last_used_at?->diffForHumans() ?? 'Never' }}</td><td data-label="Expires" class="faint">{{ $token->expires_at ? ($token->expires_at->isPast() ? 'Expired' : $token->expires_at->format('d M Y')) : 'Never' }}</td><td data-label=""><div class="actions"><form method="POST" action="{{ route('dashboard.api.destroy', $token->id) }}" data-confirm="Anything using this key loses access immediately." data-confirm-title="Revoke this key?" data-confirm-label="Revoke key">@csrf @method('DELETE')<button type="submit" class="icon-btn danger" title="Revoke" aria-label="Revoke {{ substr($token->name, 6) }}"><x-icon name="trash-2"/></button></form></div></td></tr>@endforeach
    </tbody></table></div>@endif
</section>
<section class="panel">
    <div class="panel-head"><h2>Make your first request</h2></div>
    <div class="panel-body stack">
        <pre class="code-block">curl --request POST '{{ url('/api/v1/links') }}' \
  --header 'Authorization: Bearer YOUR_API_KEY' \
  --header 'Accept: application/json' \
  --header 'Content-Type: application/json' \
  --data '{"url":"https://example.com/launch","alias":"launch"}'</pre>
        <div class="table-wrap"><table class="table"><thead><tr><th scope="col">Request</th><th scope="col">What it does</th><th scope="col">Needs</th></tr></thead><tbody>
            @foreach([['GET /api/v1/links?page=1', 'List your links, 50 at a time', 'Read'], ['GET /api/v1/links/{id}', 'Read one link', 'Read'], ['POST /api/v1/links', 'Create a link', 'Edit'], ['PATCH /api/v1/links/{id}', 'Change a link', 'Edit']] as [$request, $what, $needs])<tr><td><code>{{ $request }}</code></td><td>{{ $what }}</td><td>{{ $needs }}</td></tr>@endforeach
        </tbody></table></div>
        <details><summary><strong>Fields</strong></summary><div class="table-wrap" style="margin-top:10px"><table class="table"><tbody>
            @foreach([['url', 'Required. HTTP or HTTPS, up to 2,048 characters.'], ['alias', 'On creation only. 3–80 letters, numbers, hyphens or underscores.'], ['campaign', 'Up to 80 characters. Null clears it.'], ['expires_at', 'ISO 8601 date with a time zone. Null clears it.'], ['password', '8–100 characters. Send remove_password: true to remove it.'], ['direct', 'True skips the preview page. Works only for HTTPS destinations that pass every safety check and have no password.'], ['utm_source, utm_medium, utm_campaign, utm_term, utm_content', 'Up to 100 characters each. Added to the destination.']] as [$name, $about])<tr><td style="max-width:230px"><code>{{ $name }}</code></td><td>{{ $about }}</td></tr>@endforeach
        </tbody></table></div></details>
        <details><summary><strong>Errors and limits</strong></summary><p class="muted" style="margin-top:10px">Up to 60 requests a minute. Responses use 401 for a bad key, 403 for a missing permission or plan, 404 for a link that is not yours, 422 for invalid fields and 429 when you reach a limit. After a network error, list your links before retrying a creation, so you do not make duplicates.</p></details>
    </div>
</section>
@endsection
