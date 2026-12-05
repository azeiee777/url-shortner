@extends('layouts.master')
@section('title', 'Bulk link creation — TinyUrls')
@section('robots', 'noindex, nofollow')
@section('styles')
@include('dashboard.partials.link-tools-style')
@endsection
@section('content')
<section class="tools-page"><div class="container"><div class="tools-wrap">
    <a class="tools-back" href="{{ route('dashboard') }}"><i class="fas fa-arrow-left" aria-hidden="true"></i> Back to your workspace</a>
    <div class="tools-hero"><span class="tools-eyebrow">Pro / Bulk creation</span><h1>Your whole campaign. One batch.</h1><p>Turn a list of destinations into shareable short links. Group them under a campaign, then copy or export the results.</p><div class="tools-limits"><span><i class="fas fa-layer-group" aria-hidden="true"></i> Up to 100 links per batch</span><span><i class="fas fa-shield-alt" aria-hidden="true"></i> Every destination checked</span></div></div>
    @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
    @if(session('bulk_results'))
    @php($results = session('bulk_results'))
    @php($successful = collect($results)->whereNotNull('short_url')->count())
    <div class="tools-panel"><div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3"><div><h2>{{ $successful }} of {{ count($results) }} links created</h2><p class="tools-description mb-0">Successful links are saved in your workspace. Only retry rows marked as not created.</p></div><button id="export-batch" class="tools-button-secondary" type="button"><i class="fas fa-download" aria-hidden="true"></i> Export results</button></div>
        <div class="tools-table-wrap"><table data-table-pager class="tools-table"><thead><tr><th scope="col">Row</th><th scope="col">Destination</th><th scope="col">Result</th></tr></thead><tbody>@foreach($results as $result)<tr><td>{{ $result['row'] }}</td><td style="max-width:350px">{{ $result['url'] }}</td><td style="max-width:360px">@if(isset($result['short_url']))<a href="{{ $result['short_url'] }}" target="_blank" rel="noopener noreferrer">{{ $result['short_url'] }}</a>@else<span class="tools-status tools-error mb-1">Not created</span><div class="tools-help">{{ $result['error'] }}</div>@endif</td></tr>@endforeach</tbody></table></div>
    </div>
    @endif
    <form method="POST" action="{{ route('dashboard.bulk.store') }}" id="bulk-form">@csrf
    <div class="tools-panel"><h2>Paste your destinations</h2><p class="tools-description">One full HTTP or HTTPS URL per line. Each destination can be up to 255 characters. Long batches may stop early; any unprocessed rows will be clearly marked.</p>
        <label class="tools-label" for="bulk-urls">Destination URLs</label><textarea id="bulk-urls" name="urls" class="tools-input" rows="9" maxlength="26000" placeholder="https://example.com/summer-launch&#10;https://example.com/newsletter&#10;https://example.com/event" required>{{ old('urls') }}</textarea><p class="tools-help" id="line-count" aria-live="polite">Up to 100 URLs</p>
        <div class="mt-4" style="max-width:450px"><label class="tools-label" for="bulk-campaign">Campaign <span class="text-muted fw-normal">optional</span></label><input id="bulk-campaign" name="campaign" class="tools-input" maxlength="80" value="{{ old('campaign') }}" placeholder="e.g. Summer launch"><p class="tools-help">Find these links together using the campaign filter in your workspace.</p></div>
    </div><div class="tools-actions"><button class="btn-brand" id="bulk-submit" type="submit"><i class="fas fa-bolt" aria-hidden="true"></i> Create short links</button><a class="tools-button-secondary" href="{{ route('dashboard') }}">Back to workspace</a></div>
    </form>
</div></div></section>
@endsection
@section('scripts')
<script>
document.getElementById('bulk-urls').addEventListener('input',function(){var count=this.value.split(/\r?\n/).filter(function(line){return line.trim();}).length;document.getElementById('line-count').textContent=count+' / 100 URLs';});
document.getElementById('bulk-form').addEventListener('submit',function(){var button=document.getElementById('bulk-submit');button.disabled=true;button.textContent='Creating your links…';});
@if(session('bulk_results'))
document.getElementById('export-batch').addEventListener('click',function(){var results=@json(session('bulk_results'));function cell(value){value=String(value||'');if(/^[=+\-@\t\r]/.test(value)){value="'"+value;}return '"'+value.replace(/"/g,'""')+'"';}var rows=[['Row','Destination','Short URL','Error']].concat(results.map(function(row){return [row.row,row.url,row.short_url||'',row.error||''];}));var csv=rows.map(function(row){return row.map(cell).join(',');}).join('\r\n');var objectUrl=URL.createObjectURL(new Blob(['\uFEFF'+csv],{type:'text/csv;charset=utf-8;'}));var anchor=document.createElement('a');anchor.href=objectUrl;anchor.download='tinyurls-bulk-results.csv';anchor.click();setTimeout(function(){URL.revokeObjectURL(objectUrl);},1000);});
@endif
</script>
@endsection
