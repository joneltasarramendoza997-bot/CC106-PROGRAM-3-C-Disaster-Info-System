<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Buenavista Disaster Info System</title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
    @stack('scripts')
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header">
        <div class="shell">
            <span class="site-icon" aria-hidden="true">🏘️</span>
            <a class="site-name" href="{{ route('home') }}">Buenavista Disaster Info System</a>
            <p>Community disaster preparedness · Bato, Catanduanes</p>
        </div>
    </header>

    <nav class="site-nav" aria-label="Main menu">
        <div class="shell menu">
            @foreach (['home' => 'Home', 'guides' => 'Guides', 'contacts' => 'Contacts', 'evacuation' => 'Evacuation', 'announcements' => 'Announcements', 'admin.home' => 'Admin'] as $routeName => $label)
                @php
                    $active = request()->routeIs($routeName)
                        || ($routeName === 'admin.home' && request()->routeIs('admin.*', 'login'));
                @endphp
                <a href="{{ route($routeName) }}" @if ($active) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </div>
    </nav>

    <main id="main" class="shell main-content" tabindex="-1">
        @if (config('demo.show_notice'))
            <p class="demo-notice"><strong>School project.</strong> For current warnings, follow <a href="https://www.pagasa.dost.gov.ph/tropical-cyclone/severe-weather-bulletin">DOST-PAGASA</a> and instructions from local officials.</p>
        @endif

        @if (session('status'))
            <p class="success-notice" role="status">{{ session('status') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
