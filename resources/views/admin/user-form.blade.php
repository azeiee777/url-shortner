@extends('admin.layout')

@section('page-title', $mode === 'create' ? 'Create user' : 'Edit user')
@section('breadcrumb', $mode === 'create' ? 'Admin / Users / Create' : 'Admin / Users / Edit')

@section('content')
@php
    $isCreate = $mode === 'create';
@endphp

<div class="admin-page-hero">
    <div>
        <span class="admin-kicker">{{ $isCreate ? 'New account' : 'Account settings' }}</span>
        <h2>{{ $isCreate ? 'Create user' : 'Edit ' . $user->name }}</h2>
        <p>{{ $isCreate ? 'Create a customer or internal team account and optionally grant admin access.' : 'Update profile details, password, status, and admin access safely.' }}</p>
    </div>
    <a href="{{ route('admin.users') }}" class="btn-admin btn-admin-warning btn-admin-lg">
        <i class="fas fa-arrow-left"></i> Back to users
    </a>
</div>

<div class="admin-form-card">
    <form method="POST" action="{{ $isCreate ? route('admin.users.store') : route('admin.users.update', $user->id) }}" class="admin-form">
        @csrf
        @unless($isCreate)
            @method('PUT')
        @endunless

        <div class="admin-form-grid two">
            <label>
                <span>Name</span>
                <input class="admin-input" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="255">
                @error('name') <small class="admin-field-error">{{ $message }}</small> @enderror
            </label>
            <label>
                <span>Email</span>
                <input class="admin-input" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255">
                @error('email') <small class="admin-field-error">{{ $message }}</small> @enderror
            </label>
        </div>

        <div class="admin-form-grid two">
            <label>
                <span>{{ $isCreate ? 'Password' : 'New password' }}</span>
                <input class="admin-input" type="password" name="password" {{ $isCreate ? 'required' : '' }} minlength="8" maxlength="4096" autocomplete="new-password">
                <small class="admin-help">{{ $isCreate ? 'Minimum 8 characters.' : 'Minimum 8 characters. Leave blank to keep the current password.' }}</small>
                @error('password') <small class="admin-field-error">{{ $message }}</small> @enderror
            </label>
            <label>
                <span>Confirm password</span>
                <input class="admin-input" type="password" name="password_confirmation" {{ $isCreate ? 'required' : '' }} minlength="8" maxlength="4096" autocomplete="new-password">
            </label>
        </div>

        <div class="admin-role-panel">
            <label class="admin-check-row">
                <input type="checkbox" name="is_admin" value="1" @checked(old('is_admin', $user->is_admin)) @disabled(!$isCreate && $user->id === auth()->id())>
                <span>
                    <strong>Admin access</strong>
                    <small>Can access admin pages, manage users, review analytics, and moderate platform content.</small>
                </span>
            </label>

            <label class="admin-check-row">
                <input type="checkbox" name="is_banned" value="1" @checked(old('is_banned', $user->is_banned)) @disabled((!$isCreate && $user->id === auth()->id()) || old('is_admin', $user->is_admin))>
                <span>
                    <strong>Ban account</strong>
                    <small>Blocks sign-in and use of account tools. Admin accounts cannot be banned.</small>
                </span>
            </label>
        </div>

        @unless($isCreate)
            <div class="admin-note">
                <i class="fas fa-circle-info"></i>
                <span>This user currently has {{ number_format($user->links()->count()) }} links and {{ number_format($user->qrCodes()->count()) }} QR codes.</span>
            </div>
        @endunless

        <div class="admin-form-actions">
            <button type="submit" class="btn-admin btn-admin-primary btn-admin-lg">
                <i class="fas fa-save"></i> {{ $isCreate ? 'Create user' : 'Save changes' }}
            </button>
            <a href="{{ route('admin.users') }}" class="btn-admin btn-admin-warning btn-admin-lg">Cancel</a>
        </div>
    </form>
</div>
@endsection
