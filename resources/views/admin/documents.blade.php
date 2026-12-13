<x-app-layout>
    <x-slot name="header">
        <h2>Review documents</h2>
        <p>Download a file to check it, then approve or reject it.</p>
    </x-slot>

    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($documents as $document)
                        <tr>
                            <td>{{ $document->user->name }}</td>
                            <td class="num">{{ \App\Support\StudentId::display($document->user->student_id, auth()->user()) }}</td>
                            <td class="cell-wrap">{{ $document->title }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $document->type)) }}</td>
                            <td><x-status-badge :status="$document->status" /></td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ route('documents.download', $document) }}" class="link">Download</a>

                                    @if ($document->status !== 'approved')
                                        <form method="POST" action="{{ route('admin.documents.review', $document) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="link-ok">Approve</button>
                                        </form>
                                    @endif
                                    @if ($document->status !== 'rejected')
                                        <form method="POST" action="{{ route('admin.documents.review', $document) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="link-danger">Reject</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('documents.destroy', $document) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-row">No documents have been uploaded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
