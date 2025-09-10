<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elf Investments</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body class="min-h-screen bg-gray-50 flex">
    {{-- Sidebar --}}
    <aside class="w-64 bg-white border-r border-gray-200">
        <div class="p-4 font-bold text-lg">Elf Investments</div>
        <nav class="px-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="block py-2 px-3 rounded hover:bg-gray-100">Dashboard</a>
            <a href="{{ route('advice.suggest') }}" class="block py-2 px-3 rounded hover:bg-gray-100">AI Advice</a>
            <a href="{{ route('reports') }}" class="block py-2 px-3 rounded hover:bg-gray-100">Reports</a>
        </nav>
    </aside>

    {{-- Main content --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>
</body>
</html>
