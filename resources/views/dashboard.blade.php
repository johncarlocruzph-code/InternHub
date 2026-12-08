<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <p class="mb-4 text-gray-900">Welcome to InternHub, {{ auth()->user()->name }}.</p>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('dtr.index') }}" class="rounded bg-gray-800 px-4 py-2 text-white">My DTR</a>
                    <a href="{{ route('documents.index') }}" class="rounded bg-gray-800 px-4 py-2 text-white">My documents</a>

                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.index') }}" class="rounded bg-blue-700 px-4 py-2 text-white">Admin panel</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
