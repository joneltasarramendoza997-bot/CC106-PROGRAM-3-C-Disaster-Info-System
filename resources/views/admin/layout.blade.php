<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Buenavista Admin</title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
    <link rel="stylesheet" href="{{ asset('admin.css') }}">
</head>
<body class="admin-body">
    <a class="skip-link" href="#main">Skip to content</a>

    @if (request()->routeIs('login'))
        <main id="main" class="admin-auth" tabindex="-1">
            @yield('content')
        </main>
    @else
        <div class="admin-shell">
            <aside class="admin-sidebar">
                <a class="admin-brand" href="{{ route('admin.home') }}">
                    <span class="admin-mark" aria-hidden="true">B</span>
                    <span>Buenavista <small>Content administration</small></span>
                </a>

                <nav class="admin-nav" aria-label="Admin navigation">
                    <a href="{{ route('admin.home') }}" @if (request()->routeIs('admin.home')) aria-current="page" @endif>Overview</a>

                    @foreach (config('admin.sections') as $key => $details)
                        @php($index = 'admin.'.$key.'.index')
                        <a href="{{ route($index) }}"
                            @if (request()->routeIs($index))
                                aria-current="page"
                            @elseif (request()->routeIs('admin.'.$key.'.*'))
                                aria-current="location"
                            @endif>{{ $details['label'] }}</a>
                    @endforeach
                </nav>

                <div class="admin-sidebar-actions">
                    <a href="{{ route('home') }}">Public website <span aria-hidden="true">&nearr;</span></a>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Sign out</button>
                    </form>
                </div>
            </aside>

            <main id="main" class="admin-main" tabindex="-1">
                @if (session('status'))
                    <p class="success-notice" role="status">{{ session('status') }}</p>
                @endif

                @yield('content')
            </main>
        </div>
    @endif
</body>
</html>
