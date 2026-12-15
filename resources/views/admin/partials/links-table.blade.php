<div class="table-wrap"><table class="table cards">
    <thead><tr><th scope="col">Short link</th><th scope="col">Goes to</th>@if($showOwner ?? true)<th scope="col">Owner</th>@endif<th scope="col" class="right">Clicks</th><th scope="col">Created</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
    <tbody>
    @forelse($links as $link)
        <tr>
            <td data-label="Short link"><a class="short-link" href="{{ route('admin.link.analytics', $link->id) }}">/{{ $link->shortened_url }}</a><div class="tags">@if($link->blocked_at)<span class="badge bad">Blocked</span>@elseif($link->risk_score >= \App\Services\LinkRisk::HIGH)<span class="badge bad">High risk</span>@elseif($link->risk_score >= \App\Services\LinkRisk::REVIEW)<span class="badge warn">Suspicious</span>@endif</div></td>
            <td data-label="Goes to"><span class="truncate muted" title="{{ $link->url }}">{{ $link->url }}</span></td>
            @if($showOwner ?? true)<td data-label="Owner">@if($link->user)<a href="{{ route('admin.user.links', $link->user_id) }}">{{ $link->user->name }}</a>@else<span class="faint">Guest</span>@endif</td>@endif
            <td data-label="Clicks" class="right num">{{ number_format($link->click_count) }}</td>
            <td data-label="Created" class="faint num">{{ $link->created_at->format('d M Y') }}</td>
            <td data-label="">@include('admin.partials.link-actions')</td>
        </tr>
    @empty
        <tr><td colspan="6"><div class="empty"><x-sticker icon="link"/><strong>No links found</strong></div></td></tr>
    @endforelse
    </tbody>
</table></div>
