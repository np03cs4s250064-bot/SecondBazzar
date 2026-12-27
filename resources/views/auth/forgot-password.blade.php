@extends('layouts.auth')

@section('title', 'Forgot password')

@section('panel')
    <h1>Locked out? We've got you.</h1>
    <p>Reset your password in a few quick steps and get back to your deals.</p>
    <ul class="checklist">
        <li>6-digit code arrives in seconds</li>
        <li>Code expires after 10 minutes</li>
    </ul>
@endsection

@section('content')
<form class="auth-form" method="POST" action="{{ route('password.email') }}" novalidate>
    @csrf
    <a href="{{ route('login') }}" class="back-link">&larr; Back to log in</a>
    <h2>Forgot password?</h2>
    <p class="subtitle">No worries. Enter the email linked to your account and we'll send you a 6-digit code.</p>

    <div class="field">
        <label for="email" class="label">Email</label>
        <div class="input-wrap @error('email') has-error @enderror">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
            <input type="email" id="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" autocomplete="email" required autofocus>
        </div>
        @error('email')<small class="error">{{ $message }}</small>@enderror
    </div>

    <button type="submit" class="btn-primary" data-loading="Sending...">Send code</button>
</form>
@endsection
