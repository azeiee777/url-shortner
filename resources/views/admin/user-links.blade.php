@extends('admin.layout')

@section('page-title', $user->name . "'s Links")
@section('breadcrumb', 'Admin / Users / ' . $user->name)

@section('content')
<!-- User Info Card -->
<div class="user-info-card">
    <div class="user-info-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
    <div>
        <div class="user-info-name">
            {{ $user->name }}
            @if($user->is_admin) <span class="badge-admin" style="margin-left:8px;"><i class="fas fa-crown" style="font-size:0.6rem;"></i> Admin</span> @endif
            @if($user->is_banned) <span class="badge-banned" style="margin-left:8px;"><i class="fas fa-ban" style="font-size:0.6rem;"></i> Banned</span> @endif
        </div>
        <div class="user-info-email">{{ $user->email }} · Joined {{ $user->created_at->format('d M Y') }}</div>
    </div>
    <div class="user-info-stats">
        <div style="text-align:center;">
            <div class="user-info-stat-num">{{ $user->links_count }}</div>
            <div class="user-info-stat-label">Links</div>
        </div>
        <div style="text-align:center;">
            <div class="user-info-stat-num">{{ $user->qr_codes_count }}</div>
            <div class="user-info-stat-label">QR Codes</div>
        </div>
    </div>
</div>

<!-- Links Table -->
<div class="admin-table-card">
    <div class="admin-table-header">
        <div>
            <div class="admin-table-title"><i class="fas fa-link" style="color:#4F46E5;"></i> {{ $user->name }}'s Links</div>
            <div class="admin-table-sub">{{ $links->total() }} link{{ $links->total() !== 1 ? 's' : '' }}</div>
        </div>
        <a href="{{ route('admin.users') }}" class="btn-admin btn-admin-primary">
            <i class="fas fa-arrow-left"></i> Back to Users
        </a>
    </div>
    <div class="admin-table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Short URL</th>
                <th>Original URL</th>
                <th>Clicks</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($links as $link)
            <tr id="link-row-{{ $link->id }}">
                <td>
                    <a href="{{ url($link->shortened_url) }}" target="_blank" class="link-short">
                        <i class="fas fa-external-link-alt" style="font-size:0.65rem;"></i>
                        /{{ $link->shortened_url }}
                    </a>
                </td>
                <td><span class="link-original" title="{{ $link->url }}">{{ $link->url }}</span></td>
                <td><span class="badge-clicks"><i class="fas fa-chart-line" style="font-size:0.7rem;"></i> {{ number_format($link->click_count ?? 0) }}</span></td>
                <td style="font-size:0.82rem; color:#9ca3af;">{{ $link->created_at->format('d M Y, H:i') }}</td>
                <td>
                    @include('admin.partials.link-analytics-action')
                    <button type="button" class="admin-icon-action delete" title="Delete link" aria-label="Delete link" data-delete-link data-action="{{ route('admin.link.delete', $link->id) }}" data-link-name="/{{ $link->shortened_url }}">
                        <i class="fas fa-trash" aria-hidden="true"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:40px; color:#9ca3af;">
                    <i class="fas fa-link" style="font-size:2rem; margin-bottom:8px; display:block;"></i>
                    This user has no links
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    @if ($links->total() > 0)
        <div class="admin-pagination">{{ $links->links() }}</div>
    @endif
</div>

<!-- Delete Modal -->
<div class="delete-modal-bg" id="deleteModal" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle" aria-describedby="deleteModalDescription" tabindex="-1">
    <div class="delete-modal">
        <h3 id="deleteModalTitle"><i class="fas fa-trash" style="color:#ef4444;" aria-hidden="true"></i> Delete Link</h3>
        <p id="deleteModalDescription">Are you sure you want to delete <strong id="deleteLinkName"></strong>? This action cannot be undone.</p>
        <form id="deleteForm" method="POST">
            @csrf @method('DELETE')
            <label for="deleteReason">Reason for deletion</label>
            <textarea id="deleteReason" name="reason" placeholder="Required, up to 500 characters" maxlength="500" required></textarea>
            <div class="delete-modal-actions">
                <button type="button" class="btn-admin btn-admin-warning" data-close-delete>Cancel</button>
                <button type="submit" class="btn-admin btn-admin-danger"><i class="fas fa-trash"></i> Delete</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/admin-link-dialog.js') }}?v=20260928-1" defer></script>
@endsection
