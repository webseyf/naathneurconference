<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Programme;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProgrammeManagementController extends Controller
{
    public function index()
    {
        $programmes = Programme::orderBy('display_order')->get();
        return view('admin.programmes.index', compact('programmes'));
    }

    public function create()
    {
        return view('admin.programmes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'focus_area' => 'required|string|max:100',
            'summary' => 'required|string|max:500',
            'description' => 'nullable|string',
            'strategic_objectives' => 'nullable|string',
            'status' => 'required|in:draft,pending_review,published,archived',
            'display_order' => 'integer',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['display_order'] = (int)$request->input('display_order', 0);

        $programme = Programme::create($validated);

        ActivityLog::record('programme_created', "Created programme: {$programme->title}");

        return redirect()->route('admin.programmes.index')->with('success', 'Programme created successfully.');
    }

    public function edit(Programme $programme)
    {
        return view('admin.programmes.edit', compact('programme'));
    }

    public function update(Request $request, Programme $programme)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'focus_area' => 'required|string|max:100',
            'summary' => 'required|string|max:500',
            'description' => 'nullable|string',
            'strategic_objectives' => 'nullable|string',
            'status' => 'required|in:draft,pending_review,published,archived',
            'display_order' => 'integer',
        ]);

        $validated['display_order'] = (int)$request->input('display_order', 0);

        $programme->update($validated);

        ActivityLog::record('programme_updated', "Updated programme: {$programme->title}");

        return redirect()->route('admin.programmes.index')->with('success', 'Programme updated.');
    }

    public function destroy(Programme $programme)
    {
        $title = $programme->title;
        $programme->delete();

        ActivityLog::record('programme_deleted', "Deleted programme: {$title}");

        return redirect()->route('admin.programmes.index')->with('success', 'Programme deleted.');
    }
}
