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

    <nav class="relative flex flex-wrap items-center justify-between border-b border-cosmos-aqua/20 bg-cosmos-bg px-4 py-3 sm:px-6 lg:px-8">

        <!-- Logo -->
        <a href="{{ route('sessions') }}" class="flex shrink-0 items-center gap-2 sm:gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-full border border-white bg-cosmos-deep sm:h-12 sm:w-12">
                <img
                    src="{{ asset('images/COSMOS logo(no bg).svg') }}"
                    alt="Cosmos"
                    class="h-8 w-8 object-contain sm:h-10 sm:w-10"
                >
            </div>

            <img
                src="{{ asset('images/COSMOS bold logotype(no bg).svg') }}"
                alt="Cosmos"
                class="h-5 w-auto sm:h-6"
            >
        </a>

        <!-- Desktop Navigation -->
        <div class="hidden items-center gap-8 md:flex">
            <a href="{{ route('sessions') }}" class="{{ request()->is('sessions*') ? 'text-white font-semibold' : 'text-cosmos-muted hover:text-white' }}">
                Sessions
            </a>

            <a href="{{ route('tasks.index') }}" class="{{ request()->is('tasks*') ? 'text-white font-semibold' : 'text-cosmos-muted hover:text-white' }}">
                Tasks
            </a>

            <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard*') ? 'text-white font-semibold' : 'text-cosmos-muted hover:text-white' }}">
                Dashboard
            </a>
        </div>

        <!-- Desktop Profile -->
        <div class="hidden items-center gap-3 md:flex">
            @auth
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-cosmos-purple/70 font-bold text-white">
                {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
            </div>

            <span>{{ auth()->user()->username }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="ml-2 text-cosmos-muted transition hover:text-white"
                    title="Logout"
                    aria-label="Logout">
                    <i class="fa-solid fa-right-from-bracket text-lg pointer-events-none"></i>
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

        <!-- Mobile Menu Button -->
        <button
            type="button" id="mobile-menu-toggle" class="flex h-10 w-10 items-center justify-center rounded-lg text-white hover:bg-white/10 md:hidden"
            aria-label="Toggle navigation menu"
            aria-expanded="false"
        >
            <i class="fa-solid fa-bars text-xl"></i>
        </button>

        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="hidden w-full basis-full flex flex-col gap-4 border-t border-white/10 pt-4 md:hidden">
            <a href="{{ route('sessions') }}" class="{{ request()->is('sessions*') ? 'font-semibold text-white' : 'text-cosmos-muted' }}">
                Sessions
            </a>

            <a href="{{ route('tasks.index') }}" class="{{ request()->is('tasks*') ? 'font-semibold text-white' : 'text-cosmos-muted' }}">
                Tasks
            </a>

            <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard*') ? 'font-semibold text-white' : 'text-cosmos-muted' }}">
                Dashboard
            </a>

            <div class="flex items-center gap-3 border-t border-white/10 pt-4">
                @auth
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-cosmos-purple/70 font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                    </div>

                    <span class="text-sm">{{ auth()->user()->username }}</span>

                    <form action="{{ route('logout') }}" method="POST" class="ml-auto">
                        @csrf
                        <button type="submit"
                            class="text-cosmos-muted hover:text-white"
                            title="Logout">
                            <i class="fa-solid fa-right-from-bracket text-lg"></i>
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
        </div>

    </nav>

    <main>
        @yield('content')
    </main>

<script>
    const userTimezone =
        Intl.DateTimeFormat().resolvedOptions().timeZone;

    console.log('Detected timezone:', userTimezone);


    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');

    mobileMenuToggle.addEventListener('click', () => {
        const isOpen = mobileMenu.classList.contains('hidden');

        if (isOpen) {
            mobileMenu.classList.remove('hidden');
            mobileMenu.classList.add('flex');
        } else {
            mobileMenu.classList.remove('flex');
            mobileMenu.classList.add('hidden');
        }

        mobileMenuToggle.setAttribute('aria-expanded', isOpen);

        mobileMenuToggle.innerHTML = isOpen
            ? '<i class="fa-solid fa-xmark text-xl"></i>'
            : '<i class="fa-solid fa-bars text-xl"></i>';
    });
</script>

</body>
</html>