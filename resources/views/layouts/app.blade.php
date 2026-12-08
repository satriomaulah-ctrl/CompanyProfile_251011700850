<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home') | {{ config('company.name') }}</title>
    <meta name="description" content="@yield('description', config('company.about'))">
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="top-bar"></div>

<nav class="site-nav">
    <div class="nav-brand">
        <button class="hamburger" id="hamburgerBtn" aria-label="Toggle menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
        <a href="{{ route('home') }}" class="logo-wrap" aria-label="{{ config('company.name') }}">
            <img src="{{ asset('img/logoapl1.png') }}" alt="{{ config('company.name') }}">
        </a>
    </div>

    <div class="nav-links-row">
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Services</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contacts</a></li>
            <li><a href="{{ route('track') }}" class="{{ request()->routeIs('track') ? 'active' : '' }}">Track Delivery</a></li>
            <li><a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">{{ auth()->check() ? 'Dashboard' : 'Login' }}</a></li>
        </ul>
    </div>

    <div class="mobile-menu" id="mobileMenu">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
        <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Services</a>
        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a>
        <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contacts</a>
        <a href="{{ route('track') }}" class="{{ request()->routeIs('track') ? 'active' : '' }}">Track Delivery</a>
        <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}">{{ auth()->check() ? 'Dashboard' : 'Login' }}</a>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <p>&copy; {{ now()->year }} {{ config('company.name') }}. All rights reserved. &nbsp;|&nbsp; <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}">Admin Login</a></p>
</footer>

<button class="back-top" id="backTop" title="Back to top" aria-label="Back to top">↑</button>

<script src="{{ asset('js/main.js') }}" defer></script>
</body>
</html>
