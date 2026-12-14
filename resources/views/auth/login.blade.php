<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Sign in to your account</h1>
        <p class="mt-1 text-sm text-slate-500">Enter your email and password to access InternHub.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 rounded-lg border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-800" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email address')" class="text-slate-700 font-medium" />
            <x-text-input
                id="email"
                class="mt-1.5 block w-full rounded-lg border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="name@internhub.test"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" class="text-slate-700 font-medium" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-teal-700 hover:text-teal-800 hover:underline" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            <x-text-input
                id="password"
                class="mt-1.5 block w-full rounded-lg border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••••••"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input
                id="remember_me"
                type="checkbox"
                class="h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-600"
                name="remember"
            >
            <label for="remember_me" class="ms-2 text-sm text-slate-600">
                {{ __('Keep me signed in') }}
            </label>
        </div>

        <!-- Submit Button -->
        <div class="pt-1">
            <button
                type="submit"
                class="w-full rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2"
            >
                {{ __('Sign in') }}
            </button>
        </div>
    </form>

    @if (Route::has('register'))
        <p class="mt-6 text-center text-sm text-slate-500">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-medium text-teal-700 hover:text-teal-800 hover:underline">
                Create an account
            </a>
        </p>
    @endif
</x-guest-layout>