<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Conference;
use App\Models\ConferenceAgenda;
use App\Models\ConferenceSpeaker;
use App\Models\DelegateRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ConferenceManagementController extends Controller
{
    public function index()
    {
        $conferences = Conference::withCount('registrations')->orderByDesc('start_date')->paginate(10);
        return view('admin.conferences.index', compact('conferences'));
    }

    public function create()
    {
        return view('admin.conferences.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'edition' => 'nullable|string|max:100',
            'theme' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'location' => 'required|string|max:150',
            'venue' => 'nullable|string|max:200',
            'description' => 'nullable|string',
            'status' => 'required|in:upcoming,ongoing,completed,postponed,cancelled',
            'registration_open' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . date('Y', strtotime($validated['start_date']));
        $validated['registration_open'] = $request->boolean('registration_open');
        $validated['is_featured'] = $request->boolean('is_featured');

        $conference = Conference::create($validated);

        ActivityLog::record('conference_created', "Created conference: {$conference->title}");

        return redirect()->route('admin.conferences.index')->with('success', 'Conference created successfully.');
    }

    public function edit(Conference $conference)
    {
        $conference->load(['agendas', 'speakers']);
        return view('admin.conferences.edit', compact('conference'));
    }

    public function update(Request $request, Conference $conference)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'edition' => 'nullable|string|max:100',
            'theme' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'location' => 'required|string|max:150',
            'venue' => 'nullable|string|max:200',
            'description' => 'nullable|string',
            'status' => 'required|in:upcoming,ongoing,completed,postponed,cancelled',
            'registration_open' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $validated['registration_open'] = $request->boolean('registration_open');
        $validated['is_featured'] = $request->boolean('is_featured');

        $conference->update($validated);

        ActivityLog::record('conference_updated', "Updated conference: {$conference->title}");

        return redirect()->route('admin.conferences.index')->with('success', 'Conference updated successfully.');
    }

    public function destroy(Conference $conference)
    {
        $title = $conference->title;
        $conference->delete();

        ActivityLog::record('conference_deleted', "Deleted conference: {$title}");

        return redirect()->route('admin.conferences.index')->with('success', 'Conference deleted.');
    }

    public function delegates(Request $request, ?Conference $conference = null)
    {
        $query = DelegateRegistration::with('conference')->latest();

        if ($conference) {
            $query->where('conference_id', $conference->id);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('reference_no', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%");
            });
        }

        $delegates = $query->paginate(20)->withQueryString();
        $conferences = Conference::all();

        return view('admin.conferences.delegates', compact('delegates', 'conference', 'conferences'));
    }

    public function updateDelegateStatus(Request $request, DelegateRegistration $delegate)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected,attended',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $delegate->update($validated);

        ActivityLog::record('delegate_status_updated', "Updated delegate {$delegate->reference_no} status to {$delegate->status}");

        return back()->with('success', "Delegate status updated to {$delegate->status}.");
    }

    public function exportDelegatesCsv(?Conference $conference = null): StreamedResponse
    {
        $fileName = 'delegates-' . ($conference ? $conference->slug : 'all') . '-' . date('Ymd-His') . '.csv';

        $query = DelegateRegistration::with('conference')->orderBy('created_at');
        if ($conference) {
            $query->where('conference_id', $conference->id);
        }

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Ref No', 'Conference', 'Full Name', 'Email', 'Telephone', 'Country', 'Organization', 'Category', 'Status', 'Registered At']);

            $query->chunk(100, function ($delegates) use ($handle) {
                foreach ($delegates as $d) {
                    fputcsv($handle, [
                        $d->reference_no,
                        $d->conference ? $d->conference->title : 'N/A',
                        $d->full_name,
                        $d->email,
                        $d->telephone,
                        $d->country,
                        $d->organization,
                        $d->delegate_category,
                        $d->status,
                        $d->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}
