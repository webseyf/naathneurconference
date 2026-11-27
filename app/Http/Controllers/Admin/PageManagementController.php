<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\InstitutionalPage;
use Illuminate\Http\Request;

class PageManagementController extends Controller
{
    public function index()
    {
        $pages = InstitutionalPage::with(['creator', 'editor'])->latest()->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function edit(InstitutionalPage $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, InstitutionalPage $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'required|string',
            'meta_title' => 'nullable|string|max:150',
            'meta_description' => 'nullable|string|max:300',
            'status' => 'required|in:draft,pending_review,published,archived',
        ]);

        // Enforcement: Content author cannot approve own content to 'published' unless authorized
        if ($validated['status'] === 'published' && !auth()->user()->canApproveContent()) {
            return back()->with('error', 'You do not hold permission to publish institutional content. You may set status to "Pending Review".');
        }

        if ($validated['status'] === 'published' && !$page->published_at) {
            $validated['published_at'] = now();
        }

        $validated['updated_by'] = auth()->id();

        $page->update($validated);

        ActivityLog::record('page_updated', "Updated institutional page: {$page->slug} [{$page->status}]");

        return redirect()->route('admin.pages.index')->with('success', "Page '{$page->title}' updated successfully.");
    }
}
