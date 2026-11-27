<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BookOrder;
use App\Models\Conference;
use App\Models\ContactInquiry;
use App\Models\DelegateRegistration;
use App\Models\Document;
use App\Models\InstitutionalPage;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\NewsArticle;
use App\Models\PartnershipInquiry;

class DashboardController extends Controller
{
    public function index()
    {
        $metrics = [
            'total_applications' => MembershipApplication::count(),
            'approved_members' => Member::count(),
            'pending_applications' => MembershipApplication::where('status', 'pending')->count(),
            'conference_registrations' => DelegateRegistration::count(),
            'pending_delegates' => DelegateRegistration::where('status', 'pending')->count(),
            'book_orders_count' => BookOrder::count(),
            'pending_book_orders' => BookOrder::where('status', 'Pending Verification')->count(),
            'published_news' => NewsArticle::where('status', 'published')->count(),
            'draft_news' => NewsArticle::where('status', 'draft')->count(),
            'documents_count' => Document::count(),
            'contact_inquiries_unread' => ContactInquiry::where('status', 'unread')->count(),
            'partnership_inquiries_pending' => PartnershipInquiry::where('status', 'pending')->count(),
        ];

        $recentRegistrations = DelegateRegistration::with('conference')->latest()->take(5)->get();
        $recentBookOrders = BookOrder::latest()->take(5)->get();
        $recentApplications = MembershipApplication::with('category')->latest()->take(5)->get();
        $recentInquiries = ContactInquiry::latest()->take(5)->get();
        $recentActivities = ActivityLog::with('user')->latest()->take(5)->get();
        $upcomingConference = Conference::where('status', 'upcoming')->orderBy('start_date')->first();

        return view('admin.dashboard', compact(
            'metrics',
            'recentRegistrations',
            'recentBookOrders',
            'recentApplications',
            'recentInquiries',
            'recentActivities',
            'upcomingConference'
        ));
    }
}
