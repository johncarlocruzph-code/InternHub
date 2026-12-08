<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    private const TYPES = [
        'weekly_report' => 'Weekly report',
        'certificate' => 'Certificate',
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in(array_keys(self::TYPES))],
            'status' => ['nullable', Rule::in(['pending', 'approved', 'rejected'])],
        ]);

        $query = Document::with('user')->latest();

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        if (! empty($filters['q'])) {
            $query->where('title', 'like', '%' . $filters['q'] . '%');
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return view('documents.index', [
            'documents' => $query->get(),
            'types' => self::TYPES,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return view('documents.create', ['types' => self::TYPES]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(array_keys(self::TYPES))],
            'file' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:2048'],
        ]);

        $document = new Document();
        $document->user_id = $request->user()->id;
        $document->title = $validated['title'];
        $document->type = $validated['type'];
        $document->path = $request->file('file')->store('documents');
        $document->save();

        return redirect()->route('documents.index');
    }

    public function download(Document $document)
    {
        Gate::authorize('view', $document);

        abort_unless(Storage::exists($document->path), 404);

        return Storage::download($document->path, Str::slug($document->title) . '.pdf');
    }

    public function destroy(Document $document)
    {
        Gate::authorize('delete', $document);

        Storage::delete($document->path);
        $document->delete();

        return redirect()->route('documents.index');
    }
}
