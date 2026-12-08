<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Admin — {{ config('company.name') }}</title>
    <meta name="robots" content="noindex,nofollow">
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="background: var(--bg);">
<div class="top-bar"></div>

<header class="admin-bar">
    <div class="admin-bar-inner">
        <a href="{{ route('admin.dashboard') }}"><img src="{{ asset('img/logoapl1.png') }}" alt="{{ config('company.name') }}"></a>
        <nav class="admin-links">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.shipments.index') }}" class="{{ request()->routeIs('admin.shipments.*') ? 'active' : '' }}">Shipments</a>
            <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">Messages</a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener">View site ↗</a>
        </nav>
        <div class="admin-user">
            <span>{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-sm btn-outline">Logout</button>
            </form>
        </div>
    </div>
</header>

<main class="admin-main">
    @if (session('success'))
        <div class="flash" role="status">✅ {{ session('success') }}</div>
    @endif
    @yield('content')
</main>

<footer class="site-footer"><p>&copy; {{ now()->year }} {{ config('company.name') }}. Admin area.</p></footer>
</body>
</html>
