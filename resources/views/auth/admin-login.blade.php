@extends('layouts.auth')

@section('title', 'Admin log in')

@section('panel')
    <h1>Admin portal.</h1>
    <p>Manage users, listings, orders and reports for SecondBazzar.</p>
    <ul class="checklist">
        <li>For authorised staff only</li>
        <li>Admin accounts are created by the team, not by sign-up</li>
    </ul>
@endsection

@section('content')
<form class="auth-form" method="POST" action="{{ route('admin.login') }}" novalidate>
    @csrf
    <h2>Admin log in</h2>
    <p class="subtitle">Enter your admin credentials to continue.</p>

    <div class="field">
        <label for="email" class="label">Email</label>
        <div class="input-wrap @error('email') has-error @enderror">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
            <input type="email" id="email" name="email" placeholder="admin@example.com" value="{{ old('email') }}" autocomplete="email" required autofocus>
        </div>
        @error('email')<small class="error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="password" class="label">Password</label>
        <div class="input-wrap @error('password') has-error @enderror">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
        </div>
        @error('password')<small class="error">{{ $message }}</small>@enderror
    </div>

    <label class="checkbox">
        <input type="checkbox" name="remember" value="1">
        <span>Remember me</span>
    </label>

    <button type="submit" class="btn-primary" data-loading="Logging in...">Log in as admin</button>
    <p class="switch"><a href="{{ route('login') }}">&larr; Back to customer login</a></p>
</form>
@endsection
