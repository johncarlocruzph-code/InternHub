<div class="form-row">
    <div class="field-group">
        <label for="entry_date" class="field-label">Date</label>
        <input id="entry_date" name="entry_date" type="date" value="{{ old('entry_date', $entry?->entry_date) }}" class="field">
        @error('entry_date') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="field-group">
        <label for="time_in" class="field-label">Time in</label>
        <input id="time_in" name="time_in" type="time" value="{{ old('time_in', $entry?->time_in) }}" class="field">
        @error('time_in') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="field-group">
        <label for="time_out" class="field-label">Time out</label>
        <input id="time_out" name="time_out" type="time" value="{{ old('time_out', $entry?->time_out) }}" class="field">
        @error('time_out') <p class="field-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="field-group">
    <label for="task_description" class="field-label">What did you work on?</label>
    <textarea id="task_description" name="task_description" rows="4" class="field">{{ old('task_description', $entry?->task_description) }}</textarea>
    <p class="field-hint">Up to 500 characters.</p>
    @error('task_description') <p class="field-error">{{ $message }}</p> @enderror
</div>
