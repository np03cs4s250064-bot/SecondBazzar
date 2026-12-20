@php
    $tag = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5"/></svg>';
    $image = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/></svg>';

    $categories = [['Phones', '📱'], ['Laptops', '💻'], ['Fashion', '👕'], ['Furniture', '🛋️'], ['Books', '📚'], ['Sports', '🚲']];

    // Sample data until the listings module is built.
    $listings = [
        ['Samsung Galaxy S21', 'Kathmandu · Like new', 'Rs 42,000', 'Phones'],
        ['HP Pavilion 15', 'Lalitpur · Good', 'Rs 58,500', 'Laptops'],
        ['Leather Jacket', 'Bhaktapur · Good', 'Rs 4,200', 'Fashion'],
        ['Wooden Study Desk', 'Kathmandu · Fair', 'Rs 6,800', 'Furniture'],
    ];

    $auctions = [
        ['Canon EOS 1500D', '02h 14m', 'Rs 35,000', 'Rs 28,000', 9],
        ['Mountain Bike', '05h 40m', 'Rs 22,000', 'Rs 18,500', 6],
        ['Acoustic Guitar', '09h 05m', 'Rs 9,500', 'Rs 7,000', 12],
    ];

    $steps = [
        ['Snap and list', 'Take a few photos, set a price or start an auction. Your listing is live in minutes.'],
        ['Chat and agree', 'Message buyers directly, answer questions and agree on a price that works.'],
        ['Meet or get it delivered', 'Meet nearby or let a SecondBazzar rider deliver. Get paid once it arrives.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecondBazzar · Buy and sell pre-loved items</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

<header class="nav">
    <div class="wrap">
        <a href="{{ route('home') }}" class="logo"><i>{!! $tag !!}</i> SecondBazzar</a>
        <nav class="nav-links">
            <a href="#categories">Categories</a>
            <a href="#fresh">Fresh finds</a>
            <a href="#auctions">Auctions</a>
            <a href="#how">How it works</a>
            <a href="#safety">Safety</a>
        </nav>
        <div class="nav-actions">
            @auth
                <span>Hi, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-ghost btn-sm" type="submit">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Log in</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Sign up</a>
            @endauth
        </div>
    </div>
</header>

<section class="hero">
    <div class="wrap">
        <div>
            <span class="pill">Nepal's marketplace for pre-loved items</span>
            <h1>Buy and sell pre-loved items, <span>the easy way.</span></h1>
            <p class="lead">Find great deals near you, or turn the things you no longer use into cash. Safe, simple and local.</p>
            <form class="search" action="#" onsubmit="return false">
                <input type="text" placeholder="Search phones, laptops, furniture..." aria-label="Search">
                <button class="btn btn-primary" type="submit">Search</button>
            </form>
            <div class="chips">
                @foreach (['Phones', 'Laptops', 'Furniture', 'Bikes', 'Books'] as $chip)
                    <a href="#fresh">{{ $chip }}</a>
                @endforeach
            </div>
        </div>
        <div class="hero-card">
            <div class="img">{!! $image !!}</div>
            <h4>Vintage Film Camera</h4>
            <span class="price">Rs 12,500</span>
        </div>
    </div>
</section>

<section id="categories">
    <div class="wrap">
        <div class="head">
            <div><span class="eyebrow">Browse</span><h2 class="title">Shop by category</h2><p class="sub">Everything you need, second hand.</p></div>
            <a class="more" href="#fresh">See all categories →</a>
        </div>
        <div class="cats">
            @foreach ($categories as [$name, $icon])
                <a href="#fresh" class="cat"><i>{{ $icon }}</i>{{ $name }}</a>
            @endforeach
        </div>
    </div>
</section>

<section id="fresh" style="padding-top:0">
    <div class="wrap">
        <div class="head">
            <div><span class="eyebrow">Just listed</span><h2 class="title">Fresh finds near you</h2><p class="sub">New listings from sellers in your area.</p></div>
        </div>
        <div class="tabs" role="tablist">
            @foreach (['All', 'Phones', 'Fashion', 'Home'] as $i => $t)
                <button type="button" class="{{ $i === 0 ? 'on' : '' }}">{{ $t }}</button>
            @endforeach
        </div>
        <div class="grid4">
            @foreach ($listings as [$title, $meta, $price, $cat])
                <article class="card">
                    <div class="img"><span class="tag">{{ $cat }}</span>{!! $image !!}</div>
                    <div class="body"><h4>{{ $title }}</h4><div class="meta">{{ $meta }}</div><div class="price">{{ $price }}</div></div>
                </article>
            @endforeach
        </div>
        <div class="center"><a href="{{ route('register') }}" class="btn btn-ghost">Show all listings →</a></div>
    </div>
</section>

<section id="auctions" class="auctions">
    <div class="wrap">
        <span class="eyebrow">Live now</span>
        <h2 class="title">Auctions ending soon</h2>
        <p class="sub">Place your bid before the timer runs out.</p>
        <div class="grid3">
            @foreach ($auctions as [$title, $left, $current, $start, $bids])
                <article class="card">
                    <div class="img"><span class="timer">⏱ {{ $left }}</span>{!! $image !!}</div>
                    <div class="body">
                        <h4>{{ $title }}</h4>
                        <div class="row">
                            <div><small>Current bid</small><div class="price" style="margin:0">{{ $current }}</div></div>
                            <div class="meta">{{ $bids }} bids · from {{ $start }}</div>
                        </div>
                        <a href="{{ auth()->check() ? '#' : route('login') }}" class="btn btn-primary btn-sm">Place bid</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="how">
    <div class="wrap">
        <div class="steps-head">
            <span class="eyebrow">How it works</span>
            <h2 class="title">Sell in three simple steps</h2>
            <p class="sub">From a cluttered shelf to cash in your pocket.</p>
        </div>
        <div class="steps">
            @foreach ($steps as $n => [$title, $text])
                <div class="step"><b>{{ $n + 1 }}</b><h4>{{ $title }}</h4><p>{{ $text }}</p></div>
            @endforeach
        </div>
    </div>
</section>

<section id="safety" class="safe">
    <div class="wrap">
        <div>
            <span class="eyebrow">Trust</span>
            <h2 class="title">Safe, simple and local.</h2>
            <p class="sub">We built SecondBazzar so buying and selling feels easy and secure.</p>
            @foreach ([['✉️', 'Verified accounts', 'Every member confirms their email with a 6-digit code.'], ['🛡️', 'Secure payments', 'Pay on delivery or through trusted methods.'], ['🛵', 'Local riders', 'Delivery by riders from your own neighbourhood.']] as [$i, $h, $p])
                <div class="feat"><i>{{ $i }}</i><div><h5>{{ $h }}</h5><p>{{ $p }}</p></div></div>
            @endforeach
        </div>
        <div class="stats">
            @foreach ([['12K+', 'Items listed'], ['3,200+', 'Happy members'], ['4.8/5', 'Average rating'], ['98%', 'Successful deals']] as [$n, $l])
                <div class="stat"><b>{{ $n }}</b><span>{{ $l }}</span></div>
            @endforeach
        </div>
    </div>
</section>

<section style="padding-top:0">
    <div class="wrap">
        <div class="cta">
            <h2>Got something you don't use anymore?</h2>
            <p>Turn it into cash today. Listing is free and takes just a few minutes.</p>
            <div class="btns">
                <a href="{{ route('register') }}" class="btn btn-white">Start selling</a>
                <a href="#how" class="btn btn-line">Learn more</a>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="wrap">
        <div class="foot">
            <div>
                <a href="{{ route('home') }}" class="logo"><i>{!! $tag !!}</i> SecondBazzar</a>
                <p>The friendly marketplace for pre-loved items near you.</p>
            </div>
            <div><h6>Marketplace</h6><a href="#fresh">Browse</a><a href="#auctions">Auctions</a><a href="#categories">Categories</a></div>
            <div><h6>Company</h6><a href="#how">How it works</a><a href="#safety">Safety</a><a href="#">About us</a></div>
            <div><h6>Account</h6><a href="{{ route('login') }}">Log in</a><a href="{{ route('register') }}">Sign up</a><a href="#">Help</a></div>
        </div>
        <div class="copy">&copy; {{ date('Y') }} SecondBazzar. All rights reserved.</div>
    </div>
</footer>

<script>
    document.querySelectorAll('.tabs button').forEach(function (b) {
        b.addEventListener('click', function () {
            b.parentNode.querySelectorAll('button').forEach(function (x) { x.classList.remove('on'); });
            b.classList.add('on');
        });
    });
</script>
</body>
</html>
