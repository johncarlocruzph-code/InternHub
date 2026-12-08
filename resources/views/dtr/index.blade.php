<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Daily Time Record</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            <a href="{{ route('dtr.create') }}" class="mb-4 inline-block rounded bg-gray-800 px-4 py-2 text-white">New entry</a>

            <form method="GET" action="{{ route('dtr.index') }}" class="mb-4 flex flex-wrap items-end gap-2 bg-white p-4 shadow sm:rounded-lg">
                <div>
                    <label for="from" class="block text-xs text-gray-600">From</label>
                    <input id="from" type="date" name="from" value="{{ $filters['from'] ?? '' }}"
                           class="rounded-md border-gray-300 text-sm shadow-sm">
                </div>
                <div>
                    <label for="to" class="block text-xs text-gray-600">To</label>
                    <input id="to" type="date" name="to" value="{{ $filters['to'] ?? '' }}"
                           class="rounded-md border-gray-300 text-sm shadow-sm">
                </div>
                <button type="submit" class="rounded bg-gray-800 px-4 py-2 text-sm text-white">Filter</button>
                <a href="{{ route('dtr.index') }}" class="self-center text-sm text-gray-600">Reset</a>
            </form>

            @error('from') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror
            @error('to') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

            <div class="mb-4 bg-white p-4 shadow sm:rounded-lg">
                <p class="text-sm text-gray-600">Approved hours (in this list)</p>
                <p class="text-2xl font-semibold">{{ $approvedHours }}</p>
            </div>

            <div class="overflow-x-auto bg-white p-4 shadow sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b text-left">
                            <th class="p-2">Student</th>
                            <th class="p-2">Student ID</th>
                            <th class="p-2">Date</th>
                            <th class="p-2">In</th>
                            <th class="p-2">Out</th>
                            <th class="p-2">Task</th>
                            <th class="p-2">Status</th>
                            <th class="p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($entries as $entry)
                            <tr class="border-b">
                                <td class="p-2">{{ $entry->user->name }}</td>
                                <td class="p-2">{{ \App\Support\StudentId::display($entry->user->student_id, auth()->user()) }}</td>
                                <td class="p-2">{{ $entry->entry_date }}</td>
                                <td class="p-2">{{ $entry->time_in }}</td>
                                <td class="p-2">{{ $entry->time_out }}</td>
                                <td class="p-2">{{ $entry->task_description }}</td>
                                <td class="p-2">{{ $entry->status }}</td>
                                <td class="p-2">
                                    @can('update', $entry)
                                        <a href="{{ route('dtr.edit', $entry) }}" class="text-blue-600">Edit</a>
                                    @endcan
                                    @can('delete', $entry)
                                        <form method="POST" action="{{ route('dtr.destroy', $entry) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ml-2 text-red-600">Delete</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-4 text-center text-gray-500">No entries found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
