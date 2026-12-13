<x-app-layout>
    <x-slot name="header">
        <h2>Review time records</h2>
        <p>Approve or reject each entry. Students can edit an entry only while it is pending.</p>
    </x-slot>

    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Date</th>
                        <th>Time in</th>
                        <th>Time out</th>
                        <th>Task</th>
                        <th>Status</th>
                        <th>Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entries as $entry)
                        <tr>
                            <td>{{ $entry->user->name }}</td>
                            <td class="num">{{ \App\Support\StudentId::display($entry->user->student_id, auth()->user()) }}</td>
                            <td class="num">{{ $entry->entry_date }}</td>
                            <td class="num">{{ $entry->time_in }}</td>
                            <td class="num">{{ $entry->time_out }}</td>
                            <td class="cell-wrap">{{ $entry->task_description }}</td>
                            <td><x-status-badge :status="$entry->status" /></td>
                            <td>
                                <div class="row-actions">
                                    @if ($entry->status !== 'approved')
                                        <form method="POST" action="{{ route('admin.dtr.review', $entry) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="link-ok">Approve</button>
                                        </form>
                                    @endif
                                    @if ($entry->status !== 'rejected')
                                        <form method="POST" action="{{ route('admin.dtr.review', $entry) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="link-danger">Reject</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-row">No time records have been submitted yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
