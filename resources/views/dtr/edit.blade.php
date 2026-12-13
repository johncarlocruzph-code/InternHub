<x-app-layout>
    <x-slot name="header">
        <h2>Edit time entry</h2>
        <p>You can change an entry while it is still pending review.</p>
    </x-slot>

    <div class="card card-pad form-narrow">
        <form method="POST" action="{{ route('dtr.update', $entry) }}">
            @csrf
            @method('PATCH')
            @include('dtr._form')

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save changes</button>
                <a href="{{ route('dtr.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
