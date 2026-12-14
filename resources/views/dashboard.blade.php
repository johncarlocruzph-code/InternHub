<x-app-layout>
    <x-slot name="header">
        <h2>Welcome back, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h2>
        <p>
            @if ($isAdmin)
                Here is where the whole program stands today.
            @else
                Here is where your OJT hours and requirements stand today.
            @endif
        </p>
    </x-slot>

    @if (! $isAdmin && $requiredHours !== null)
        <div class="card card-pad">
            <p class="summary-line" style="margin-bottom: 0.5rem;">
                <strong>{{ $approvedHours }}</strong> of {{ $requiredHours }} hours completed ({{ $percent }}%)
            </p>

            <div style="height: 0.6rem; border-radius: 999px; background: #e3e9ef; overflow: hidden;">
                <div style="height: 100%; width: {{ $percent }}%; background: var(--accent);"></div>
            </div>

            <dl class="stat-row" style="margin-top: 1.25rem;">
                <div>
                    <dt>Required hours</dt>
                    <dd>{{ $requiredHours }}</dd>
                </div>
                <div>
                    <dt>Approved hours</dt>
                    <dd>{{ $approvedHours }}</dd>
                </div>
                <div>
                    <dt>Remaining hours</dt>
                    <dd>{{ $remainingHours }}</dd>
                </div>
                <div>
                    <dt>Waiting for review</dt>
                    <dd>{{ $pendingHours }}</dd>
                </div>
            </dl>

            @if ($pendingHours > 0)
                <p class="field-hint" style="margin-top: 1rem;">
                    If all your pending hours are approved, you will have {{ max(round($remainingHours - $pendingHours, 2), 0) }} hours left.
                </p>
            @endif
        </div>
    @else
        <div class="card card-pad">
            <dl class="stat-row">
                <div>
                    <dt>Approved hours{{ $isAdmin ? ' (all students)' : '' }}</dt>
                    <dd>{{ $approvedHours }}</dd>
                </div>
                <div>
                    <dt>Entries waiting for review</dt>
                    <dd>{{ $pendingEntries }}</dd>
                </div>
                <div>
                    <dt>Documents uploaded</dt>
                    <dd>{{ $documentCount }}</dd>
                </div>
            </dl>
        </div>
    @endif

    <div class="toolbar" style="margin-top: 1.25rem;">
        <a href="{{ route('dtr.create') }}" class="btn btn-primary">Add time entry</a>
        <a href="{{ route('documents.create') }}" class="btn btn-secondary">Upload document</a>
        @if ($isAdmin)
            <a href="{{ route('admin.dtr') }}" class="btn btn-secondary">Review time records</a>
        @endif
    </div>

    <div class="card">
        <div class="list-row">
            <h3>Recent time records</h3>
            <a href="{{ route('dtr.index') }}" class="link">View all</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        @if ($isAdmin)
                            <th>Student</th>
                        @endif
                        <th>Date</th>
                        <th>Time</th>
                        <th>Task</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recent as $entry)
                        <tr>
                            @if ($isAdmin)
                                <td>{{ $entry->user->name }}</td>
                            @endif
                            <td class="num">{{ $entry->entry_date }}</td>
                            <td class="num">{{ $entry->time_in }} to {{ $entry->time_out }}</td>
                            <td class="cell-wrap">{{ $entry->task_description }}</td>
                            <td><x-status-badge :status="$entry->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 5 : 4 }}" class="empty-row">No time records yet. Add your first entry to start your log.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
