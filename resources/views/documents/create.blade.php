<x-app-layout>
    <x-slot name="header">
        <h2>Upload document</h2>
        <p>PDF files only, up to 2 MB.</p>
    </x-slot>

    <div class="card card-pad form-narrow">
        <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="field-group">
                <label for="title" class="field-label">Title</label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" class="field">
                @error('title') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field-group">
                <label for="type" class="field-label">Type</label>
                <select id="type" name="type" class="field">
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('type') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field-group">
                <label for="file" class="field-label">PDF file</label>
                <input id="file" name="file" type="file" accept="application/pdf" class="field">
                @error('file') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Upload</button>
                <a href="{{ route('documents.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
