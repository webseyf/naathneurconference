<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\MembershipCategory;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MembershipManagementController extends Controller
{
    private function checkMembershipAccess(): void
    {
        // Strict requirement: Finance Department role must NEVER gain access to private membership info
        if (!auth()->check() || !auth()->user()->canAccessMembership()) {
            abort(403, 'Access denied. The Finance Department is strictly restricted from viewing private membership records.');
        }
    }

    public function index(Request $request)
    {
        $this->checkMembershipAccess();
        $status = $request->query('status');
        $category = $request->query('category');
        $search = $request->query('q');

        $query = MembershipApplication::with('category')->latest();

        if ($status) {
            $query->where('status', $status);
        }

        if ($category) {
            $query->where('category_id', $category);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('reference_no', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%");
            });
        }

        $applications = $query->paginate(20)->withQueryString();
        $categories = MembershipCategory::all();

        return view('admin.membership.index', compact('applications', 'categories', 'status', 'category', 'search'));
    }

    public function show(MembershipApplication $application)
    {
        $this->checkMembershipAccess();
        $application->load(['category', 'reviewer', 'memberRecord']);
        return view('admin.membership.show', compact('application'));
    }

    public function updateStatus(Request $request, MembershipApplication $application)
    {
        $this->checkMembershipAccess();
        $validated = $request->validate([
            'status' => 'required|in:pending,under_review,approved,rejected,suspended,archived',
            'admin_notes' => 'nullable|string|max:1500',
        ]);

        $previousStatus = $application->status;
        $application->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'],
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        // If newly approved, create the formal Member record if not already created
        if ($validated['status'] === 'approved' && !$application->memberRecord) {
            $memberNo = Member::generateMemberNo();
            Member::create([
                'application_id' => $application->id,
                'membership_no' => $memberNo,
                'category_id' => $application->category_id,
                'full_name' => $application->full_name,
                'email' => $application->email,
                'telephone' => $application->telephone,
                'country' => $application->country,
                'status' => 'active',
                'joined_date' => now()->toDateString(),
            ]);

            ActivityLog::record('member_approved', "Approved application {$application->reference_no} and generated member {$memberNo}");
        } else {
            ActivityLog::record('membership_status_updated', "Updated application {$application->reference_no} status from {$previousStatus} to {$validated['status']}");
        }

        return redirect()->route('admin.membership.show', $application)
            ->with('success', "Membership application status updated to " . ucfirst(str_replace('_', ' ', $validated['status'])) . ".");
    }

    public function membersList(Request $request)
    {
        $this->checkMembershipAccess();
        $search = $request->query('q');
        $category = $request->query('category');

        $query = Member::with('category')->latest();

        if ($category) {
            $query->where('category_id', $category);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('membership_no', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%");
            });
        }

        $members = $query->paginate(20)->withQueryString();
        $categories = MembershipCategory::all();

        return view('admin.membership.members', compact('members', 'categories', 'search', 'category'));
    }

    public function exportCsv(): StreamedResponse
    {
        $this->checkMembershipAccess();
        $fileName = 'membership-applications-' . date('Ymd-His') . '.csv';

        $query = MembershipApplication::with('category')->orderBy('created_at');

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Ref No', 'Full Name', 'Email', 'Telephone', 'Country', 'City', 'Category', 'Status', 'Applied At']);

            $query->chunk(100, function ($apps) use ($handle) {
                foreach ($apps as $a) {
                    fputcsv($handle, [
                        $a->reference_no,
                        $a->full_name,
                        $a->email,
                        $a->telephone,
                        $a->country,
                        $a->city,
                        $a->category ? $a->category->name : 'N/A',
                        $a->status,
                        $a->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}
