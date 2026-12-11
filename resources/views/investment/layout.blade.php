<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $setting->brand_name)</title>
    <meta name="description" content="{{ $setting->footer_text }}">
    <meta name="theme-color" content="#071018">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%232ee6c8'/%3E%3Ctext x='16' y='21' text-anchor='middle' font-size='12' font-family='Arial' font-weight='700' fill='%2306241f'%3ELB%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('investment-template/css/investment.css') }}" rel="stylesheet">
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-nav">
        <div class="nav-bar">
            <a class="brand" href="{{ route('investment.home') }}" aria-label="{{ $setting->brand_name }} home">
                <span class="mark" aria-hidden="true">{{ $setting->brand_mark }}</span>
                <span class="word">{{ $setting->brand_lead }}@if ($setting->brand_accent !== '')<em>{{ $setting->brand_accent }}</em>@endif</span>
            </a>
            <button class="nav-burger" type="button" aria-label="Open menu" aria-expanded="false"></button>
            <nav class="nav-links" aria-label="Primary">
                <a href="{{ route('investment.home') }}" @if (request()->routeIs('investment.home', 'home')) aria-current="page" @endif>Home</a>
                <a href="{{ route('investment.plans') }}" @if (request()->routeIs('investment.plans')) aria-current="page" @endif>Plans</a>
                <a href="{{ route('investment.watchlist') }}" @if (request()->routeIs('investment.watchlist')) aria-current="page" @endif>WatchList</a>
                <a href="{{ route('investment.pnl') }}" @if (request()->routeIs('investment.pnl')) aria-current="page" @endif>P&amp;L</a>
                <a class="login" href="{{ route('login') }}">Login</a>
            </nav>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-foot">
        <div class="wrap foot-grid">
            <div>
                <strong>{{ $setting->brand_name }}</strong>
                <p>{{ $setting->footer_text }}</p>
            </div>
            <nav aria-label="Footer">
                <a href="{{ route('investment.terms') }}" @if (request()->routeIs('investment.terms')) aria-current="page" @endif>Terms &amp; Conditions</a>
                <a href="{{ route('investment.privacy') }}" @if (request()->routeIs('investment.privacy')) aria-current="page" @endif>Privacy Policy</a>
            </nav>
        </div>
        <p class="legal">{{ $setting->copyright }}</p>
    </footer>
    <script src="{{ asset('investment-template/js/nav.js') }}"></script>
</body>
</html>
