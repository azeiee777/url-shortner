@extends('admin.layout')

@section('page-title', 'Users')
@section('breadcrumb', 'Admin / Users')

@section('content')
<!-- Search -->
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
    <div>
        <h2 style="font-size:1.15rem; font-weight:700;">All Users</h2>
        <p style="font-size:0.82rem; color:#9ca3af;">{{ $users->total() }} registered user{{ $users->total() !== 1 ? 's' : '' }}</p>
    </div>
    <form action="{{ route('admin.users') }}" method="GET" class="admin-search">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name or email…">
        <button type="submit"><i class="fas fa-search"></i> Search</button>
        @if($search)
            <a href="{{ route('admin.users') }}" class="btn-admin btn-admin-warning">Clear</a>
        @endif
    </form>
</div>

<div class="admin-table-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Links</th>
                <th>QR Codes</th>
                <th>Joined</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="width:36px; height:36px; border-radius:50%; background:linear-gradient(135deg,#4F46E5,#7C3AED); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:0.85rem; flex-shrink:0;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:600; font-size:0.88rem;">{{ $user->name }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-size:0.85rem;">{{ $user->email }}</td>
                <td>
                    <span class="badge-clicks">{{ $user->links_count }}</span>
                </td>
                <td>
                    <span style="background:rgba(5,150,105,0.08); color:#059669; padding:3px 10px; border-radius:8px; font-size:0.8rem; font-weight:700;">
                        {{ $user->qr_codes_count }}
                    </span>
                </td>
                <td style="font-size:0.82rem; color:#9ca3af;">{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    @if($user->is_admin)
                        <span class="badge-admin"><i class="fas fa-crown" style="font-size:0.65rem;"></i> Admin</span>
                    @elseif($user->is_banned)
                        <span class="badge-banned"><i class="fas fa-ban" style="font-size:0.65rem;"></i> Banned</span>
                    @else
                        <span class="badge-active"><i class="fas fa-check" style="font-size:0.65rem;"></i> Active</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        <div style="display:flex; gap:8px;">
                            <a href="{{ route('admin.user.links', $user->id) }}" class="btn-admin btn-admin-primary">
                                <i class="fas fa-link"></i> Links
                            </a>
                            <a href="{{ route('admin.analytics.user', $user->id) }}" class="btn-admin" style="background:#8b5cf6; color:white;">
                                <i class="fas fa-chart-pie"></i> Stats
                            </a>
                        </div>
                        @if(!$user->is_admin)
                            <form method="POST" action="{{ route('admin.user.toggle-ban', $user->id) }}"
                                  onsubmit="return confirm('{{ $user->is_banned ? 'Unban' : 'Ban' }} this user?')">
                                @csrf
                                @if($user->is_banned)
                                    <button type="submit" class="btn-admin btn-admin-success" title="Unban user">
                                        <i class="fas fa-check-circle"></i> Unban
                                    </button>
                                @else
                                    <button type="submit" class="btn-admin btn-admin-danger" title="Ban user">
                                        <i class="fas fa-ban"></i> Ban
                                    </button>
                                @endif
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; padding:40px; color:#9ca3af;">
                    <i class="fas fa-users" style="font-size:2rem; margin-bottom:8px; display:block;"></i>
                    No users found{{ $search ? " matching \"{$search}\"" : '' }}
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($users->hasPages())
        <div class="admin-pagination">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
