<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $categories = Document::CATEGORIES;
        $selectedCategory = $request->query('category');
        $search = $request->query('q');

        $query = Document::where('is_public', true)->orderByDesc('created_at');

        if ($selectedCategory && array_key_exists($selectedCategory, $categories)) {
            $query->where('category', $selectedCategory);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $documents = $query->paginate(12)->withQueryString();

        return view('public.documents', compact('documents', 'categories', 'selectedCategory', 'search'));
    }

    public function download(string $slug)
    {
        $document = Document::where('slug', $slug)->firstOrFail();

        // Check if public or authenticated admin
        if (!$document->is_public && !auth()->check()) {
            abort(403, 'This document is restricted to authorized Assembly leadership.');
        }

        $document->increment('download_count');

        // Check if file exists on disk
        if (Storage::disk('public')->exists($document->file_path)) {
            return Storage::disk('public')->download($document->file_path, $document->file_name);
        }

        // If placeholder file or file not yet uploaded by admin, return friendly message
        return back()->with('info', "The document '{$document->title}' is recorded in the official Assembly library and will be available for direct download once digital archiving is completed by the Secretariat.");
    }
}
