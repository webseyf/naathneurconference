<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use App\Models\Document;
use App\Models\LeadershipProfile;
use App\Models\NewsArticle;
use App\Models\Programme;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();

        // 3 verified leadership profiles
        $leaders = LeadershipProfile::where('is_active', true)
            ->orderBy('display_order')
            ->take(3)
            ->get();

        // Upcoming General Conference
        $conference = Conference::where('status', 'upcoming')
            ->orderBy('start_date')
            ->first();

        // Programmes / focus areas
        $programmes = Programme::where('status', 'published')
            ->orderBy('display_order')
            ->take(6)
            ->get();

        // Latest published news/communiqués
        $latestNews = NewsArticle::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        // Featured public documents
        $documents = Document::where('is_public', true)
            ->orderByDesc('created_at')
            ->take(4)
            ->get();

        return view('public.home', compact('settings', 'leaders', 'conference', 'programmes', 'latestNews', 'documents'));
    }
}
