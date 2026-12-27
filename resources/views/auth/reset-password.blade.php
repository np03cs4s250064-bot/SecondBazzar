@extends('layouts.auth')

@section('title', 'Reset password')

@section('panel')
    <h1>Check your inbox.</h1>
    <p>Enter the 6-digit code we emailed you to continue.</p>
    <ul class="checklist">
        <li>Code expires after 10 minutes</li>
        <li>Didn't get it? Check your spam folder</li>
    </ul>
@endsection

@section('content')
<div class="auth-form">
    <form method="POST" action="{{ route('password.verify') }}" novalidate>
        @csrf
        <a href="{{ route('password.request') }}" class="back-link">&larr; Use a different email</a>
        <h2>Enter your code</h2>
        <p class="subtitle">If an account exists for <strong class="email">{{ $email }}</strong>, we sent it a 6-digit code.</p>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @error('resend')
            <div class="alert">{{ $message }}</div>
        @enderror

        <div class="field">
            <label for="code" class="label">Reset code</label>
            <div class="input-wrap @error('code') has-error @enderror">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <input type="text" id="code" name="code" class="code-input" placeholder="000000"
                       inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required autofocus>
            </div>
            @error('code')<small class="error">{{ $message }}</small>@enderror
        </div>

        <button type="submit" class="btn-primary" data-loading="Checking...">Verify code</button>
    </form>

    <form method="POST" action="{{ route('password.resend') }}" class="switch">
        @csrf
        Didn't get the code? <button type="submit" class="link-button" data-loading="Sending...">Resend code</button>
    </form>
</div>
@endsection
