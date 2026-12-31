@extends('layouts.workspace')
@section('title', 'Deleted records | TinyUrls admin')
@section('heading', 'Deleted records')
@section('lead', 'Restore anything deleted from the site, with its owner and history intact.')
@section('content')
<section class="panel">
    <div class="panel-head"><form method="GET" class="toolbar grow" role="search">
        <label class="sr-only" for="deleted-type">Record type</label><select class="input" id="deleted-type" name="type" data-autosubmit>@foreach($counts as $name => $count)<option value="{{ $name }}" @selected($type === $name)>{{ ['users' => 'Users', 'links' => 'Links', 'qr_codes' => 'QR codes', 'unsafe_urls' => 'Blocked URLs', 'celebrations' => 'Celebrations', 'greeting_cards' => 'Greeting cards'][$name] }} ({{ number_format($count) }})</option>@endforeach</select>
        <div class="search"><x-icon name="search"/><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search deleted records" aria-label="Search deleted records" maxlength="200"></div>
    </form></div>
    <div class="table-wrap"><table class="table cards"><thead><tr><th scope="col">Record</th><th scope="col">Deleted, UTC</th><th scope="col">History</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead><tbody>
    @forelse($records as $record)
        <tr>
            <td data-label="Record" class="break" style="max-width:420px">
                @if($type === 'users')<strong>{{ $record->name }}</strong><span class="sub">{{ $record->email }}</span>
                @elseif($type === 'celebrations')<strong>{{ $record->name }}</strong><span class="sub">/celebration/{{ $record->slug }}</span>
                @elseif($type === 'greeting_cards')<strong>For {{ $record->to_name }}</strong><span class="sub">/cards/{{ $record->slug }}</span>
                @else @if($type === 'links')<strong class="mono">/{{ $record->shortened_url }}</strong>@endif<span class="sub">{{ $record->url }}</span>@endif
            </td>
            <td data-label="Deleted" class="faint num">{{ $record->deleted_at->utc()->format('d M Y, H:i') }}</td>
            <td data-label="History"><details><summary class="small">Show</summary>@forelse($events->get($record->id, collect()) as $event)<p class="small" style="margin-top:6px">{{ ucfirst($event->action) }} {{ $event->created_at }}<br>{{ $event->actor_id ? 'By user #' . $event->actor_id : 'By the system' }}@if($event->reason)<br>“{{ $event->reason }}”@endif</p>@empty<p class="small faint">No history was recorded.</p>@endforelse</details></td>
            <td data-label=""><div class="actions">
                @if(in_array($type, ['links', 'qr_codes', 'unsafe_urls'], true))<x-visit-link :url="$record->url" :risky="$type === 'unsafe_urls' || $record->blocked_at"/>@endif
                @if($type === 'links')<a class="icon-btn" href="{{ route('admin.link.analytics', $record->id) }}" title="Full record" aria-label="View analytics and evidence"><x-icon name="chart-column"/></a>@endif
                <form method="POST" action="{{ route('admin.deleted-records.restore', [$type, $record->id]) }}" data-confirm="Suspensions, limits and safety rules stay as they were." data-confirm-title="Restore this record?" data-confirm-label="Restore" data-confirm-tone="plain">@csrf<button class="btn quiet sm" type="submit"><x-icon name="rotate-ccw"/> Restore</button></form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="4"><div class="empty"><x-buddy who="share"/><strong>Nothing here</strong><p>No deleted records match.</p></div></td></tr>
    @endforelse
    </tbody></table></div>
    {{ $records->links() }}
    <p class="panel-foot">Restoring an account does not bring back revoked API keys or change billing.</p>
</section>
@endsection
