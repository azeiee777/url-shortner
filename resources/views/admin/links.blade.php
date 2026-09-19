@extends('admin.layout')

@section('page-title', 'All Links')
@section('breadcrumb', 'Admin / Links')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
    <div>
        <h2 style="font-size:1.15rem; font-weight:700;">All Links</h2>
        <p style="font-size:0.82rem; color:#9ca3af;">{{ $links->total() }} link{{ $links->total() !== 1 ? 's' : '' }} across all users</p>
    </div>
    <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
        <form action="{{ route('admin.links') }}" method="GET" class="admin-search">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search URL or alias…">
            <input type="hidden" name="sort" value="{{ $sort ?? 'latest' }}">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
            @if($search)
                <a href="{{ route('admin.links', ['sort' => $sort]) }}" class="btn-admin btn-admin-warning">Clear</a>
            @endif
        </form>
        <div style="display:flex; gap:4px;">
            <a href="{{ route('admin.links', ['search' => $search, 'sort' => 'latest']) }}"
               class="btn-admin {{ ($sort ?? 'latest') === 'latest' ? 'btn-admin-primary' : '' }}" style="{{ ($sort ?? 'latest') !== 'latest' ? 'background:#f3f4f6; color:#6b7280;' : '' }}">
                <i class="fas fa-clock"></i> Latest
            </a>
            <a href="{{ route('admin.links', ['search' => $search, 'sort' => 'clicks']) }}"
               class="btn-admin {{ $sort === 'clicks' ? 'btn-admin-primary' : '' }}" style="{{ $sort !== 'clicks' ? 'background:#f3f4f6; color:#6b7280;' : '' }}">
                <i class="fas fa-fire"></i> Top Clicks
            </a>
        </div>
    </div>
</div>

<div class="admin-table-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Short URL</th>
                <th>Original URL</th>
                <th>Owner</th>
                <th>Clicks</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($links as $link)
            <tr>
                <td>
                    <a href="{{ url($link->shortened_url) }}" target="_blank" class="link-short">
                        <i class="fas fa-external-link-alt" style="font-size:0.65rem;"></i>
                        /{{ $link->shortened_url }}
                    </a>
                </td>
                <td><span class="link-original" title="{{ $link->url }}">{{ $link->url }}</span></td>
                <td>
                    @if($link->user)
                        <a href="{{ route('admin.user.links', $link->user_id) }}" style="color:#374151; text-decoration:none; font-weight:500; font-size:0.85rem;">
                            {{ $link->user->name }}
                        </a>
                    @else
                        <span style="color:#9ca3af; font-size:0.85rem;">Guest</span>
                    @endif
                </td>
                <td>
                    <span class="badge-clicks">
                        <i class="fas fa-chart-line" style="font-size:0.7rem;"></i>
                        {{ number_format($link->click_count ?? 0) }}
                    </span>
                </td>
                <td style="font-size:0.82rem; color:#9ca3af;">{{ $link->created_at->format('d M Y') }}</td>
                <td>
                    <button class="btn-admin btn-admin-danger" onclick="openDeleteModal({{ $link->id }}, '/{{ $link->shortened_url }}')">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; padding:40px; color:#9ca3af;">
                    <i class="fas fa-link" style="font-size:2rem; margin-bottom:8px; display:block;"></i>
                    No links found{{ $search ? " matching \"{$search}\"" : '' }}
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($links->hasPages())
        <div class="admin-pagination">{{ $links->links() }}</div>
    @endif
</div>

<!-- Delete Modal -->
<div class="delete-modal-bg" id="deleteModal">
    <div class="delete-modal">
        <h3><i class="fas fa-trash" style="color:#ef4444;"></i> Delete Link</h3>
        <p>Are you sure you want to delete <strong id="deleteLinkName"></strong>? This action cannot be undone.</p>
        <form id="deleteForm" method="POST">
            @csrf @method('DELETE')
            <textarea name="reason" placeholder="Reason for deletion (required)…" required></textarea>
            <div class="delete-modal-actions">
                <button type="button" class="btn-admin btn-admin-warning" onclick="closeDeleteModal()">Cancel</button>
                <button type="submit" class="btn-admin btn-admin-danger"><i class="fas fa-trash"></i> Delete</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function openDeleteModal(id, name) {
    document.getElementById('deleteLinkName').textContent = name;
    document.getElementById('deleteForm').action = '/admin/links/' + id;
    document.getElementById('deleteModal').classList.add('show');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('show');
}
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});
</script>
@endsection
