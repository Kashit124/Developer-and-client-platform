<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Developer Job Platform</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>
        // set saved theme (or the computer's theme) before the page shows
        document.documentElement.setAttribute('data-theme',
            localStorage.getItem('theme') ||
            (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));
    </script>
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <h1 class="brand">Developer Job Platform</h1>
            <nav class="nav">
            @auth
                @if (auth()->user()->isDeveloper())
                    <a href="{{ route('jobs.index') }}">Jobs</a>
                    <a href="{{ route('applications.index') }}">My Applications</a>
                @else
                    <a href="{{ route('my-jobs.index') }}">My Jobs</a>
                    <a href="{{ route('my-jobs.create') }}">Post a Job</a>
                @endif
                <span class="user-chip">{{ auth()->user()->name }} ({{ auth()->user()->role }}@if(auth()->user()->post), {{ auth()->user()->post }}@endif)</span>
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-outline">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Sign Up</a>
            @endauth
                <button type="button" id="theme-toggle" class="btn-outline">Dark</button>
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="msg">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <script>
        // light / dark toggle
        var toggle = document.getElementById('theme-toggle');
        var root = document.documentElement;

        function showLabel() {
            toggle.textContent = root.getAttribute('data-theme') === 'dark' ? 'Light' : 'Dark';
        }

        toggle.addEventListener('click', function () {
            var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            showLabel();
        });

        showLabel();
    </script>
</body>
</html>
