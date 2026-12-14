<x-app-layout>
    <x-slot name="header">
        <h2>Admin overview</h2>
        <p>What needs your review, and where to manage everything else.</p>
    </x-slot>

    <div class="card">
        <div class="list-row">
            <div>
                <h3>New accounts</h3>
                <p>{{ $pendingUsers }} {{ $pendingUsers === 1 ? 'account is' : 'accounts are' }} waiting for approval.</p>
            </div>
            <a href="{{ route('admin.users') }}" class="btn btn-primary btn-sm">Review accounts</a>
        </div>
        <div class="list-row">
            <div>
                <h3>Time records</h3>
                <p>{{ $pendingDtr }} {{ $pendingDtr === 1 ? 'entry is' : 'entries are' }} waiting for review.</p>
            </div>
            <a href="{{ route('admin.dtr') }}" class="btn btn-primary btn-sm">Review time records</a>
        </div>
        <div class="list-row">
            <div>
                <h3>Documents</h3>
                <p>{{ $pendingDocuments }} {{ $pendingDocuments === 1 ? 'document is' : 'documents are' }} waiting for review.</p>
            </div>
            <a href="{{ route('admin.documents') }}" class="btn btn-primary btn-sm">Review documents</a>
        </div>
        <div class="list-row">
            <div>
                <h3>Users</h3>
                <p>{{ $studentCount }} registered {{ $studentCount === 1 ? 'student' : 'students' }}.</p>
            </div>
            <a href="{{ route('admin.users') }}" class="btn btn-secondary btn-sm">View users</a>
        </div>
        <div class="list-row">
            <div>
                <h3>Security log</h3>
                <p>Failed logins, lockouts, and blocked requests.</p>
            </div>
            <a href="{{ route('admin.security-log') }}" class="btn btn-secondary btn-sm">Open log</a>
        </div>
    </div>
</x-app-layout>
