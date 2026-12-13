<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DtrEntry;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->role === 'admin';

        $entries = DtrEntry::query();
        $documents = Document::query();

        if (! $isAdmin) {
            $entries->where('user_id', $user->id);
            $documents->where('user_id', $user->id);
        }

        $toMinutes = fn (string $time): int => ((int) substr($time, 0, 2)) * 60 + (int) substr($time, 3, 2);

        $approvedMinutes = (clone $entries)
            ->where('status', 'approved')
            ->get()
            ->sum(fn ($entry) => $toMinutes($entry->time_out) - $toMinutes($entry->time_in));

        return view('dashboard', [
            'approvedHours' => round($approvedMinutes / 60, 2),
            'pendingEntries' => (clone $entries)->where('status', 'pending')->count(),
            'documentCount' => (clone $documents)->count(),
            'recent' => (clone $entries)->with('user')->latest('entry_date')->limit(5)->get(),
            'isAdmin' => $isAdmin,
        ]);
    }
}
