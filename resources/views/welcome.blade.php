<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InternHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-6 text-center">
        <h1 class="text-4xl font-bold">InternHub</h1>
        <p class="mt-3 max-w-xl text-gray-600">
            Track your OJT daily time record and upload weekly reports and certificates for review.
        </p>

        <div class="mt-6 flex gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="rounded bg-gray-800 px-5 py-2 text-white">Go to dashboard</a>
            @else
                <a href="{{ route('login') }}" class="rounded bg-gray-800 px-5 py-2 text-white">Log in</a>
                <a href="{{ route('register') }}" class="rounded border border-gray-800 px-5 py-2 text-gray-800">Register</a>
            @endauth
        </div>

        <p class="mt-10 text-xs text-gray-500">Staging system for a class project. Use fake data only.</p>
    </div>
</body>
</html>
