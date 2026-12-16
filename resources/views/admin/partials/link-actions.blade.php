<div class="actions">
    <x-visit-link :url="$link->url" :risky="$link->blocked_at || $link->risk_score >= \App\Services\LinkRisk::REVIEW"/>
    <a href="{{ route('admin.link.analytics', $link->id) }}" class="icon-btn" title="Full record" aria-label="View analytics for /{{ $link->shortened_url }}"><x-icon name="chart-column"/></a>
    @if($link->blocked_at)<form method="POST" action="{{ route('admin.link.unblock', $link->id) }}">@csrf<button type="submit" class="icon-btn" title="Unblock link" aria-label="Unblock /{{ $link->shortened_url }}"><x-icon name="lock-open"/></button></form>@endif
    <form method="POST" action="{{ route('admin.link.delete', $link->id) }}" data-confirm="It stops working everywhere. You can restore it from Deleted records." data-confirm-title="Delete /{{ $link->shortened_url }}?" data-confirm-label="Delete link" data-confirm-reason>@csrf @method('DELETE')<button type="submit" class="icon-btn danger" title="Delete link" aria-label="Delete link /{{ $link->shortened_url }}"><x-icon name="trash-2"/></button></form>
</div>
