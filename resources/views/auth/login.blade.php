<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login - Cosmos</title>

        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/pages/auth.js'])
    </head>

    <body class="bg-cosmos-bg flex items-center justify-center min-h-screen px-6">

        <div class="w-full max-w-md">
            
            <!-- Logo -->
            <div class="flex flex-col items-center justify-center mb-6">
                <img src="{{ asset('images/COSMOS logo(no bg).svg') }}"
                    alt="Cosmos"
                    class="h-24 w-24 object-contain">

                <img src="{{ asset('images/COSMOS bold logotype(no bg).svg') }}"
                    alt="Cosmos"
                    class="mt-2 h-8 w-auto">
            </div>

            <!-- Login Container -->
            <div class="bg-cosmos-purple shadow-md rounded-2xl  p-8">
                <h2 class="text-2xl font-semibold text-cosmos-text mb-6">Login to your account</h2>

                @if ($errors->any())
                    <div class="mb-5 rounded-lg border form-error px-4 py-3">
                            @foreach ($errors->all() as $error)
                                <p class="text-sm">{{ $error }}</p>
                            @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                <input type="hidden" name="timezone" id="timezone">

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-cosmos-text mb-2">Email:</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email"
                        class="w-full rounded-lg border field-color px-4 p-3 focus:outline-none focus:ring-2 focus:ring-cosmos-aqua"
                        required autofocus>
                    </div>
    
                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-cosmos-text mb-2">Password:</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password"
                        class="w-full rounded-lg border field-color px-4 p-3 focus:outline-none focus:ring-2 focus:ring-cosmos-aqua"
                        required>
                    </div>

                    <div>
                        <button type="submit" class="w-full rounded-lg btn-primary py-3 px-4 text-sm font-semibold transition">
                            Login
                        </button>
                    </div>
                </form>

                <p class="text-center text-medium text-cosmos-text mt-6">
                    Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-cosmos-blue hover:text-cosmos-aqua">Register here</a>.</p>
                <p class="text-center ">
                    <a href="{{ route('sessions') }}" class="font-medium text-cosmos-blue hover:text-cosmos-aqua">
                        Continue as Guest
                    </a>    
                </p>
            </div>
        </div>

    </body>
</html>