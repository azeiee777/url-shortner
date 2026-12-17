{{-- Everything both layouts need in <head>. --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Some hosts replace the policy header, so the page carries it too. --}}
    <meta http-equiv="Content-Security-Policy" content="{{ app(\App\Support\Csp::class)->policy(request(), meta: true) }}">
    @include('partials.seo')
    <link rel="preload" href="{{ asset('fonts/host-grotesk.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('css/ui.css') }}">
