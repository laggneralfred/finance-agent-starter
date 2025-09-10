<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elf Investments</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 antialiased">
    <div class="min-h-screen flex flex-col justify-center items-center">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-indigo-600">Elf Investments</h1>
            <p class="mt-4 text-lg text-gray-600">
                Laravel 12 running on Docker + Caddy with HTTPS
            </p>

            <div class="mt-8 space-x-4">
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="px-6 py-2 bg-green-600 text-white rounded shadow hover:bg-green-700">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-6 py-2 bg-red-500 text-white rounded shadow hover:bg-red-600">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="px-6 py-2 bg-indigo-600 text-white rounded shadow hover:bg-indigo-700">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-6 py-2 bg-gray-200 text-gray-700 rounded shadow hover:bg-gray-300">
                        Register
                    </a>
                @endauth
            </div>
        </div>

        <footer class="mt-16 text-sm text-gray-500">
            © {{ date('Y') }} Elf Investments. All rights reserved.
        </footer>
    </div>
</body>
</html>

