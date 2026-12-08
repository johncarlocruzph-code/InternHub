<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">OJT Documents</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            <a href="{{ route('documents.create') }}" class="mb-4 inline-block rounded bg-gray-800 px-4 py-2 text-white">Upload document</a>

            <form method="GET" action="{{ route('documents.index') }}" class="mb-4 flex flex-wrap gap-2 bg-white p-4 shadow sm:rounded-lg">
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search title"
                       class="rounded-md border-gray-300 text-sm shadow-sm">

                <select name="type" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">All types</option>
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['type'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <select name="status" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">All statuses</option>
                    @foreach (['pending', 'approved', 'rejected'] as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>

                <button type="submit" class="rounded bg-gray-800 px-4 py-2 text-sm text-white">Search</button>
                <a href="{{ route('documents.index') }}" class="self-center text-sm text-gray-600">Reset</a>
            </form>

            @error('q') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

            <div class="overflow-x-auto bg-white p-4 shadow sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b text-left">
                            <th class="p-2">Student</th>
                            <th class="p-2">Student ID</th>
                            <th class="p-2">Title</th>
                            <th class="p-2">Type</th>
                            <th class="p-2">Status</th>
                            <th class="p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documents as $document)
                            <tr class="border-b">
                                <td class="p-2">{{ $document->user->name }}</td>
                                <td class="p-2">{{ \App\Support\StudentId::display($document->user->student_id, auth()->user()) }}</td>
                                <td class="p-2">{{ $document->title }}</td>
                                <td class="p-2">{{ $types[$document->type] ?? $document->type }}</td>
                                <td class="p-2">{{ $document->status }}</td>
                                <td class="p-2">
                                    @can('view', $document)
                                        <a href="{{ route('documents.download', $document) }}" class="text-blue-600">Download</a>
                                    @endcan
                                    @can('delete', $document)
                                        <form method="POST" action="{{ route('documents.destroy', $document) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ml-2 text-red-600">Delete</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-4 text-center text-gray-500">No documents found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
