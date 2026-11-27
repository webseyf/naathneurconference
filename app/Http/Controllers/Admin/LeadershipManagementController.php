<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LeadershipProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LeadershipManagementController extends Controller
{
    public function index()
    {
        $leaders = LeadershipProfile::orderBy('display_order')->get();
        return view('admin.leadership.index', compact('leaders'));
    }

    public function create()
    {
        return view('admin.leadership.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'position' => 'required|string|max:150',
            'office_category' => 'required|string|max:50',
            'biography' => 'nullable|string',
            'responsibilities' => 'nullable|string',
            'public_email' => 'nullable|email|max:150',
            'public_phone' => 'nullable|string|max:50',
            'photo' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['display_order'] = (int)$request->input('display_order', 0);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('leadership', 'public');
            $validated['photo_path'] = $path;
        }

        $leader = LeadershipProfile::create($validated);

        ActivityLog::record('leader_created', "Added leadership profile: {$leader->name} ({$leader->position})");

        return redirect()->route('admin.leadership.index')->with('success', 'Leadership profile created successfully.');
    }

    public function edit(LeadershipProfile $leadership)
    {
        return view('admin.leadership.edit', ['leader' => $leadership]);
    }

    public function update(Request $request, LeadershipProfile $leadership)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'position' => 'required|string|max:150',
            'office_category' => 'required|string|max:50',
            'biography' => 'nullable|string',
            'responsibilities' => 'nullable|string',
            'public_email' => 'nullable|email|max:150',
            'public_phone' => 'nullable|string|max:50',
            'photo' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['display_order'] = (int)$request->input('display_order', 0);

        if ($request->hasFile('photo')) {
            if ($leadership->photo_path && Storage::disk('public')->exists($leadership->photo_path)) {
                Storage::disk('public')->delete($leadership->photo_path);
            }
            $path = $request->file('photo')->store('leadership', 'public');
            $validated['photo_path'] = $path;
        }

        $leadership->update($validated);

        ActivityLog::record('leader_updated', "Updated leadership profile: {$leadership->name}");

        return redirect()->route('admin.leadership.index')->with('success', 'Leadership profile updated.');
    }

    public function destroy(LeadershipProfile $leadership)
    {
        $name = $leadership->name;
        if ($leadership->photo_path && Storage::disk('public')->exists($leadership->photo_path)) {
            Storage::disk('public')->delete($leadership->photo_path);
        }
        $leadership->delete();

        ActivityLog::record('leader_deleted', "Deleted leadership profile: {$name}");

        return redirect()->route('admin.leadership.index')->with('success', 'Leadership profile deleted.');
    }
}
