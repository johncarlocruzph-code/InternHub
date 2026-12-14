<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DtrEntry;
use App\Models\User;
use App\Support\Hours;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('admin.index', [
            'studentCount' => User::where('role', 'student')->count(),
            'pendingUsers' => User::where('account_status', 'pending')->count(),
            'pendingDtr' => DtrEntry::where('status', 'pending')->count(),
            'pendingDocuments' => Document::where('status', 'pending')->count(),
        ]);
    }

    public function dtr(): View
    {
        return view('admin.dtr', [
            'entries' => DtrEntry::with('user')->latest('entry_date')->get(),
        ]);
    }

    public function documents(): View
    {
        return view('admin.documents', [
            'documents' => Document::with('user')->latest()->get(),
        ]);
    }

    public function users(): View
    {
        $approvedHours = DtrEntry::where('status', 'approved')
            ->get()
            ->groupBy('user_id')
            ->map(fn ($group) => Hours::total($group));

        return view('admin.users', [
            'users' => User::orderByRaw("CASE account_status WHEN 'pending' THEN 0 ELSE 1 END")
                ->orderBy('name')
                ->get(),
            'approvedHours' => $approvedHours,
        ]);
    }

    public function reviewUser(Request $request, User $user): RedirectResponse
    {
        abort_if($user->role === 'admin', 403);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
        ]);

        $user->account_status = $validated['status'];
        $user->save();

        return redirect()->route('admin.users');
    }

    public function reviewDtr(Request $request, DtrEntry $dtrEntry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
        ]);

        $dtrEntry->status = $validated['status'];
        $dtrEntry->save();

        return redirect()->route('admin.dtr');
    }

    public function reviewDocument(Request $request, Document $document): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
        ]);

        $document->status = $validated['status'];
        $document->save();

        return redirect()->route('admin.documents');
    }
}
