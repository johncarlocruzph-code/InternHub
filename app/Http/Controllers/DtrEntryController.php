<?php

namespace App\Http\Controllers;

use App\Models\DtrEntry;
use App\Support\Hours;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class DtrEntryController extends Controller
{
    private const MESSAGES = [
        'entry_date.unique' => 'You already logged this date. Edit that entry or choose another date.',
        'entry_date.before_or_equal' => 'The date cannot be in the future.',
        'time_out.after' => 'Time out must be later than time in.',
    ];

    public function index(Request $request)
    {
        $user = $request->user();

        $filters = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $query = DtrEntry::with('user')->latest('entry_date');

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        if (! empty($filters['from'])) {
            $query->where('entry_date', '>=', $filters['from']);
        }

        if (! empty($filters['to'])) {
            $query->where('entry_date', '<=', $filters['to']);
        }

        $entries = $query->get();

        $progress = null;

        if ($user->role !== 'admin' && $user->required_hours !== null) {
            $own = DtrEntry::where('user_id', $user->id)->get();
            $approved = Hours::total($own->where('status', 'approved'));
            $pending = Hours::total($own->where('status', 'pending'));

            $progress = [
                'required' => $user->required_hours,
                'approved' => $approved,
                'pending' => $pending,
                'remaining' => max(round($user->required_hours - $approved, 2), 0),
            ];
        }

        return view('dtr.index', [
            'entries' => $entries,
            'filters' => $filters,
            'approvedHours' => Hours::total($entries->where('status', 'approved')),
            'progress' => $progress,
        ]);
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
        ], self::MESSAGES);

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
        ], self::MESSAGES);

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
