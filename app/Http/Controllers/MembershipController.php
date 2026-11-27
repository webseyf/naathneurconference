<?php

namespace App\Http\Controllers;

use App\Mail\MembershipApplicationReceived;
use App\Models\MembershipApplication;
use App\Models\MembershipCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MembershipController extends Controller
{
    public function index()
    {
        $categories = MembershipCategory::where('is_active', true)->get();
        return view('public.membership', compact('categories'));
    }

    public function showApplicationForm(Request $request)
    {
        $categories = MembershipCategory::where('is_active', true)->get();
        $selectedCategory = $request->query('category');
        return view('public.membership-apply', compact('categories', 'selectedCategory'));
    }

    public function apply(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:membership_categories,id',
            'full_name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'telephone' => 'required|string|max:50',
            'country' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
            'occupation' => 'nullable|string|max:150',
            'statement_of_intent' => 'required|string|min:20|max:2000',
            'privacy_consent' => 'accepted',
        ], [
            'privacy_consent.accepted' => 'You must acknowledge and accept the privacy notice to proceed.',
            'statement_of_intent.required' => 'Please provide a brief statement of intent explaining your dedication to the Assembly’s goals.',
        ]);

        $referenceNo = MembershipApplication::generateReferenceNo();

        $application = MembershipApplication::create([
            'reference_no' => $referenceNo,
            'category_id' => $validated['category_id'],
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
            'country' => $validated['country'],
            'city' => $validated['city'] ?? null,
            'occupation' => $validated['occupation'] ?? null,
            'statement_of_intent' => $validated['statement_of_intent'],
            'privacy_consent' => true,
            'status' => 'pending',
        ]);

        try {
            $recipients = [
                'Nyajesusnyayecu@gmail.com',
                'info@naathnuerassembly.com',
                'drrebecca@naathnuerassembly.com',
            ];
            Mail::to($recipients)->send(new MembershipApplicationReceived($application));
            Log::info("Membership Application [{$referenceNo}] email dispatched to official inboxes for {$validated['full_name']}");
        } catch (\Throwable $e) {
            Log::error("Failed to dispatch Membership Application email: " . $e->getMessage());
        }

        return redirect()->route('membership.confirmation', ['ref' => $referenceNo])
            ->with('success', 'Your membership application has been received and queued for administrative review.');
    }

    public function confirmation(Request $request)
    {
        $ref = $request->query('ref');
        $application = null;
        if ($ref) {
            $application = MembershipApplication::where('reference_no', $ref)->with('category')->first();
        }

        return view('public.membership-confirmation', compact('application', 'ref'));
    }
}
