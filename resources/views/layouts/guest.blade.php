<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'InternHub') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-900 bg-slate-50">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Brand Panel (40%) -->
        <aside class="hidden lg:flex lg:col-span-5 flex-col justify-between bg-[#0f2438] text-white p-10 xl:p-14">
            <div>
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-lg font-semibold tracking-tight text-white">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-teal-600 text-sm font-bold text-white">IH</span>
                    <span>InternHub</span>
                </a>
            </div>

            <div class="my-auto max-w-md py-12">
                <h2 class="text-3xl font-bold tracking-tight leading-snug text-white">
                    Your OJT hours and requirements in one place.
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-300">
                    Track daily attendance, submit PDF reports, and monitor coordinator approvals from a single workspace.
                </p>

                <ul class="mt-8 space-y-4 text-sm text-slate-200">
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-teal-500/20 text-teal-300">✓</span>
                        <span><strong class="font-medium text-white">Daily Time Record:</strong> Log daily hours and track remaining OJT time automatically.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-teal-500/20 text-teal-300">✓</span>
                        <span><strong class="font-medium text-white">Secure PDF Submissions:</strong> Upload weekly reports and certificates in private storage.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-teal-500/20 text-teal-300">✓</span>
                        <span><strong class="font-medium text-white">Coordinator Verification:</strong> Real-time approval status for every entry and document.</span>
                    </li>
                </ul>
            </div>

            <p class="text-xs text-slate-400">
                Staging system for ITM 112 class project. Use fake data only.
            </p>
        </aside>

        <!-- Right Form Panel (60%) -->
        <main class="lg:col-span-7 flex flex-col justify-center items-center px-6 py-10 sm:px-12">
            <!-- Mobile Brand Header -->
            <div class="mb-6 lg:hidden">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xl font-bold tracking-tight text-[#0f2438]">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-teal-700 text-sm font-bold text-white">IH</span>
                    <span>InternHub</span>
                </a>
            </div>

            <div class="w-full max-w-md rounded-xl border border-slate-200 bg-white p-7 sm:p-8 shadow-sm">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-slate-400 lg:hidden">
                Staging system for ITM 112 class project. Use fake data only.
            </p>
        </main>

    </div>
</body>
</html>