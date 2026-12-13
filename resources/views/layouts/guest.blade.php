<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'InternHub') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="auth-shell">
        <div class="auth-brand">
            <a href="{{ url('/') }}" class="brand">InternHub</a>

            <div>
                <h1>Your OJT hours and requirements in one place.</h1>
                <p>Log each working day, upload your weekly reports and certificates, and see what your coordinator has approved.</p>
            </div>

            <p class="fineprint">Staging system for a class project. Use fake data only.</p>
        </div>

        <div class="auth-panel">
            <div class="auth-card">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
