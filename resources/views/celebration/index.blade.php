@extends('layouts.master')
@section('title', 'Make a Result or Achievement Page to Share | TinyUrls')
@section('meta_description', 'Turn exam results or a milestone into a celebration page with a name, score and photo. Free, with a short link for WhatsApp and Instagram.')
@php($canSave = \App\Support\ToolAccess::canSave())
@section('content')
<div class="container">
    <div class="page-intro"><x-breadcrumbs :trail="['Home' => route('home'), 'Free tools' => route('tools.index'), 'Celebration pages' => null]"/><h1>A good result deserves its own page</h1><p>Add a name, a score and a photo. Get a short link the whole family can open.</p></div>
    <div class="designer">
        <div class="frame"><div class="card stack" style="--gap:20px"><x-flash/>
            @if($canSave)
            <form action="{{ route('celebration.store') }}" method="POST" enctype="multipart/form-data" class="stack" style="--gap:20px">@csrf
                <x-field name="name" id="inp-name" label="Name" placeholder="Priya" maxlength="100" hint="A first name is enough. Anyone with the link can see this page." required/>
                <div class="form-grid"><x-field name="class_name" id="inp-class" label="Class or exam" placeholder="12th, CBSE" maxlength="30" required/><x-field name="score" id="inp-score" type="number" label="Score in %" placeholder="86.7" min="0" max="100" step="0.01" required/></div>
                <div class="field"><label for="photo-input">Photo (optional)</label><input class="input" type="file" id="photo-input" name="photo" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="photo-preview">@error('photo')<p class="error"><x-icon name="circle-alert"/> {{ $message }}</p>@enderror<p class="hint">Up to 4 MB. We remove location data from photos.</p></div>
                <button class="btn iris lg" type="submit" data-busy="Making your page…"><span>Create the page</span></button>
            </form>
            @else
            <h2 style="font-size:1.4rem">Make yours in a minute</h2><p class="muted">Celebration pages show a name and a photo, so we ask for a free account first. You can remove the page at any time.</p><div class="row"><a class="btn iris" href="{{ \App\Support\ToolAccess::signInUrl() }}">Create a free account</a><a class="btn quiet" href="{{ route('login') }}">Sign in</a></div>
            @endif
        </div></div>
        <div class="designer-preview frame" aria-hidden="true"><div class="card celebrate" style="padding-block:40px"><img class="celebrate-photo" id="photo-preview" alt="" hidden><p class="muted">Congratulations, Priya</p><p class="celebrate-score" style="font-size:6.5rem">94<small>%</small></p><p class="muted" style="margin-top:14px">12th, CBSE</p></div></div>
    </div>
    @if($mine->isNotEmpty())
    <section class="section tight"><h2 style="font-size:1.4rem;margin-bottom:14px">Your pages</h2><div class="card" style="padding:6px 10px"><table class="table cards"><tbody>@foreach($mine as $page)<tr><td data-label="Page"><a href="{{ route('celebration.show', $page->slug) }}"><strong>{{ $page->name }}</strong></a><span class="sub">{{ $page->class_name }}, {{ rtrim(rtrim(number_format($page->score, 2), '0'), '.') }}%</span></td><td data-label=""><div class="actions"><button type="button" class="icon-btn" data-copy="{{ route('celebration.show', $page->slug) }}" aria-label="Copy link"><x-icon name="copy"/></button><form method="POST" action="{{ route('celebration.destroy', $page->slug) }}" data-confirm="Anyone who opens its link will see “page not found”." data-confirm-title="Remove this page?" data-confirm-label="Remove page">@csrf @method('DELETE')<button type="submit" class="icon-btn danger" aria-label="Remove page"><x-icon name="trash-2"/></button></form></div></td></tr>@endforeach</tbody></table></div></section>
    @endif
</div>
<section class="section tight"><div class="container"><div class="section-head"><h2>More free tools</h2></div>@include('partials.tool-tiles')</div></section>
@endsection
