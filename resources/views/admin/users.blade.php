<x-app-layout>
    <x-slot name="header">
        <h2>Users</h2>
        <p>Full student IDs are visible to admins only.</p>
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
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td class="num">{{ \App\Support\StudentId::display($user->student_id, auth()->user()) }}</td>
                            <td class="num">{{ $user->created_at->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
