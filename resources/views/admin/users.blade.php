@extends('admin.layout')

@section('page-title', 'Users')
@section('breadcrumb', 'Admin / Users')

@section('content')
@php
    $sortUrl = function (string $column) use ($sort, $direction) {
        $nextDirection = ($sort === $column && $direction === 'asc') ? 'desc' : 'asc';
        return route('admin.users', array_merge(request()->except('page'), ['sort' => $column, 'direction' => $nextDirection]));
    };
    $sortIcon = function (string $column) use ($sort, $direction) {
        if ($sort !== $column) {
            return 'fa-sort';
        }
        return $direction === 'asc' ? 'fa-sort-up' : 'fa-sort-down';
    };
@endphp

<div class="admin-page-hero">
    <div>
        <span class="admin-kicker">Access control</span>
        <h2>User management</h2>
        <p>Review customers, create internal accounts, manage admin access, and keep suspicious accounts under control.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn-admin btn-admin-primary btn-admin-lg">
        <i class="fas fa-user-plus"></i> Create user
    </a>
</div>

<div class="admin-metric-row">
    <a class="admin-mini-stat {{ $status === 'all' ? 'active' : '' }}" href="{{ route('admin.users') }}">
        <span>Total users</span><strong>{{ number_format($summary['total']) }}</strong>
    </a>
    <a class="admin-mini-stat {{ $status === 'active' ? 'active' : '' }}" href="{{ route('admin.users', ['status' => 'active']) }}">
        <span>Active users</span><strong>{{ number_format($summary['active']) }}</strong>
    </a>
    <a class="admin-mini-stat {{ $status === 'admin' ? 'active' : '' }}" href="{{ route('admin.users', ['status' => 'admin']) }}">
        <span>Admins</span><strong>{{ number_format($summary['admin']) }}</strong>
    </a>
    <a class="admin-mini-stat {{ $status === 'banned' ? 'active' : '' }}" href="{{ route('admin.users', ['status' => 'banned']) }}">
        <span>Banned</span><strong>{{ number_format($summary['banned']) }}</strong>
    </a>
</div>

