<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Register - Cosmos</title>

        @vite(['resources/css/app.css', 'resources/js/app.js',])
    </head>
    <body class="bg-cosmos-bg flex items-center justify-center min-h-screen px-6 py-10">
        <div class="w-full max-w-md">

            
            <div class="flex  items-center justify-center">
                <img
                    src="{{ asset('images/COSMOS logo(no bg).svg') }}"
                    alt="Cosmos"
                    class="h-30 w-30 object-contain"
                >
            </div>
            
            <div class="flex mb-4 items-center justify-center">
                <img
                src="{{ asset('images/COSMOS bold logotype(no bg).svg') }}"
                alt="Cosmos"
                class="h-10 w-auto"
                >
            </div>
            

            <div class="bg-cosmos-purple shadow-sm rounded-2xl p-8">

                <h2 class="text-2xl font-semibold text-white mb-6">Create your account</h2>

                @if ($errors->any())
                    <div class="mb-5 rounded-lg bg-red-50 border border-red-200 px-4 py-3">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li class="text-sm text-red-600">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf
                    <input type="hidden" name="timezone" id="timezone">
                    
                    <div>
                        <label for="username" class="block text-sm font-medium text-white mb-2">Username:</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Enter your username"
                        class="w-full rounded-lg border border-white px-4 p-3 
                               focus:outline-none focus:ring-2 focus:ring-cosmos-blue focus:border-cosmos-blue"
                        required autofocus>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-white mb-2">Email:</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="cosmos@gmail.com"
                        class="w-full rounded-lg border border-white px-4 p-3 
                               focus:outline-none focus:ring-2 focus:ring-cosmos-blue focus:border-cosmos-blue"
                        required>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-white mb-2">Password:</label>
                        <input type="password" id="password" name="password" placeholder="Create a password"
                        class="w-full rounded-lg border border-white px-4 p-3 
                               focus:outline-none focus:ring-2 focus:ring-cosmos-blue focus:border-cosmos-blue"
                        required>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-white mb-2">Confirm Password:</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password"
                        class="w-full rounded-lg border border-white px-4 p-3 
                               focus:outline-none focus:ring-2 focus:ring-cosmos-blue focus:border-cosmos-blue"
                        required>
                    </div>

                    <div>
                        <button type="submit" class="w-full rounded-lg bg-cosmos-deep/70 py-3 px-4 
                                      text-sm font-semibold text-white hover:bg-cosmos-aqua hover:text-cosmos-deep transition">
                            Create Account
                        </button>
                    </div>
                </form>

                <p class="text-center text-medium text-white mt-6">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="font-medium text-cosmos-blue hover:text-cosmos-aqua">
                        Login here
                    </a>
                </p>
                <p class="text-center ">
                    <a href="{{ route('sessions') }}" class="font-medium text-cosmos-blue hover:text-cosmos-aqua">
                        Continue as Guest
                    </a>    
                </p>
            </div>
        </div>

    <script>
            document.addEventListener('DOMContentLoaded', () => {
                const timezone = Intl.DateTimeFormat()
                    .resolvedOptions().timeZone;

                document.getElementById('timezone').value = timezone;
            });
    </script>   

    </body>
</html>