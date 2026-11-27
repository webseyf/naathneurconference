<?php

namespace App\Http\Controllers;

use App\Models\NewsArticle;
use App\Models\NewsCategory;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $categories = NewsCategory::all();
        $selectedCategory = $request->query('category');
        $search = $request->query('q');

        $query = NewsArticle::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with('category')
            ->orderByDesc('published_at');

        if ($selectedCategory) {
            $query->whereHas('category', function ($q) use ($selectedCategory) {
                $q->where('slug', $selectedCategory);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $featured = null;
        if (!$search && !$selectedCategory) {
            $featured = (clone $query)->where('is_featured', true)->first();
        }

        $articles = $query->paginate(9)->withQueryString();

        return view('public.news', compact('articles', 'categories', 'selectedCategory', 'search', 'featured'));
    }

    public function show(string $slug)
    {
        $article = NewsArticle::where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with(['category', 'author'])
            ->firstOrFail();

        $relatedArticles = NewsArticle::where('id', '!=', $article->id)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('category_id', $article->category_id)
            ->take(3)
            ->get();

        return view('public.news-detail', compact('article', 'relatedArticles'));
    }
}
