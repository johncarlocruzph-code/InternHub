<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DtrEntry;
use App\Support\Hours;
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

        $approvedHours = Hours::total((clone $entries)->where('status', 'approved')->get());
        $pendingHours = Hours::total((clone $entries)->where('status', 'pending')->get());

        $required = $isAdmin ? null : $user->required_hours;
        $remaining = $required !== null ? max(round($required - $approvedHours, 2), 0) : null;
        $percent = ($required !== null && $required > 0)
            ? (int) min(round(($approvedHours / $required) * 100), 100)
            : 0;

        return view('dashboard', [
            'isAdmin' => $isAdmin,
            'approvedHours' => $approvedHours,
            'pendingHours' => $pendingHours,
            'requiredHours' => $required,
            'remainingHours' => $remaining,
            'percent' => $percent,
            'pendingEntries' => (clone $entries)->where('status', 'pending')->count(),
            'documentCount' => (clone $documents)->count(),
            'recent' => (clone $entries)->with('user')->latest('entry_date')->limit(5)->get(),
        ]);
    }
}
