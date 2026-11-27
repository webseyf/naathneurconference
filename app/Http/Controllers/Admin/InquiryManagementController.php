<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactInquiry;
use App\Models\PartnershipInquiry;
use Illuminate\Http\Request;

class InquiryManagementController extends Controller
{
    public function contactInquiries(Request $request)
    {
        $status = $request->query('status');
        $query = ContactInquiry::latest();

        if ($status) {
            $query->where('status', $status);
        }

        $inquiries = $query->paginate(20)->withQueryString();

        return view('admin.inquiries.contact', compact('inquiries', 'status'));
    }

    public function showContact(ContactInquiry $inquiry)
    {
        if ($inquiry->status === 'unread') {
            $inquiry->update(['status' => 'read']);
        }
        return view('admin.inquiries.contact-show', compact('inquiry'));
    }

    public function updateContact(Request $request, ContactInquiry $inquiry)
    {
        $validated = $request->validate([
            'status' => 'required|in:unread,read,replied,archived',
            'admin_response' => 'nullable|string',
        ]);

        if ($validated['status'] === 'replied' && !$inquiry->responded_at) {
            $validated['responded_at'] = now();
        }

        $inquiry->update($validated);

        ActivityLog::record('contact_inquiry_updated', "Updated contact inquiry #{$inquiry->id} status to {$inquiry->status}");

        return back()->with('success', 'Inquiry status updated.');
    }

    public function partnershipInquiries(Request $request)
    {
        $status = $request->query('status');
        $query = PartnershipInquiry::latest();

        if ($status) {
            $query->where('status', $status);
        }

        $inquiries = $query->paginate(20)->withQueryString();

        return view('admin.inquiries.partnerships', compact('inquiries', 'status'));
    }

    public function showPartnership(PartnershipInquiry $inquiry)
    {
        return view('admin.inquiries.partnership-show', compact('inquiry'));
    }

    public function updatePartnership(Request $request, PartnershipInquiry $inquiry)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,under_review,accepted,declined',
            'admin_notes' => 'nullable|string',
        ]);

        $inquiry->update($validated);

        ActivityLog::record('partnership_inquiry_updated', "Updated partnership inquiry from {$inquiry->organization_name} to {$inquiry->status}");

        return back()->with('success', 'Partnership proposal status updated.');
    }
}
