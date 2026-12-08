<div class="mb-4">
    <label for="entry_date" class="block text-sm font-medium text-gray-700">Date</label>
    <input id="entry_date" name="entry_date" type="date"
           value="{{ old('entry_date', $entry?->entry_date) }}"
           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    @error('entry_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="time_in" class="block text-sm font-medium text-gray-700">Time in</label>
    <input id="time_in" name="time_in" type="time"
           value="{{ old('time_in', $entry?->time_in) }}"
           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    @error('time_in') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="time_out" class="block text-sm font-medium text-gray-700">Time out</label>
    <input id="time_out" name="time_out" type="time"
           value="{{ old('time_out', $entry?->time_out) }}"
           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    @error('time_out') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="task_description" class="block text-sm font-medium text-gray-700">Task description</label>
    <textarea id="task_description" name="task_description" rows="4"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('task_description', $entry?->task_description) }}</textarea>
    @error('task_description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
