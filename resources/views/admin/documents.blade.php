<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Review Documents</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
            <a href="{{ route('admin.index') }}" class="mb-4 inline-block text-sm text-gray-600">&larr; Admin panel</a>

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
                                <td class="p-2">{{ $document->type }}</td>
                                <td class="p-2">{{ $document->status }}</td>
                                <td class="p-2">
                                    <a href="{{ route('documents.download', $document) }}" class="text-blue-600">Download</a>

                                    @if ($document->status !== 'approved')
                                        <form method="POST" action="{{ route('admin.documents.review', $document) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="ml-2 text-green-700">Approve</button>
                                        </form>
                                    @endif
                                    @if ($document->status !== 'rejected')
                                        <form method="POST" action="{{ route('admin.documents.review', $document) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="ml-2 text-red-600">Reject</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('documents.destroy', $document) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-2 text-gray-600">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-4 text-center text-gray-500">No documents yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
