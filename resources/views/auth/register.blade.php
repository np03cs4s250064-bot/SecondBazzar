@extends('layouts.auth')

@section('title', 'Create account')

@section('panel')
    <h1>Give your things a second life.</h1>
    <p>Join SecondBazzar to buy and sell pre-loved items near you: affordable for buyers, rewarding for sellers, and flexible work for riders.</p>
    <ul class="checklist">
        <li>Choose whether you want to buy, sell or deliver</li>
        <li>Verify your email with a 6-digit code</li>
    </ul>
@endsection

@section('content')
<form class="auth-form" method="POST" action="{{ route('register') }}" novalidate>
    @csrf
    <h2>Create account</h2>
    <p class="subtitle">Fill in your details to get started.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="field">
        <span class="label">I want to</span>
        <div class="role-toggle">
            <label>
                <input type="radio" name="role" value="buyer" @checked(old('role', 'buyer') === 'buyer')>
                <span>Buy</span>
            </label>
            <label>
                <input type="radio" name="role" value="seller" @checked(old('role') === 'seller')>
                <span>Sell</span>
            </label>
            <label>
                <input type="radio" name="role" value="rider" @checked(old('role') === 'rider')>
                <span>Deliver</span>
            </label>
        </div>
        @error('role')<small class="error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="name" class="label">Full name</label>
        <div class="input-wrap @error('name') has-error @enderror">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <input type="text" id="name" name="name" placeholder="Subham Joshi" value="{{ old('name') }}" autocomplete="name" required>
        </div>
        @error('name')<small class="error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="email" class="label">Email</label>
        <div class="input-wrap @error('email') has-error @enderror">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
            <input type="email" id="email" name="email" placeholder="subham@example.com" value="{{ old('email') }}" autocomplete="email" required>
        </div>
        @error('email')<small class="error">{{ $message }}</small>@enderror
    </div>

    <div class="field-row">
        <div class="field">
            <label for="password" class="label">Password</label>
            <div class="input-wrap @error('password') has-error @enderror">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <input type="password" id="password" name="password" placeholder="Min. 8 characters" minlength="8" autocomplete="new-password" required>
            </div>
            @error('password')<small class="error">{{ $message }}</small>@enderror
        </div>
        <div class="field">
            <label for="password_confirmation" class="label">Confirm</label>
            <div class="input-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password" autocomplete="new-password" required>
            </div>
        </div>
    </div>

    <label class="checkbox">
        <input type="checkbox" name="terms" value="1" @checked(old('terms'))>
        <span>I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></span>
    </label>
    @error('terms')<small class="error">{{ $message }}</small>@enderror

    <button type="submit" class="btn-primary" data-loading="Sending code...">Create account</button>

    <p class="switch">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
</form>
@endsection
