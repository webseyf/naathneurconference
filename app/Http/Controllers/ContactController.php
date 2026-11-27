<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiryReceived;
use App\Mail\PartnershipInquiryReceived;
use App\Models\ContactInquiry;
use App\Models\PartnershipInquiry;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();
        $inquiryCategories = ContactInquiry::CATEGORIES;
        $partnershipTypes = PartnershipInquiry::TYPES;

        return view('public.contact', compact('settings', 'inquiryCategories', 'partnershipTypes'));
    }

    public function submitInquiry(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'telephone' => 'nullable|string|max:50',
            'inquiry_category' => 'required|string|max:100',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|min:10|max:3000',
        ]);

        $inquiry = ContactInquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'] ?? null,
            'inquiry_category' => $validated['inquiry_category'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'unread',
        ]);

        try {
            $recipients = [
                'Nyajesusnyayecu@gmail.com',
                'info@naathnuerassembly.com',
                'drrebecca@naathnuerassembly.com',
            ];
            Mail::to($recipients)->send(new ContactInquiryReceived($inquiry));
            Log::info("Contact Inquiry email dispatched to official inboxes for {$inquiry->name} ({$inquiry->email})");
        } catch (\Throwable $e) {
            Log::error("Failed to dispatch Contact Inquiry email: " . $e->getMessage());
        }

        return back()->with('success', 'Thank you for contacting the Secretariat. Your inquiry has been transmitted to the appropriate office.');
    }

    public function submitPartnership(Request $request)
    {
        $validated = $request->validate([
            'organization_name' => 'required|string|max:200',
            'contact_person' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'telephone' => 'nullable|string|max:50',
            'country' => 'required|string|max:100',
            'partnership_type' => 'required|string|max:100',
            'proposal_summary' => 'required|string|min:20|max:3000',
        ]);

        $partnership = PartnershipInquiry::create([
            'organization_name' => $validated['organization_name'],
            'contact_person' => $validated['contact_person'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'] ?? null,
            'country' => $validated['country'],
            'partnership_type' => $validated['partnership_type'],
            'proposal_summary' => $validated['proposal_summary'],
            'status' => 'pending',
        ]);

        try {
            $recipients = [
                'Nyajesusnyayecu@gmail.com',
                'info@naathnuerassembly.com',
                'drrebecca@naathnuerassembly.com',
            ];
            Mail::to($recipients)->send(new PartnershipInquiryReceived($partnership));
            Log::info("Partnership Inquiry email dispatched to official inboxes for {$partnership->organization_name}");
        } catch (\Throwable $e) {
            Log::error("Failed to dispatch Partnership Inquiry email: " . $e->getMessage());
        }

        return back()->with('success', 'Thank you. Your partnership proposal has been submitted to the Executive Office of International Engagement.');
    }
}
