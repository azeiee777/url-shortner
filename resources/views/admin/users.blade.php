@extends('layouts.workspace')
@section('title', 'Users | TinyUrls admin')
@section('heading', 'Users')
@section('lead', 'Names and emails are stored encrypted. Search matches the start of any word.')
@section('head-actions')<a href="{{ route('admin.users.create') }}" class="btn sm"><x-icon name="user-plus"/> Add user</a>@endsection
@php($sortUrl = fn (string $column) => route('admin.users', array_merge(request()->except('page'), ['sort' => $column, 'direction' => $sort === $column && $direction === 'desc' ? 'asc' : 'desc'])))
@section('content')
<div class="stat-strip">@foreach(['all' => ['All users', 'total'], 'active' => ['Active', 'active'], 'admin' => ['Admins', 'admin'], 'banned' => ['Suspended', 'banned']] as $key => [$label, $count])<a class="stat" href="{{ route('admin.users', $key === 'all' ? [] : ['status' => $key]) }}" @if($status === $key) aria-current="page" @endif><span>{{ $label }}</span><strong>{{ number_format($summary[$count]) }}</strong></a>@endforeach</div>
<section class="panel">
    <div class="panel-head"><form action="{{ route('admin.users') }}" method="GET" class="toolbar grow" role="search">
        <div class="search"><x-icon name="search"/><label class="sr-only" for="user-search">Search users</label><input class="input" id="user-search" type="search" name="search" value="{{ $search }}" placeholder="Name or email" maxlength="200"></div>
        <input type="hidden" name="status" value="{{ $status }}"><input type="hidden" name="sort" value="{{ $sort }}"><input type="hidden" name="direction" value="{{ $direction }}">
        <label class="sr-only" for="user-verification">Email status</label><select class="input" id="user-verification" name="verification" data-autosubmit>@foreach(['all' => 'Any email status', 'verified' => 'Email confirmed', 'unverified' => 'Email not confirmed'] as $value => $label)<option value="{{ $value }}" @selected($verification === $value)>{{ $label }}</option>@endforeach</select>
        @if($search !== '' || $status !== 'all' || $verification !== 'all')<a href="{{ route('admin.users') }}" class="btn ghost sm">Clear</a>@endif
    </form></div>
    <div class="table-wrap"><table class="table cards">
        <thead><tr><th scope="col">User</th>@foreach(['links' => 'Links', 'qr' => 'QR codes', 'joined' => 'Joined', 'status' => 'Status'] as $column => $label)<th scope="col"><a class="sort" href="{{ $sortUrl($column) }}" @if($sort === $column) aria-current="true" @endif>{{ $label }} @if($sort === $column)<x-icon :name="$direction === 'asc' ? 'chevron-up' : 'chevron-down'"/>@endif</a></th>@endforeach<th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
        @forelse($users as $user)
            @php($verified = $user->hasVerifiedEmail())
            <tr>
                <td data-label="User"><div class="row" style="flex-wrap:nowrap"><span class="avatar" aria-hidden="true">{{ $user->initial() }}</span><div style="min-width:0"><a href="{{ route('admin.user.links', $user->id) }}" style="color:inherit;font-weight:550;text-decoration:none">{{ $user->name }}</a><span class="sub break">{{ $user->email }} <span style="color:var(--{{ $verified ? 'good' : 'warn' }})"><x-icon :name="$verified ? 'circle-check' : 'circle-alert'" :label="$verified ? 'Email verified' : 'Email not verified'"/></span></span></div></div></td>
                <td data-label="Links" class="num">{{ number_format($user->links_count) }}</td><td data-label="QR codes" class="num">{{ number_format($user->qr_codes_count) }}</td><td data-label="Joined" class="faint num">{{ $user->created_at?->format('d M Y') }}</td>
                <td data-label="Status"><span class="row" style="--gap:5px">@if($user->is_admin)<span class="badge iris"><x-icon name="crown"/> Admin</span>@elseif($user->is_banned)<span class="badge bad"><x-icon name="ban"/> Suspended</span>@else<span class="badge good">Active</span>@endif @if($user->isPro())<span class="badge ink">Pro</span>@endif</span></td>
                <td data-label=""><div class="actions">
                    <a href="{{ route('admin.analytics.user', $user->id) }}" class="icon-btn" title="Analytics" aria-label="Analytics for {{ $user->name }}"><x-icon name="chart-column"/></a>
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="icon-btn" title="Edit" aria-label="Edit {{ $user->name }}"><x-icon name="pencil"/></a>
                    @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.user.toggle-admin', $user->id) }}" data-confirm="{{ $user->is_admin ? 'They lose access to this admin area.' : 'They will be able to see and manage every account and link.' }}" data-confirm-title="{{ $user->is_admin ? 'Remove admin access?' : 'Make this person an admin?' }}" data-confirm-label="{{ $user->is_admin ? 'Remove access' : 'Make admin' }}">@csrf<button type="submit" class="icon-btn" title="{{ $user->is_admin ? 'Remove admin access' : 'Make admin' }}" aria-label="{{ $user->is_admin ? 'Remove admin access from' : 'Make admin:' }} {{ $user->name }}"><x-icon :name="$user->is_admin ? 'shield-ban' : 'shield'"/></button></form>
                        @unless($user->is_admin)<form method="POST" action="{{ route('admin.user.toggle-ban', $user->id) }}" data-confirm="{{ $user->is_banned ? 'They can sign in again and their links start working.' : 'They are signed out and every link they own stops opening.' }}" data-confirm-title="{{ $user->is_banned ? 'Lift this suspension?' : 'Suspend this account?' }}" data-confirm-label="{{ $user->is_banned ? 'Lift suspension' : 'Suspend account' }}">@csrf<button type="submit" class="icon-btn" title="{{ $user->is_banned ? 'Lift suspension' : 'Suspend' }}" aria-label="{{ $user->is_banned ? 'Lift suspension for' : 'Suspend' }} {{ $user->name }}"><x-icon :name="$user->is_banned ? 'user-check' : 'ban'"/></button></form>@endunless
                        <form method="POST" action="{{ route('admin.users.delete', $user->id) }}" data-confirm="They can no longer sign in. Their links stay online and you can restore the account later." data-confirm-title="Delete this account?" data-confirm-label="Delete account">@csrf @method('DELETE')<button type="submit" class="icon-btn danger" title="Delete" aria-label="Delete {{ $user->name }}"><x-icon name="trash-2"/></button></form>
                    @else<span class="badge">You</span>@endif
                </div></td>
            </tr>
        @empty
            <tr><td colspan="6"><div class="empty"><x-sticker icon="users"/><strong>No users found</strong><p>Try the start of a name or email address.</p></div></td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $users->links() }}
</section>
@endsection
