<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit DTR Entry</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-xl sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('dtr.update', $entry) }}">
                    @csrf
                    @method('PATCH')
                    @include('dtr._form')
                    <button type="submit" class="rounded bg-gray-800 px-4 py-2 text-white">Update entry</button>
                    <a href="{{ route('dtr.index') }}" class="ml-3 text-sm text-gray-600">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
