<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') · SecondBazzar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
@php($user = auth()->user())
<div class="shell">
    <aside class="side">
        <a href="{{ route('home') }}" class="brand"><span class="logo">@include('dashboard.icon', ['n' => 'tag'])</span> SecondBazzar</a>
        <span class="side-label">@yield('role-label')</span>
        <nav>@yield('nav')</nav>
        <div class="side-user">
            <span class="avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
            <div><strong>{{ $user->name }}</strong><small>@yield('user-sub')</small></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Log out">@include('dashboard.icon', ['n' => 'logout'])</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="top">
            <div>
                <h1>@yield('heading')</h1>
                <p>@yield('subheading')</p>
            </div>
            <div class="top-actions">
                <label class="search">@include('dashboard.icon', ['n' => 'search'])<input type="text" placeholder="@yield('search')"></label>
                <button class="icon-btn" title="Notifications">@include('dashboard.icon', ['n' => 'bell'])</button>
                @yield('top-action')
            </div>
        </header>

        @yield('content')
    </main>
</div>
</body>
</html>
