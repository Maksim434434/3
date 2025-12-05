<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Управление товарами')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">git init
    <header class="bg-blue-600 text-white shadow">
        <div class="container mx-auto px-4 py-4">
            <h1 class="text-2xl font-bold">Управление товарами</h1>
        </div>
    </header>

    @if(session()->has('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <main class="container mx-auto px-4 py-6 flex-grow">
        @yield('content')
    </main>

    <footer class="bg-blue-800 text-white py-4">
        <div class="container mx-auto px-4 text-center">
            <p>© {{ date('Y') }} Система управления товарами</p>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
