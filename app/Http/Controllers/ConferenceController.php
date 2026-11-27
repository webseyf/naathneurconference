<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Mail\DelegateRegistrationReceived;
use App\Models\Conference;
use App\Models\DelegateRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ConferenceController extends Controller
{
    public function index()
    {
        // Upcoming conference or latest featured conference
        $conference = Conference::where('status', 'upcoming')
            ->orderBy('start_date')
            ->with(['agendas', 'speakers'])
            ->first();

        if (!$conference) {
            $conference = Conference::orderByDesc('start_date')->with(['agendas', 'speakers'])->first();
        }

        // Past conferences (only approved completed conferences, excluding unpublished drafts)
        $pastConferences = Conference::where('status', 'completed')
            ->where('is_featured', true)
            ->where('id', '!=', $conference ? $conference->id : 0)
            ->get();

        return view('public.conference', compact('conference', 'pastConferences'));
    }

    public function showRegistrationForm()
    {
        $conference = Conference::where('status', 'upcoming')->first();
        return view('public.conference-register', compact('conference'));
    }

    public function registerDelegate(Request $request)
    {
        $validated = $request->validate([
            'conference_id' => 'required|exists:conferences,id',
            'full_name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'telephone' => 'required|string|max:50',
            'country' => 'required|string|max:100',
            'organization' => 'nullable|string|max:150',
            'delegate_category' => 'required|string|max:100',
            'message' => 'nullable|string|max:1000',
            'privacy_consent' => 'accepted',
        ], [
            'privacy_consent.accepted' => 'You must acknowledge and accept the privacy notice to proceed.',
        ]);

        $conference = Conference::findOrFail($validated['conference_id']);
        if (!$conference->registration_open) {
            return back()->with('error', 'Delegate registration for this conference is currently closed.');
        }

        $referenceNo = DelegateRegistration::generateReferenceNo();

        $registration = DelegateRegistration::create([
            'conference_id' => $conference->id,
            'reference_no' => $referenceNo,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
            'country' => $validated['country'],
            'organization' => $validated['organization'] ?? null,
            'delegate_category' => $validated['delegate_category'],
            'message' => $validated['message'] ?? null,
            'privacy_consent' => true,
            'status' => 'pending',
        ]);

        // Dispatch official notification emails to leadership and secretariat inboxes
        try {
            $recipients = [
                'Nyajesusnyayecu@gmail.com',
                'info@naathnuerassembly.com',
                'drrebecca@naathnuerassembly.com',
            ];
            Mail::to($recipients)->send(new DelegateRegistrationReceived($registration));
            Log::info("Delegate Registration [{$referenceNo}] email dispatched to official inboxes");
        } catch (\Throwable $e) {
            Log::error("Failed to dispatch Delegate Registration email: " . $e->getMessage());
        }

        return redirect()->route('conference.confirmation', ['ref' => $referenceNo])
            ->with('success', 'Your delegate registration has been submitted successfully.');
    }

    public function confirmation(Request $request)
    {
        $ref = $request->query('ref');
        $registration = null;
        if ($ref) {
            $registration = DelegateRegistration::where('reference_no', $ref)->with('conference')->first();
        }

        return view('public.conference-confirmation', compact('registration', 'ref'));
    }
}
