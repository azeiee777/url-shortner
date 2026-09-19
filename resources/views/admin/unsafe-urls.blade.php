@extends('admin.layout')

@section('page-title', 'Blocked URLs')
@section('breadcrumb', 'Admin / Security / Blocked URLs')

@section('content')
<div style="margin-bottom:20px;">
    <h2 style="font-size:1.15rem; font-weight:700;">Blocked URL Attempts</h2>
    <p style="font-size:0.82rem; color:#9ca3af;">{{ $unsafeUrls->total() }} unsafe URL{{ $unsafeUrls->total() !== 1 ? 's' : '' }} blocked</p>
</div>

<div class="admin-table-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>URL</th>
                <th>Reason</th>
                <th>Source</th>
                <th>Status</th>
                <th>User</th>
                <th>IP Address</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @forelse($unsafeUrls as $unsafe)
            <tr>
                <td>
                    <span class="link-original" style="max-width:220px; color:#ef4444;" title="{{ $unsafe->url }}">
                        {{ $unsafe->url }}
                    </span>
                </td>
                <td style="font-size:0.82rem; max-width:200px;">{{ $unsafe->reason }}</td>
                <td>
                    @if($unsafe->source === 'google')
                        <span style="background:rgba(234,179,8,0.1); color:#ca8a04; padding:3px 10px; border-radius:6px; font-size:0.75rem; font-weight:600;">
                            <i class="fab fa-google" style="font-size:0.65rem;"></i> Google
                        </span>
                    @else
                        <span class="badge-admin">
                            <i class="fas fa-shield-halved" style="font-size:0.65rem;"></i> Local
                        </span>
                    @endif
                </td>
                <td><span class="badge-banned">{{ ucfirst($unsafe->status) }}</span></td>
                <td>
                    @if($unsafe->user)
                        <a href="{{ route('admin.user.links', $unsafe->user_id) }}" style="color:#374151; text-decoration:none; font-weight:500; font-size:0.85rem;">
                            {{ $unsafe->user->name }}
                        </a>
                    @else
                        <span style="color:#9ca3af; font-size:0.85rem;">Guest</span>
                    @endif
                </td>
                <td style="font-family:monospace; font-size:0.8rem;">{{ $unsafe->ip_address }}</td>
                <td style="font-size:0.8rem; color:#9ca3af; white-space:nowrap;">{{ $unsafe->created_at->format('d M Y, H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; padding:40px; color:#9ca3af;">
                    <i class="fas fa-shield-halved" style="font-size:2rem; margin-bottom:8px; display:block; color:#10b981;"></i>
                    No unsafe URLs blocked yet — your users are safe! 🎉
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($unsafeUrls->hasPages())
        <div class="admin-pagination">{{ $unsafeUrls->links() }}</div>
    @endif
</div>
@endsection