<div class="admin-filter-card">
    <form action="{{ route('admin.users') }}" method="GET" class="admin-filter-grid admin-users-filters">
        <label>
            <span>Search</span>
            <input class="admin-input" type="text" name="search" value="{{ $search }}" placeholder="Name or email">
        </label>
        <label>
            <span>Status</span>
            <select class="admin-input" name="status">
                <option value="all" @selected($status === 'all')>All users</option>
                <option value="active" @selected($status === 'active')>Active only</option>
                <option value="admin" @selected($status === 'admin')>Admins only</option>
                <option value="banned" @selected($status === 'banned')>Banned only</option>
            </select>
        </label>
        <label>
            <span>Email verification</span>
            <select class="admin-input" name="verification">
                <option value="all" @selected($verification === 'all')>All emails</option>
                <option value="verified" @selected($verification === 'verified')>Verified only</option>
                <option value="unverified" @selected($verification === 'unverified')>Unverified only</option>
            </select>
        </label>
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="direction" value="{{ $direction }}">
        <div class="admin-filter-actions">
            <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-filter"></i> Apply filters</button>
            @if($search !== '' || $status !== 'all' || $verification !== 'all')
                <a href="{{ route('admin.users') }}" class="btn-admin btn-admin-warning">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="admin-table-card">
    <div class="admin-table-header">
        <div>
            <div class="admin-table-title">Users</div>
            <div class="admin-table-sub">
                Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} of {{ number_format($users->total()) }} results
            </div>
        </div>
        <div class="admin-chip-row">
            <span class="admin-chip"><i class="fas fa-shield-halved"></i> Admin protected</span>
            <span class="admin-chip"><i class="fas fa-database"></i> Links preserved on delete</span>
        </div>
    </div>

    <div class="admin-table-responsive">
        <table class="admin-table admin-table-modern">
            <thead>
                <tr>
                    <th><a class="sort-link" href="{{ $sortUrl('name') }}">User <i class="fas {{ $sortIcon('name') }}"></i></a></th>
                    <th><a class="sort-link" href="{{ $sortUrl('email') }}">Email <i class="fas {{ $sortIcon('email') }}"></i></a></th>
                    <th><a class="sort-link" href="{{ $sortUrl('links') }}">Links <i class="fas {{ $sortIcon('links') }}"></i></a></th>
                    <th><a class="sort-link" href="{{ $sortUrl('qr') }}">QR <i class="fas {{ $sortIcon('qr') }}"></i></a></th>
                    <th><a class="sort-link" href="{{ $sortUrl('joined') }}">Joined <i class="fas {{ $sortIcon('joined') }}"></i></a></th>
                    <th><a class="sort-link" href="{{ $sortUrl('status') }}">Status <i class="fas {{ $sortIcon('status') }}"></i></a></th>
                    <th class="admin-actions-cell">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="admin-user-cell">
                            <div class="admin-avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                            <div>
                                <div class="admin-user-name">{{ $user->name }}</div>
                                <div class="admin-user-meta">ID #{{ $user->id }} · {{ ucfirst($user->plan()) }} plan</div>
                            </div>
                        </div>
                    </td>
                    <td class="admin-muted"><div class="admin-email-cell"><span class="admin-verification-icon {{ $user->hasVerifiedEmail() ? 'verified' : 'unverified' }}" role="img" tabindex="0" title="{{ $user->hasVerifiedEmail() ? 'Email verified' : 'Email not verified' }}" aria-label="{{ $user->hasVerifiedEmail() ? 'Email verified' : 'Email not verified' }}"><i class="fas {{ $user->hasVerifiedEmail() ? 'fa-circle-check' : 'fa-circle-exclamation' }}" aria-hidden="true"></i></span><span>{{ $user->email }}</span></div></td>
                    <td><span class="metric-pill purple">{{ number_format($user->links_count) }}</span></td>
                    <td><span class="metric-pill green">{{ number_format($user->qr_codes_count) }}</span></td>
                    <td class="admin-muted">{{ optional($user->created_at)->format('d M Y') }}</td>
                    <td>
                        @if($user->is_admin)
                            <span class="badge-admin"><i class="fas fa-crown"></i> Admin</span>
                        @elseif($user->is_banned)
                            <span class="badge-banned"><i class="fas fa-ban"></i> Banned</span>
                        @else
                            <span class="badge-active"><i class="fas fa-check"></i> Active</span>
                        @endif
                    </td>
                    <td class="admin-actions-cell">
                        <div class="admin-action-cluster">
                            <a href="{{ route('admin.user.links', $user->id) }}" class="admin-icon-action links" title="View links" aria-label="View links for {{ $user->name }}"><i class="fas fa-link" aria-hidden="true"></i></a>
                            <a href="{{ route('admin.analytics.user', $user->id) }}" class="admin-icon-action analytics" title="View analytics" aria-label="View analytics for {{ $user->name }}"><i class="fas fa-chart-pie" aria-hidden="true"></i></a>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="admin-icon-action edit" title="Edit user" aria-label="Edit {{ $user->name }}"><i class="fas fa-pen" aria-hidden="true"></i></a>

                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.user.toggle-admin', $user->id) }}" data-confirm="{{ ($user->is_admin ? 'Remove admin access from ' : 'Make admin: ') . $user->name . '?' }}" onsubmit="return confirm(this.dataset.confirm)">
                                    @csrf
                                    <button type="submit" class="admin-icon-action role" title="{{ $user->is_admin ? 'Remove admin access' : 'Make admin' }}" aria-label="{{ $user->is_admin ? 'Remove admin access from' : 'Make admin:' }} {{ $user->name }}">
                                        <i class="fas {{ $user->is_admin ? 'fa-user-minus' : 'fa-user-shield' }}" aria-hidden="true"></i>
                                    </button>
                                </form>

                                @if(!$user->is_admin)
                                    <form method="POST" action="{{ route('admin.user.toggle-ban', $user->id) }}" data-confirm="{{ ($user->is_banned ? 'Unban ' : 'Ban ') . $user->name . '?' }}" onsubmit="return confirm(this.dataset.confirm)">
                                        @csrf
                                        <button type="submit" class="admin-icon-action ban" title="{{ $user->is_banned ? 'Unban user' : 'Ban user' }}" aria-label="{{ $user->is_banned ? 'Unban' : 'Ban' }} {{ $user->name }}">
                                            <i class="fas {{ $user->is_banned ? 'fa-check-circle' : 'fa-ban' }}" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('admin.users.delete', $user->id) }}" data-confirm="{{ 'Delete ' . $user->name . '? Their public links and QR codes will be preserved but detached from the account.' }}" onsubmit="return confirm(this.dataset.confirm)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-icon-action delete" title="Delete user" aria-label="Delete {{ $user->name }}"><i class="fas fa-trash" aria-hidden="true"></i></button>
                                </form>
                            @else
                                <span class="admin-current-user">You</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="admin-empty-state">
                            <i class="fas fa-users"></i>
                            <strong>No users found</strong>
                            <span>Try a different search or clear filters.</span>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->total() > 0)
        <div class="admin-pagination">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
