@extends('layouts.dashboard')
@section('title', 'Admin dashboard')
@section('role-label', 'Admin panel')
@section('user-sub', 'Super admin')
@section('heading', 'Admin overview')
@section('subheading', "Here's what's happening on SecondBazzar today.")
@section('search', 'Search users, orders, listings...')

@section('nav')
    <a href="#" class="on">@include('dashboard.icon', ['n' => 'grid']) Dashboard</a>
    <a href="#">@include('dashboard.icon', ['n' => 'users']) Users</a>
    <a href="#">@include('dashboard.icon', ['n' => 'tag']) Listings</a>
    <a href="#">@include('dashboard.icon', ['n' => 'bag']) Orders</a>
    <a href="#">@include('dashboard.icon', ['n' => 'shield']) KYC requests <b class="count">12</b></a>
    <a href="#">@include('dashboard.icon', ['n' => 'flag']) Reports <b class="count">4</b></a>
    <a href="#">@include('dashboard.icon', ['n' => 'card']) Payouts</a>
    <a href="#">@include('dashboard.icon', ['n' => 'gear']) Settings</a>
@endsection

@section('content')
    @include('dashboard.stats')

    <div class="cols wide">
        <section class="card">
            <div class="card-head"><div><h3>Revenue overview</h3><small>Commission earned over the last 12 months</small></div><span class="select">This year</span></div>
            @include('dashboard.chart', ['bars' => $revenue, 'hi' => 'Nov', 'unit' => 'k', 'tip' => 'Rs 2.8k'])
        </section>

        <section class="card">
            <div class="card-head"><div><h3>Pending approvals</h3><small>{{ count($pending) }} items need your review</small></div><a href="#" class="link">View all</a></div>
            @foreach ($pending as [$initials, $name, $note])
                <div class="row">
                    <span class="avatar sm">{{ $initials }}</span>
                    <div class="grow"><strong>{{ $name }}</strong><small>{{ $note }}</small></div>
                    <button class="btn-out">Review</button>
                </div>
            @endforeach
        </section>
    </div>

    <section class="card">
        <div class="card-head"><div><h3>Recent orders</h3><small>Latest transactions across the marketplace</small></div><a href="#" class="link">View all</a></div>
        <table>
            <thead><tr><th>Order ID</th><th>Item</th><th>Buyer</th><th>Seller</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
            @foreach ($orders as [$id, $item, $buyer, $seller, $amount, $status])
                <tr>
                    <td><strong>{{ $id }}</strong></td><td>{{ $item }}</td>
                    <td><span class="who"><span class="avatar xs">{{ collect(explode(' ', $buyer))->map(fn ($w) => $w[0])->join('') }}</span>{{ $buyer }}</span></td>
                    <td><span class="who"><span class="avatar xs">{{ collect(explode(' ', $seller))->map(fn ($w) => $w[0])->join('') }}</span>{{ $seller }}</span></td>
                    <td><strong>{{ $amount }}</strong></td>
                    <td><span class="pill {{ ['Shipped' => 'info', 'Delivered' => 'ok', 'Pending' => 'warn', 'Cancelled' => 'bad', 'To ship' => 'warn'][$status] }}">{{ $status }}</span></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </section>
@endsection
