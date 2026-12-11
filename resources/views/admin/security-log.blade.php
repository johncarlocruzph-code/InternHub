<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Security Log</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
            <a href="{{ route('admin.index') }}" class="mb-4 inline-block text-sm text-gray-600">&larr; Admin panel</a>

            <div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
                @foreach ($counts as $name => $count)
                    <div class="bg-white p-4 shadow sm:rounded-lg">
                        <p class="text-sm text-gray-500">{{ ucfirst($name) }}</p>
                        <p class="text-2xl font-semibold">{{ $count }}</p>
                    </div>
                @endforeach
            </div>

            <p class="mb-2 text-sm text-gray-600">Showing the most recent security events from the application log (newest first).</p>

            <div class="overflow-x-auto bg-white p-4 shadow sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b text-left">
                            <th class="p-2">Time</th>
                            <th class="p-2">Event</th>
                            <th class="p-2">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($events as $event)
                            <tr class="border-b">
                                <td class="p-2 whitespace-nowrap">{{ $event['time'] }}</td>
                                <td class="p-2">{{ $event['event'] }}</td>
                                <td class="p-2 break-all text-gray-600">{{ $event['details'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-4 text-center text-gray-500">No security events recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
