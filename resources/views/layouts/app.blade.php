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
    <div x-data="{ open: false }" class="app-shell">
        <div class="topbar">
            <a href="{{ route('dashboard') }}" class="brand">InternHub</a>
            <button type="button" class="topbar-btn" @click="open = !open" aria-label="Toggle menu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <aside class="sidebar" :class="{ 'is-open': open }">
            <a href="{{ route('dashboard') }}" class="brand">InternHub</a>

            <nav class="side-nav" aria-label="Main">
                <a href="{{ route('dashboard') }}" class="side-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Dashboard</a>
                <a href="{{ route('dtr.index') }}" class="side-link {{ request()->routeIs('dtr.*') ? 'is-active' : '' }}">Daily time record</a>
                <a href="{{ route('documents.index') }}" class="side-link {{ request()->routeIs('documents.*') ? 'is-active' : '' }}">Documents</a>

                @if (auth()->user()->role === 'admin')
                    <p class="side-heading">Admin</p>
                    <a href="{{ route('admin.index') }}" class="side-link {{ request()->routeIs('admin.index') ? 'is-active' : '' }}">Overview</a>
                    <a href="{{ route('admin.dtr') }}" class="side-link {{ request()->routeIs('admin.dtr') ? 'is-active' : '' }}">Review time records</a>
                    <a href="{{ route('admin.documents') }}" class="side-link {{ request()->routeIs('admin.documents') ? 'is-active' : '' }}">Review documents</a>
                    <a href="{{ route('admin.users') }}" class="side-link {{ request()->routeIs('admin.users') ? 'is-active' : '' }}">Users</a>
                    <a href="{{ route('admin.security-log') }}" class="side-link {{ request()->routeIs('admin.security-log') ? 'is-active' : '' }}">Security log</a>
                @endif
            </nav>

            <div class="side-user">
                <p class="name">{{ auth()->user()->name }}</p>
                <p class="role">{{ ucfirst(auth()->user()->role) }}</p>
                <div class="side-user-links">
                    <a href="{{ route('profile.edit') }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Log out</button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="app-content">
            @isset($header)
                <header class="page-header">
                    {{ $header }}
                </header>
            @endisset

            <main class="page-main">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
