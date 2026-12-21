<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>@yield('title', 'Cosmos')</title>
</head>

<body class="min-h-screen bg-cosmos-bg text-cosmos-text">

    <nav class="flex items-center justify-between border-b border-cosmos-aqua/20 bg-cosmos-bg px-8 py-3">

        <!-- Logo -->
        <div class="flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-full border border-white bg-cosmos-deep">
                <img
                    src="{{ asset('images/COSMOS logo(no bg).svg') }}"
                    alt="Cosmos"
                    class="h-10 w-10 object-contain"
                >
            </div>

            <img
                src="{{ asset('images/COSMOS bold logotype(no bg).svg') }}"
                alt="Cosmos"
                class="h-6 w-auto"
            >
        </div>

        <!-- Navigation -->
        <div class="flex items-center gap-8">
            <a href="{{ route('sessions') }}" class="{{ request()->is('sessions') ? 'text-white font-semibold' : 'text-cosmos-muted hover:text-white' }}">
                Sessions
            </a>

            <a href="{{ route('tasks.index') }}" class="{{ request()->is('tasks') ? 'text-white font-semibold' : 'text-cosmos-muted hover:text-white' }}">
                Tasks
            </a>

            <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'text-white font-semibold' : 'text-cosmos-muted hover:text-white' }}">
                Dashboard
            </a>
        </div>

        <!-- Profile -->
        <div class="flex items-center gap-3">
            @auth
            <div class="h-10 w-10 rounded-full bg-cosmos-purple"></div>
            <span>
                {{ auth()->user()->username }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-cosmos-muted hover:text-white">
                    Logout
                </button>
            </form>
            @else
            <a href="{{ route('login') }}" class="text-cosmos-muted hover:text-white">
                Login
            </a>
            <a href="{{ route('register') }}" class="text-cosmos-muted hover:text-white">
                Register
            </a>
            @endauth
        </div>

    </nav>

    <main>
        @yield('content')
    </main>

<script>
    const userTimezone =
        Intl.DateTimeFormat().resolvedOptions().timeZone;

    console.log('Detected timezone:', userTimezone);
</script>

</body>
</html>