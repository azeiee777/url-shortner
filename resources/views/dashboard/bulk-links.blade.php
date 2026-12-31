@extends('layouts.workspace', ['suppressAds' => true])
@section('title', 'Bulk create | TinyUrls')
@section('heading', 'Bulk create')
@section('lead', 'Shorten up to 100 addresses at once. Each one is checked for safety.')
@section('content')
@if($results = session('bulk_results'))
<section class="panel">
    <div class="panel-head"><div><h2>{{ collect($results)->whereNotNull('short_url')->count() }} of {{ count($results) }} links created</h2><p>Only retry rows marked as not created.</p></div><button type="button" class="btn quiet sm" data-export="bulk-results"><x-icon name="download"/> Export CSV</button></div>
    <div class="table-wrap"><table class="table cards" id="bulk-results"><thead><tr><th scope="col">Row</th><th scope="col">Destination</th><th scope="col">Result</th></tr></thead><tbody>
        @foreach($results as $result)<tr><td data-label="Row" class="num">{{ $result['row'] }}</td><td data-label="Destination" class="break">{{ $result['url'] }}</td><td data-label="Result">@if(isset($result['short_url']))<a class="short-link" style="max-width:none" href="{{ $result['short_url'] }}" target="_blank" rel="noopener">{{ $result['short_url'] }}</a>@else<span class="error">{{ $result['error'] }}</span>@endif</td></tr>@endforeach
    </tbody></table></div>
</section>
@endif
<form method="POST" action="{{ route('dashboard.bulk.store') }}" class="panel">@csrf
    <div class="panel-body stack" style="--gap:18px">
        <div class="stack" style="--gap:6px"><x-field name="urls" id="bulk-urls" type="textarea" label="Web addresses, one per line" rows="10" maxlength="210000" placeholder="https://example.com/first-page" data-lines="bulk-count" required/><p class="hint" id="bulk-count" role="status">0 of 100</p></div>
        <div style="max-width:420px"><x-field name="campaign" label="Campaign label (optional)" maxlength="80" placeholder="Diwali 2026"/></div>
        <div><button class="btn iris" type="submit" data-busy="Creating links…"><span>Create links</span></button></div>
    </div>
</form>
@endsection
