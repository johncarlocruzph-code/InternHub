<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Admin Panel</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Students</p>
                    <p class="text-3xl font-semibold">{{ $studentCount }}</p>
                </div>
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Pending DTR entries</p>
                    <p class="text-3xl font-semibold">{{ $pendingDtr }}</p>
                </div>
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Pending documents</p>
                    <p class="text-3xl font-semibold">{{ $pendingDocuments }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.dtr') }}" class="rounded bg-gray-800 px-4 py-2 text-white">Review DTR</a>
                <a href="{{ route('admin.documents') }}" class="rounded bg-gray-800 px-4 py-2 text-white">Review documents</a>
                <a href="{{ route('admin.users') }}" class="rounded bg-gray-800 px-4 py-2 text-white">Users</a>
                <a href="{{ route('admin.security-log') }}" class="rounded bg-gray-800 px-4 py-2 text-white">Security log</a>
            </div>
        </div>
    </div>
</x-app-layout>
