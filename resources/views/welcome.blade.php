<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center">
        <h1 class="text-4xl font-bold mb-6">Welcome to the Anonymous report!</h1>

        @auth
            <!-- If logged in, go to dashboard -->
            <a href="{{ route('dashboard') }}" class="px-6 py-3 bg-blue-500 text-white rounded">Click to Login</a>
        @else
            <!-- If not logged in, go to your login page -->
            <a href="{{ route('login') }}" class="px-6 py-3 bg-blue-500 text-white rounded">Login</a>
            <a href="{{ route('register') }}" class="px-6 py-3 bg-green-500 text-white rounded ml-4">Register</a>
        @endauth
    </div>
</body>
</html>
