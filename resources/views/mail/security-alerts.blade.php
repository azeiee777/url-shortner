New high-risk activity on TinyUrls:

@foreach($alerts as $alert)
- {!! $alert->label() !!}: {!! $alert->summary !!}
@if($alert->reasons)  Why: {!! implode('; ', array_slice($alert->reasons, 0, 3)) !!}
@endif

@endforeach
Review and block them here:
{{ rtrim(config('app.url'), '/') }}/admin/alerts

Do not open the destinations. Turn these emails off in Admin > Security alerts.
