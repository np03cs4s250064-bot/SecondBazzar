@extends('layouts.dashboard')
@section('title', 'Seller dashboard')
@section('role-label', 'Seller center')
@section('user-sub', 'Seller · Kathmandu')
@section('heading', 'Welcome back, ' . \Illuminate\Support\Str::before(auth()->user()->name, ' '))
@section('subheading', "Here's how your store is doing this week.")
@section('search', 'Search your listings...')
@section('top-action')<a href="#" class="btn">@include('dashboard.icon', ['n' => 'plus']) New listing</a>@endsection

@section('nav')
    <a href="#" class="on">@include('dashboard.icon', ['n' => 'grid']) Dashboard</a>
    <a href="#">@include('dashboard.icon', ['n' => 'tag']) My listings</a>
    <a href="#">@include('dashboard.icon', ['n' => 'bag']) Orders <b class="count">5</b></a>
    <a href="#">@include('dashboard.icon', ['n' => 'chat']) Messages <b class="count">3</b></a>
    <a href="#">@include('dashboard.icon', ['n' => 'wallet']) Earnings</a>
    <a href="#">@include('dashboard.icon', ['n' => 'star']) Reviews</a>
    <a href="#">@include('dashboard.icon', ['n' => 'gear']) Settings</a>
@endsection

@section('content')
    @include('dashboard.stats')

    <div class="cols wide">
        <section class="card">
            <div class="card-head"><div><h3>Sales this week</h3><small>Earnings per day</small></div><span class="select">This week</span></div>
            @include('dashboard.chart', ['bars' => $sales, 'hi' => 'Sat', 'unit' => 'k', 'tip' => 'Rs 18,000'])
        </section>

        <section class="card">
            <div class="card-head"><div><h3>Recent messages</h3><small>3 unread conversations</small></div><a href="#" class="link">View all</a></div>
            @foreach ($messages as [$initials, $name, $text, $time, $unread])
                <div class="row">
                    <span class="avatar sm">{{ $initials }}</span>
                    <div class="grow"><strong>{{ $name }}</strong><small>{{ $text }}</small></div>
                    <span class="time">{{ $time }} @if ($unread)<i class="dot"></i>@endif</span>
                </div>
            @endforeach
        </section>
    </div>

    <section class="card">
        <div class="card-head"><h3>Recent orders</h3><a href="#" class="link">View all</a></div>
        <table>
            <thead><tr><th>Item</th><th>Buyer</th><th>Price</th><th>Date</th><th>Status</th></tr></thead>
            <tbody>
            @foreach ($orders as [$item, $cat, $buyer, $price, $date, $status])
                <tr>
                    <td><span class="who"><span class="thumb-sm">@include('dashboard.icon', ['n' => 'image'])</span><span><strong>{{ $item }}</strong><small class="block">{{ $cat }}</small></span></span></td>
                    <td><span class="who"><span class="avatar xs">{{ collect(explode(' ', $buyer))->map(fn ($w) => $w[0])->join('') }}</span>{{ $buyer }}</span></td>
                    <td><strong>{{ $price }}</strong></td><td>{{ $date }}</td>
                    <td><span class="pill {{ ['Shipped' => 'info', 'Delivered' => 'ok', 'To ship' => 'warn'][$status] }}">{{ $status }}</span></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </section>
@endsection
