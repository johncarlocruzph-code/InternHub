<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DtrEntry;
use App\Models\User;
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
        return view('admin.users', [
            'users' => User::orderBy('name')->get(),
        ]);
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
