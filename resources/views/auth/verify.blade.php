@extends('layouts.auth')

@section('title', 'Verify your email')

@section('panel')
    <h1>Almost there.</h1>
    <p>Check your inbox for a 6-digit code to confirm your email.</p>
@endsection

@section('content')
<div class="auth-form">
    <form method="POST" action="{{ route('verify.check') }}" novalidate>
        @csrf
        <h2>Verify your email</h2>
        <p class="subtitle">We sent a 6-digit code to <strong class="email">{{ $email }}</strong>. It expires in 10 minutes.</p>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @error('resend')
            <div class="alert">{{ $message }}</div>
        @enderror

        <div class="field">
            <label for="code" class="label">Verification code</label>
            <div class="input-wrap @error('code') has-error @enderror">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <input type="text" id="code" name="code" class="code-input" placeholder="000000"
                       inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required autofocus>
            </div>
            @error('code')<small class="error">{{ $message }}</small>@enderror
        </div>

        <button type="submit" class="btn-primary" data-loading="Checking...">Verify email</button>
    </form>

    <form method="POST" action="{{ route('verify.resend') }}" class="switch">
        @csrf
        Didn't get the code? <button type="submit" class="link-button" data-loading="Sending...">Resend code</button>
    </form>
    <p class="switch"><a href="{{ route('register') }}">Use a different email</a></p>
</div>
@endsection
