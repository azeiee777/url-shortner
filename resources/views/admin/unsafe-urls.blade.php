@extends('layouts.workspace')
@section('title', 'Blocked URLs | TinyUrls admin')
@section('heading', 'Blocked URLs')
@section('lead', 'Addresses our checks refused when someone tried to shorten them. Approving one creates the link for the person who asked.')
@section('content')
<nav class="tabs" aria-label="Moderation status"><a href="{{ route('admin.unsafe-urls') }}" @if($status === 'blocked') aria-current="page" @endif>Blocked</a><a href="{{ route('admin.unsafe-urls', ['status' => 'unblocked']) }}" @if($status === 'unblocked') aria-current="page" @endif>Approved</a></nav>
<section class="panel">
    <div class="table-wrap"><table class="table cards"><thead><tr><th scope="col">Address</th><th scope="col">Why</th><th scope="col">Submitted by</th><th scope="col">When</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead><tbody>
    @forelse($unsafeUrls as $unsafe)
        @php($canOpen = filter_var($unsafe->url, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($unsafe->url, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true))
        <tr>
            <td data-label="Address" class="break" style="max-width:380px">{{ $unsafe->url }}</td>
            <td data-label="Why">{{ $unsafe->reason }}<span class="sub">{{ $unsafe->source === 'google' ? 'Google Safe Browsing' : 'TinyUrls rules' }}</span></td>
            <td data-label="Submitted by">@if($unsafe->user)<a href="{{ route('admin.user.links', $unsafe->user_id) }}">{{ $unsafe->user->name }}</a>@else Guest @endif<span class="sub mono break">{{ $unsafe->ip_address }}</span></td>
            <td data-label="When" class="faint num">{{ $unsafe->created_at->format('d M Y, H:i') }}</td>
            <td data-label=""><div class="actions">
                @if($canOpen)<a href="{{ $unsafe->url }}" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer" class="icon-btn" title="Open destination" aria-label="Open destination"><x-icon name="external-link"/></a>@endif
                <form method="POST" action="{{ route('admin.unsafe-urls.status', $unsafe) }}" data-confirm="{{ $status === 'blocked' ? 'This exact address will be allowed, and the link is created for whoever submitted it. Check the destination first.' : 'Normal safety checks apply again. Links already created stay.' }}" data-confirm-title="{{ $status === 'blocked' ? 'Approve this address?' : 'Revoke this approval?' }}" data-confirm-label="{{ $status === 'blocked' ? 'Approve' : 'Revoke approval' }}" @if($status === 'blocked') data-confirm-tone="plain" @endif>@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $status === 'blocked' ? 'unblocked' : 'blocked' }}"><button type="submit" class="btn quiet sm">{{ $status === 'blocked' ? 'Approve' : 'Revoke approval' }}</button></form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="5"><div class="empty"><x-sticker icon="shield-check" tone="mint"/><strong>{{ $status === 'blocked' ? 'Nothing blocked' : 'No approved addresses yet' }}</strong></div></td></tr>
    @endforelse
    </tbody></table></div>
    {{ $unsafeUrls->links() }}
</section>
@endsection
