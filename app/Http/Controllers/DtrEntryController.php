<?php

namespace App\Http\Controllers;

use App\Models\DtrEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class DtrEntryController extends Controller
{
    public function index(Request $request)
    {
        $query = DtrEntry::with('user')->latest('entry_date');

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return view('dtr.index', ['entries' => $query->get()]);
    }

    public function create()
    {
        return view('dtr.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'entry_date' => [
                'required', 'date_format:Y-m-d', 'before_or_equal:today',
                Rule::unique('dtr_entries', 'entry_date')->where('user_id', $request->user()->id),
            ],
            'time_in' => ['required', 'date_format:H:i'],
            'time_out' => ['required', 'date_format:H:i', 'after:time_in'],
            'task_description' => ['required', 'string', 'max:500'],
        ]);

        $entry = new DtrEntry();
        $entry->user_id = $request->user()->id;
        $entry->entry_date = $validated['entry_date'];
        $entry->time_in = $validated['time_in'];
        $entry->time_out = $validated['time_out'];
        $entry->task_description = $validated['task_description'];
        $entry->save();

        return redirect()->route('dtr.index');
    }

    public function edit(DtrEntry $dtrEntry)
    {
        Gate::authorize('update', $dtrEntry);

        return view('dtr.edit', ['entry' => $dtrEntry]);
    }

    public function update(Request $request, DtrEntry $dtrEntry)
    {
        Gate::authorize('update', $dtrEntry);

        $validated = $request->validate([
            'entry_date' => [
                'required', 'date_format:Y-m-d', 'before_or_equal:today',
                Rule::unique('dtr_entries', 'entry_date')
                    ->where('user_id', $request->user()->id)
                    ->ignore($dtrEntry->id),
            ],
            'time_in' => ['required', 'date_format:H:i'],
            'time_out' => ['required', 'date_format:H:i', 'after:time_in'],
            'task_description' => ['required', 'string', 'max:500'],
        ]);

        $dtrEntry->entry_date = $validated['entry_date'];
        $dtrEntry->time_in = $validated['time_in'];
        $dtrEntry->time_out = $validated['time_out'];
        $dtrEntry->task_description = $validated['task_description'];
        $dtrEntry->save();

        return redirect()->route('dtr.index');
    }

    public function destroy(DtrEntry $dtrEntry)
    {
        Gate::authorize('delete', $dtrEntry);

        $dtrEntry->delete();

        return redirect()->route('dtr.index');
    }
}
