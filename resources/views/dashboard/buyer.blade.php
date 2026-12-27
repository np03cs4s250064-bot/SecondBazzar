@extends('layouts.dashboard')
@section('title', 'Buyer dashboard')
@section('role-label', 'My account')
@section('user-sub', 'Buyer · Lalitpur')
@section('heading', 'Hi, ' . \Illuminate\Support\Str::before(auth()->user()->name, ' '))
@section('subheading', 'Find great deals on pre-loved phones and laptops near you.')
@section('search', 'Search phones, laptops...')

@section('nav')
    <a href="#" class="on">@include('dashboard.icon', ['n' => 'home']) Home</a>
    <a href="{{ route('home') }}">@include('dashboard.icon', ['n' => 'compass']) Browse</a>
    <a href="#">@include('dashboard.icon', ['n' => 'bag']) My orders</a>
    <a href="#">@include('dashboard.icon', ['n' => 'heart']) Wishlist <b class="count">23</b></a>
    <a href="#">@include('dashboard.icon', ['n' => 'chat']) Messages <b class="count">2</b></a>
    <a href="#">@include('dashboard.icon', ['n' => 'gear']) Settings</a>
@endsection

@section('content')
    @include('dashboard.stats')

    <div class="cols wide2">
        <section class="card">
            <div class="card-head"><div><h3>Track your order</h3><small>Order #SB-10462</small></div><a href="#" class="link">View details</a></div>
            <div class="row boxed">
                <span class="thumb-sm">@include('dashboard.icon', ['n' => 'image'])</span>
                <div class="grow"><strong>Lenovo ThinkPad T480</strong><small>Sold by Bikash Thapa · Rs 48,000</small></div>
                <span class="pill info">Shipped</span>
            </div>
            <div class="steps">
                @foreach ($steps as [$label, $date, $state])
                    <div class="step {{ $state }}"><i></i><strong>{{ $label }}</strong><small>{{ $date }}</small></div>
                @endforeach
            </div>
            <div class="notice">@include('dashboard.icon', ['n' => 'truck']) Your package is on the way. Expected delivery on Tue, 9 Dec.</div>
        </section>

        <section class="card">
            <div class="card-head"><div><h3>Price drops on your wishlist</h3><small>Grab them before they are gone</small></div><a href="#" class="link">See all</a></div>
            @foreach ($drops as [$item, $now, $was, $off])
                <div class="row">
                    <span class="thumb-sm">@include('dashboard.icon', ['n' => 'image'])</span>
                    <div class="grow"><strong>{{ $item }}</strong><small><b class="now">{{ $now }}</b> <s>{{ $was }}</s></small></div>
                    <span class="pill ok">{{ $off }}</span>
                </div>
            @endforeach
        </section>
    </div>

    <section class="card">
        <div class="card-head"><div><h3>Recommended for you</h3><small>Based on your recent searches</small></div><a href="#" class="link">See all</a></div>
        <div class="grid4">
            @foreach ($recommended as [$item, $price, $place, $cond])
                <div class="item">
                    <div class="thumb">@include('dashboard.icon', ['n' => 'image'])<span class="fav">@include('dashboard.icon', ['n' => 'heart'])</span></div>
                    <strong>{{ $item }}</strong>
                    <span class="price">{{ $price }}</span>
                    <small>{{ $place }} <span class="pill info sm">{{ $cond }}</span></small>
                </div>
            @endforeach
        </div>
    </section>
@endsection
