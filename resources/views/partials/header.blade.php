@php
    $route = Route::currentRouteName();
@endphp
<header class="site-header">
    <div class="container">
        <nav class="nav">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/brands/logo-dark.png') }}" alt="AutomateBolt" class="brand-img">
            </a>

            <ul class="nav-links">
                <li><a href="{{ route('home') }}" class="{{ $route == 'home' ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('platform') }}" class="{{ $route == 'platform' ? 'active' : '' }}">Platform</a></li>
                <li><a href="{{ route('solutions') }}" class="{{ $route == 'solutions' ? 'active' : '' }}">Solutions</a></li>
                <li><a href="{{ route('pricing') }}" class="{{ $route == 'pricing' ? 'active' : '' }}">Pricing</a></li>
                <li><a href="{{ route('resources') }}" class="{{ $route == 'resources' ? 'active' : '' }}">Resources</a></li>
                <li><a href="{{ route('about') }}" class="{{ $route == 'about' ? 'active' : '' }}">About</a></li>
            </ul>

            <div class="nav-cta">
                <a href="{{ route('contact') }}" class="btn btn--ghost">Talk to sales</a>
                <a href="{{ route('contact') }}" class="btn btn--primary">Start free trial <span class="arrow">→</span></a>
                <button class="nav-toggle" aria-label="Toggle navigation"><span></span></button>
            </div>
        </nav>
    </div>
</header>
