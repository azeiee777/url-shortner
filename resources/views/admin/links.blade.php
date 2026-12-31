@extends('layouts.workspace')
@section('title', 'Links | TinyUrls admin')
@section('heading', 'Links')
@section('lead', number_format($links->total()) . ' across all users')
@section('content')
<section class="panel">
    <div class="panel-head">
        <nav class="tabs" aria-label="Sort links">@foreach(['latest' => 'Newest', 'clicks' => 'Most clicked', 'risk' => 'Riskiest'] as $key => $label)<a href="{{ route('admin.links', array_filter(['search' => $search, 'sort' => $key])) }}" @if($sort === $key) aria-current="page" @endif>{{ $label }}</a>@endforeach</nav>
        <form action="{{ route('admin.links') }}" method="GET" class="toolbar grow" role="search"><input type="hidden" name="sort" value="{{ $sort }}"><div class="search"><x-icon name="search"/><input class="input" type="search" name="search" value="{{ $search }}" placeholder="Address or short link" aria-label="Search links by URL or alias" maxlength="200"></div></form>
    </div>
    @include('admin.partials.links-table')
    {{ $links->links() }}
</section>
@endsection
