<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentManagementController extends Controller
{
    public function index()
    {
        $documents = Document::with('uploader')->latest()->paginate(15);
        $categories = Document::CATEGORIES;
        return view('admin.documents.index', compact('documents', 'categories'));
    }

    public function create()
    {
        $categories = Document::CATEGORIES;
        return view('admin.documents.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'is_public' => 'boolean',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,zip|max:20480', // Max 20MB
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $fileSize = $file->getSize();
        $mimeType = $file->getMimeType();

        // Safety sanitization of filename
        $safeName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs('documents', $safeName, 'public');

        $document = Document::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(5),
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'file_name' => $originalName,
            'file_size' => $fileSize,
            'file_mime' => $mimeType,
            'is_public' => $request->boolean('is_public', true),
            'published_at' => now(),
            'uploaded_by' => auth()->id(),
        ]);

        ActivityLog::record('document_uploaded', "Uploaded institutional document: {$document->title} ({$document->category})");

        return redirect()->route('admin.documents.index')->with('success', 'Document uploaded successfully.');
    }

    public function destroy(Document $document)
    {
        $title = $document->title;
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();

        ActivityLog::record('document_deleted', "Deleted document: {$title}");

        return redirect()->route('admin.documents.index')->with('success', 'Document deleted.');
    }
}
