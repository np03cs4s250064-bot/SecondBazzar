@extends('layouts.auth')

@section('title', 'Log in')

@section('panel')
    <h1>Give your things a second life.</h1>
    <p>Join SecondBazzar to buy and sell pre-loved items near you: affordable for buyers, rewarding for sellers.</p>
    <ul class="checklist">
        <li>Choose whether you want to buy or sell</li>
        <li>Verify your email with a 6-digit code</li>
    </ul>
@endsection

@section('content')
<form class="auth-form" method="POST" action="{{ route('login') }}" novalidate>
    @csrf
    <h2>Log in</h2>
    <p class="subtitle">Enter your details to access your account.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="field">
        <span class="label">Log in as</span>
        <div class="role-toggle tabs">
            @foreach (['buyer' => 'Buyer', 'seller' => 'Seller', 'rider' => 'Delivery'] as $value => $label)
                <label>
                    <input type="radio" name="role" value="{{ $value }}" @checked(old('role', 'buyer') === $value)>
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>
        @error('role')<small class="error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="email" class="label">Email</label>
        <div class="input-wrap @error('email') has-error @enderror">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
            <input type="email" id="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" autocomplete="email" required autofocus>
        </div>
        @error('email')<small class="error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="password" class="label">Password</label>
        <div class="input-wrap @error('password') has-error @enderror">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
            <button type="button" class="toggle-pass" aria-label="Show password" onclick="var i=document.getElementById('password');i.type=i.type==='password'?'text':'password'">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
        </div>
        @error('password')<small class="error">{{ $message }}</small>@enderror
    </div>

    <div class="row-between">
        <label class="checkbox">
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
            <span>Remember me</span>
        </label>
        <a href="{{ route('password.request') }}">Forgot password?</a>
    </div>

    <button type="submit" class="btn-primary" data-loading="Logging in...">Log in</button>

    <div class="divider">or</div>
    <button type="button" class="btn-outline" disabled title="Google sign-in is coming soon">Continue with Google</button>

    <p class="switch">Don't have an account? <a href="{{ route('register') }}">Sign up</a></p>
</form>
@endsection
