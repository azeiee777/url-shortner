@extends('layouts.workspace')
@php($isCreate = $mode === 'create')
@php($self = !$isCreate && $user->id === auth()->id())
@section('title', ($isCreate ? 'Add user' : 'Edit user') . ' | TinyUrls admin')
@section('heading', $isCreate ? 'Add user' : $user->name)
@section('head-actions')<a class="btn quiet sm" href="{{ route('admin.users') }}"><x-icon name="arrow-left"/> Users</a>@endsection
@section('content')
<form method="POST" action="{{ $isCreate ? route('admin.users.store') : route('admin.users.update', $user->id) }}" class="stack" style="--gap:20px;max-width:800px">@csrf @unless($isCreate)@method('PUT')@endunless
    <section class="panel"><div class="panel-head"><h2>Details</h2></div><div class="panel-body form-grid">
        <x-field name="name" label="Name" :value="$user->name" maxlength="255" required/>
        <x-field name="email" type="email" label="Email address" :value="$user->email" maxlength="255" required/>
    </div></section>
    <section class="panel"><div class="panel-head"><div><h2>Password</h2>@unless($isCreate)<p>Leave empty to keep the current password. Changing it signs them out everywhere.</p>@endunless</div></div><div class="panel-body form-grid">
        <x-field name="password" type="password" label="{{ $isCreate ? 'Password' : 'New password' }}" autocomplete="new-password" minlength="8" maxlength="4096" hint="At least 8 characters." :required="$isCreate"/>
        <x-field name="password_confirmation" type="password" label="Repeat password" autocomplete="new-password" minlength="8" maxlength="4096" :required="$isCreate"/>
    </div></section>
    <section class="panel setting-list">
        <label class="switch"><span><b>Admin access</b><small>Can see every account and link, change settings and block links.</small></span><input type="checkbox" role="switch" name="is_admin" value="1" @checked(old('is_admin', $user->is_admin)) @disabled($self)></label>
        <label class="switch"><span><b>Suspend account</b><small>Blocks sign-in and stops their links from opening. Admins cannot be suspended.</small></span><input type="checkbox" role="switch" name="is_banned" value="1" @checked(old('is_banned', $user->is_banned)) @disabled($self || old('is_admin', $user->is_admin))></label>
    </section>
    <div class="row"><button type="submit" class="btn iris" data-busy="Saving…"><span>{{ $isCreate ? 'Add user' : 'Save changes' }}</span></button><a class="btn ghost" href="{{ route('admin.users') }}">Cancel</a></div>
</form>
@endsection
