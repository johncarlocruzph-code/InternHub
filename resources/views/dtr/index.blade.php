@php($isAdmin = auth()->user()->role === 'admin')

<x-app-layout>
    <x-slot name="header">
        <h2>Daily time record</h2>
        <p>{{ $isAdmin ? 'Every student\'s time records.' : 'Your logged working days and their review status.' }}</p>
    </x-slot>

    @if ($progress)
        <div class="card card-pad" style="margin-bottom: 1rem;">
            <dl class="stat-row">
                <div>
                    <dt>Required hours</dt>
                    <dd>{{ $progress['required'] }}</dd>
                </div>
                <div>
                    <dt>Approved hours</dt>
                    <dd>{{ $progress['approved'] }}</dd>
                </div>
                <div>
                    <dt>Remaining hours</dt>
                    <dd>{{ $progress['remaining'] }}</dd>
                </div>
                <div>
                    <dt>Waiting for review</dt>
                    <dd>{{ $progress['pending'] }}</dd>
                </div>
            </dl>
            <p class="field-hint" style="margin-top: 0.9rem;">Remaining hours go down when an admin approves your entries.</p>
        </div>
    @endif

    <form method="GET" action="{{ route('dtr.index') }}" class="toolbar">
        <div class="field-group">
            <label for="from" class="field-label">From</label>
            <input id="from" type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="field field-auto">
        </div>
        <div class="field-group">
            <label for="to" class="field-label">To</label>
            <input id="to" type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="field field-auto">
        </div>
        <button type="submit" class="btn btn-secondary">Apply filter</button>
        <a href="{{ route('dtr.index') }}" class="link" style="align-self:center;">Reset</a>

        <span class="toolbar-spacer"></span>
        <a href="{{ route('dtr.create') }}" class="btn btn-primary">Add time entry</a>
    </form>

    @error('from') <p class="field-error">{{ $message }}</p> @enderror
    @error('to') <p class="field-error">{{ $message }}</p> @enderror

    <p class="summary-line">Approved hours in this list: <strong>{{ $approvedHours }}</strong></p>

    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        @if ($isAdmin)
                            <th>Student</th>
                            <th>Student ID</th>
                        @endif
                        <th>Date</th>
                        <th>Time in</th>
                        <th>Time out</th>
                        <th>Hours</th>
                        <th>Task</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entries as $entry)
                        <tr>
                            @if ($isAdmin)
                                <td>{{ $entry->user->name }}</td>
                                <td class="num">{{ \App\Support\StudentId::display($entry->user->student_id, auth()->user()) }}</td>
                            @endif
                            <td class="num">{{ $entry->entry_date }}</td>
                            <td class="num">{{ $entry->time_in }}</td>
                            <td class="num">{{ $entry->time_out }}</td>
                            <td class="num">{{ round(\App\Support\Hours::minutes($entry->time_in, $entry->time_out) / 60, 2) }}</td>
                            <td class="cell-wrap">{{ $entry->task_description }}</td>
                            <td><x-status-badge :status="$entry->status" /></td>
                            <td>
                                <div class="row-actions">
                                    @can('update', $entry)
                                        <a href="{{ route('dtr.edit', $entry) }}" class="link">Edit</a>
                                    @endcan
                                    @can('delete', $entry)
                                        <form method="POST" action="{{ route('dtr.destroy', $entry) }}">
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
                            <td colspan="{{ $isAdmin ? 9 : 7 }}" class="empty-row">No time records found. Add an entry for each day you report for OJT.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
