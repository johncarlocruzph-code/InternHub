<x-app-layout>
    <x-slot name="header">
        <h2>Users</h2>
        <p>New registrations stay pending until you approve them. Full student IDs are visible to admins only.</p>
    </x-slot>

    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Student ID</th>
                        <th>OJT hours</th>
                        <th>Registered</th>
                        <th>Account</th>
                        <th>Review</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td class="num">{{ \App\Support\StudentId::display($user->student_id, auth()->user()) }}</td>
                            <td class="num">
                                @if ($user->required_hours !== null)
                                    {{ $approvedHours[$user->id] ?? 0 }} / {{ $user->required_hours }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="num">{{ $user->created_at->format('Y-m-d') }}</td>
                            <td><x-status-badge :status="$user->account_status" /></td>
                            <td>
                                @if ($user->role !== 'admin')
                                    <div class="row-actions">
                                        @if ($user->account_status !== 'approved')
                                            <form method="POST" action="{{ route('admin.users.review', $user) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="link-ok">Approve</button>
                                            </form>
                                        @endif
                                        @if ($user->account_status !== 'rejected')
                                            <form method="POST" action="{{ route('admin.users.review', $user) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="link-danger">Reject</button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
