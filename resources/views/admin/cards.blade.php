@extends('layouts.workspace')
@section('title', 'Greeting cards | TinyUrls admin')
@section('heading', 'Greeting cards')
@section('lead', 'Cards people made. Messages are private, so they stay hidden here unless a card has been reported.')
@section('content')
<div class="stat-strip">@foreach($summary as $label => $number)<div class="stat"><span>{{ $label }}</span><strong>{{ number_format($number) }}</strong></div>@endforeach</div>
<div class="row between">
    <nav class="tabs" aria-label="Card status">@foreach(['all' => 'All', 'reported' => 'Reported', 'blocked' => 'Blocked'] as $key => $label)<a href="{{ route('admin.cards', ['status' => $key]) }}" @if($status === $key) aria-current="page" @endif>{{ $label }}</a>@endforeach</nav>
    <form method="GET" class="toolbar" role="search"><div class="search"><x-icon name="search"/><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Paste a card link" aria-label="Find a card by its link" maxlength="300"></div></form>
</div>
<section class="panel">
    <div class="table-wrap"><table class="table cards"><thead><tr><th scope="col">Card</th><th scope="col">Made by</th><th scope="col">Opened</th><th scope="col">Reports</th><th scope="col">When</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead><tbody>
    @forelse($cards as $card)
        <tr>
            <td data-label="Card"><strong class="mono">/cards/{{ $card->slug }}</strong><span class="sub">{{ config("cards.occasions.{$card->occasion}.name") }}, {{ config("cards.scenes.{$card->scene}.name") }}{{ $card->photo_path ? ', photo' : '' }}{{ $card->voice_path ? ', voice' : '' }}</span>@if($card->reports_count)<span class="sub break" style="max-width:420px"><b>{{ $card->from_name }} to {{ $card->to_name }}:</b> {{ $card->message }}</span>@endif</td>
            <td data-label="Made by">@if($card->user)<a href="{{ route('admin.user.links', $card->user_id) }}">{{ $card->user->name }}</a>@else Guest @endif</td>
            <td data-label="Opened" class="num">{{ number_format($card->opens) }}<span class="sub">{{ number_format($card->replies_count) }} replies</span></td>
            <td data-label="Reports">@if($card->reports_count)<span class="badge bad">{{ $card->reports_count }}</span>@foreach($card->reports->take(3) as $report)<span class="sub">{{ \App\Http\Controllers\GreetingCardController::REPORT_REASONS[$report->reason] ?? $report->reason }}@if($report->details): “{{ $report->details }}”@endif</span>@endforeach @else None @endif</td>
            <td data-label="When" class="faint num">{{ $card->created_at->format('d M Y, H:i') }}</td>
            <td data-label=""><div class="actions">@if(!$card->blocked_at)<a class="btn quiet sm" href="{{ $card->url() }}" target="_blank" rel="noopener">Open</a>@endif<form method="POST" action="{{ route('admin.cards.block', $card->id) }}" data-confirm="{{ $card->blocked_at ? 'Anyone with the link can open it again.' : 'Its link, photo and voice note stop opening straight away.' }}" data-confirm-title="{{ $card->blocked_at ? 'Unblock this card?' : 'Block this card?' }}" data-confirm-label="{{ $card->blocked_at ? 'Unblock' : 'Block card' }}" @if($card->blocked_at) data-confirm-tone="plain" @endif>@csrf<button type="submit" class="btn {{ $card->blocked_at ? 'quiet' : 'danger-quiet' }} sm">{{ $card->blocked_at ? 'Unblock' : 'Block' }}</button></form></div></td>
        </tr>
    @empty
        <tr><td colspan="6"><div class="empty"><x-buddy who="share"/><strong>No cards here</strong></div></td></tr>
    @endforelse
    </tbody></table></div>
    {{ $cards->links() }}
</section>
@endsection
