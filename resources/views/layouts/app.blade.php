<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- JavaScript for the current page --}}
    @stack('scripts')

    <title>@yield('title', 'Cosmos')</title>
</head>

<body class="min-h-screen bg-cosmos-bg text-cosmos-text">

    @php
        $navLinks = [
            ['label' => 'Sessions', 'url' => route('sessions'), 'active' => request()->is('sessions*')],
            ['label' => 'Tasks', 'url' => route('tasks.index'), 'active' => request()->is('tasks*')],
            ['label' => 'Dashboard', 'url' => route('dashboard'), 'active' => request()->is('dashboard*')],
        ];
    @endphp

    <nav class="relative flex flex-wrap items-center justify-between gap-y-3 border-b border-cosmos-line bg-cosmos-bg px-4 py-3 sm:px-8">

        <!-- Logo -->
        <a href="{{ route('sessions') }}" class="flex shrink-0 items-center gap-3">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-cosmos-lilac bg-cosmos-deep">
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
        </a>

        <!-- Desktop Navigation -->
        <div class="hidden items-center gap-8 md:flex">
            @foreach ($navLinks as $link)
                <a
                    href="{{ $link['url'] }}"
                    class="nav-link {{ $link['active'] ? 'is-active' : '' }}"
                    @if ($link['active']) aria-current="page" @endif
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>

        <!-- Desktop Profile -->
        <div class="hidden min-w-0 items-center gap-3 md:flex">
            @auth
                <div class="avatar" title="{{ auth()->user()->username }}">
                    {{ mb_strtoupper(mb_substr(auth()->user()->username, 0, 1)) }}
                </div>

                <span class="max-w-40 truncate">
                    {{ auth()->user()->username }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="icon-btn" title="Log out" aria-label="Log out">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-cosmos-muted hover:text-cosmos-text">
                    Login
                </a>
                <a href="{{ route('register') }}" class="text-cosmos-muted hover:text-cosmos-text">
                    Register
                </a>
            @endauth
        </div>

        <!-- Mobile Menu Button -->
        <button
            type="button"
            id="mobile-menu-toggle"
            class="icon-btn flex h-10 w-10 items-center justify-center md:hidden"
            aria-label="Toggle navigation menu"
            aria-expanded="false"
            aria-controls="mobile-menu"
        >
            <i class="fa-solid fa-bars text-xl"></i>
        </button>

        <!-- Mobile Dropdown Menu -->
        <div
            id="mobile-menu"
            class="hidden w-full basis-full flex-col gap-4 border-t border-cosmos-line pt-4 md:hidden"
        >
            @foreach ($navLinks as $link)
                <a
                    href="{{ $link['url'] }}"
                    class="nav-link {{ $link['active'] ? 'is-active' : '' }}"
                    @if ($link['active']) aria-current="page" @endif
                >
                    {{ $link['label'] }}
                </a>
            @endforeach

            <div class="flex items-center gap-3 border-t border-cosmos-line pt-4">
                @auth
                    <div class="avatar" title="{{ auth()->user()->username }}">
                        {{ mb_strtoupper(mb_substr(auth()->user()->username, 0, 1)) }}
                    </div>

                    <span class="max-w-40 truncate text-sm">
                        {{ auth()->user()->username }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="ml-auto">
                        @csrf
                        <button type="submit" class="icon-btn" title="Log out" aria-label="Log out">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-cosmos-muted hover:text-cosmos-text">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="text-cosmos-muted hover:text-cosmos-text">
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
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');

            if (!mobileMenuToggle || !mobileMenu) return;

            mobileMenuToggle.addEventListener('click', () => {
                const isOpen = mobileMenu.classList.contains('hidden');

                mobileMenu.classList.toggle('hidden', !isOpen);
                mobileMenu.classList.toggle('flex', isOpen);

                mobileMenuToggle.setAttribute('aria-expanded', isOpen);

                mobileMenuToggle.innerHTML = isOpen
                    ? '<i class="fa-solid fa-xmark text-xl"></i>'
                    : '<i class="fa-solid fa-bars text-xl"></i>';
            });
        });
    </script>

</body>
</html>