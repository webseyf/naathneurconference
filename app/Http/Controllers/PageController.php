<?php

namespace App\Http\Controllers;

use App\Models\InstitutionalPage;
use App\Models\LeadershipProfile;
use App\Models\Programme;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        $page = InstitutionalPage::where('slug', 'about')->first();
        $leaders = LeadershipProfile::where('is_active', true)->orderBy('display_order')->get();
        return view('public.about', compact('page', 'leaders'));
    }

    public function historyHeritage()
    {
        $page = InstitutionalPage::where('slug', 'history-heritage')->first();
        return view('public.history-heritage', compact('page'));
    }

    public function governance()
    {
        $page = InstitutionalPage::where('slug', 'governance')->first();
        $leaders = LeadershipProfile::where('is_active', true)->orderBy('display_order')->get();
        return view('public.governance', compact('page', 'leaders'));
    }

    public function leadership()
    {
        $leaders = LeadershipProfile::where('is_active', true)->orderBy('display_order')->get();
        return view('public.leadership', compact('leaders'));
    }

    public function books()
    {
        $books = \App\Models\BookOrder::getOfficialBooks();
        return view('public.books', compact('books'));
    }

    public function bookDetail(string $slug)
    {
        $book = \App\Models\BookOrder::findBook($slug);
        if (!$book) {
            abort(404, 'Book publication not found in the official library.');
        }

        $otherBooks = collect(\App\Models\BookOrder::getOfficialBooks())
            ->filter(fn($b) => $b['slug'] !== $slug)
            ->values();

        return view('public.book-detail', compact('book', 'otherBooks'));
    }

    public function gallery()
    {
        return view('public.gallery');
    }

    public function programmes()
    {
        $programmes = Programme::where('status', 'published')->orderBy('display_order')->get();
        return view('public.programmes', compact('programmes'));
    }

    public function programmeDetail(string $slug)
    {
        $programme = Programme::where('slug', $slug)->firstOrFail();
        $relatedProgrammes = Programme::where('id', '!=', $programme->id)
            ->where('status', 'published')
            ->take(3)
            ->get();
        return view('public.programme-detail', compact('programme', 'relatedProgrammes'));
    }

    public function womenYouth()
    {
        $programme = Programme::where('slug', 'womens-and-youth-participation')->first();
        return view('public.women-youth', compact('programme'));
    }

    public function partnerships()
    {
        return view('public.partnerships');
    }

    public function privacy()
    {
        $page = InstitutionalPage::where('slug', 'privacy')->first();
        return view('public.privacy', compact('page'));
    }
}
