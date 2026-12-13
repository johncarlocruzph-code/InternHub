@php($isAdmin = auth()->user()->role === 'admin')

<x-app-layout>
    <x-slot name="header">
        <h2>Documents</h2>
        <p>{{ $isAdmin ? 'Every student\'s uploaded reports and certificates.' : 'Your weekly reports and certificates, as PDF files.' }}</p>
    </x-slot>

    <form method="GET" action="{{ route('documents.index') }}" class="toolbar">
        <div class="field-group">
            <label for="q" class="field-label">Search title</label>
            <input id="q" type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="field field-auto">
        </div>
        <div class="field-group">
            <label for="type" class="field-label">Type</label>
            <select id="type" name="type" class="field field-auto">
                <option value="">All types</option>
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['type'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="field-group">
            <label for="status" class="field-label">Status</label>
            <select id="status" name="status" class="field field-auto">
                <option value="">All statuses</option>
                @foreach (['pending', 'approved', 'rejected'] as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-secondary">Search</button>
        <a href="{{ route('documents.index') }}" class="link" style="align-self:center;">Reset</a>

        <span class="toolbar-spacer"></span>
        <a href="{{ route('documents.create') }}" class="btn btn-primary">Upload document</a>
    </form>

    @error('q') <p class="field-error">{{ $message }}</p> @enderror

    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        @if ($isAdmin)
                            <th>Student</th>
                            <th>Student ID</th>
                        @endif
                        <th>Title</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($documents as $document)
                        <tr>
                            @if ($isAdmin)
                                <td>{{ $document->user->name }}</td>
                                <td class="num">{{ \App\Support\StudentId::display($document->user->student_id, auth()->user()) }}</td>
                            @endif
                            <td class="cell-wrap">{{ $document->title }}</td>
                            <td>{{ $types[$document->type] ?? $document->type }}</td>
                            <td><x-status-badge :status="$document->status" /></td>
                            <td>
                                <div class="row-actions">
                                    @can('view', $document)
                                        <a href="{{ route('documents.download', $document) }}" class="link">Download</a>
                                    @endcan
                                    @can('delete', $document)
                                        <form method="POST" action="{{ route('documents.destroy', $document) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-danger">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 6 : 4 }}" class="empty-row">No documents found. Upload a weekly report or certificate as a PDF.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
