@extends('layouts.auth')

@section('title', 'New password')

@section('panel')
    <h1>Code accepted.</h1>
    <p>Choose a new password for your account.</p>
    <ul class="checklist">
        <li>At least 8 characters</li>
        <li>Don't reuse a password from another site</li>
    </ul>
@endsection

@section('content')
<form class="auth-form" method="POST" action="{{ route('password.update') }}" novalidate>
    @csrf
    <h2>Create new password</h2>
    <p class="subtitle">Your identity is confirmed. Pick a new password to finish.</p>

    <div class="field">
        <label for="password" class="label">New password</label>
        <div class="input-wrap @error('password') has-error @enderror">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <input type="password" id="password" name="password" placeholder="At least 8 characters" autocomplete="new-password" required autofocus>
        </div>
        @error('password')<small class="error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="password_confirmation" class="label">Confirm password</label>
        <div class="input-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Repeat the password" autocomplete="new-password" required>
        </div>
    </div>

    <button type="submit" class="btn-primary" data-loading="Saving...">Update password</button>
</form>
@endsection
