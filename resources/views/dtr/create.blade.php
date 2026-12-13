<x-app-layout>
    <x-slot name="header">
        <h2>Add time entry</h2>
        <p>Record one working day. An admin reviews it after you save.</p>
    </x-slot>

    <div class="card card-pad form-narrow">
        <form method="POST" action="{{ route('dtr.store') }}">
            @csrf
            @include('dtr._form', ['entry' => null])

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save entry</button>
                <a href="{{ route('dtr.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
