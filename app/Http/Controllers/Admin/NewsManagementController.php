<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\NewsArticle;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsManagementController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = NewsArticle::with(['category', 'author'])->latest();

        if ($status) {
            $query->where('status', $status);
        }

        $articles = $query->paginate(15)->withQueryString();

        return view('admin.news.index', compact('articles', 'status'));
    }

    public function create()
    {
        $categories = NewsCategory::all();
        return view('admin.news.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:news_categories,id',
            'title' => 'required|string|max:200',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'author_name' => 'required|string|max:100',
            'department' => 'required|string|max:100',
            'status' => 'required|in:draft,pending_review,published,archived',
            'is_featured' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
        ]);

        if ($validated['status'] === 'published' && !auth()->user()->canApproveContent()) {
            return back()->with('error', 'You do not have permission to publish articles directly. Please save as Draft or Pending Review.');
        }

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['created_by'] = auth()->id();

        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            $validated['featured_image'] = $request->file('image')->store('news', 'public');
        }

        $article = NewsArticle::create($validated);

        ActivityLog::record('news_created', "Created news article: {$article->title} [{$article->status}]");

        return redirect()->route('admin.news.index')->with('success', 'Article created successfully.');
    }

    public function edit(NewsArticle $news)
    {
        $categories = NewsCategory::all();
        return view('admin.news.edit', ['article' => $news, 'categories' => $categories]);
    }

    public function update(Request $request, NewsArticle $news)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:news_categories,id',
            'title' => 'required|string|max:200',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'author_name' => 'required|string|max:100',
            'department' => 'required|string|max:100',
            'status' => 'required|in:draft,pending_review,published,archived',
            'is_featured' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
        ]);

        if ($validated['status'] === 'published' && !auth()->user()->canApproveContent()) {
            return back()->with('error', 'You do not have permission to publish articles directly.');
        }

        $validated['is_featured'] = $request->boolean('is_featured');

        if ($validated['status'] === 'published' && !$news->published_at) {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            if ($news->featured_image && Storage::disk('public')->exists($news->featured_image)) {
                Storage::disk('public')->delete($news->featured_image);
            }
            $validated['featured_image'] = $request->file('image')->store('news', 'public');
        }

        $news->update($validated);

        ActivityLog::record('news_updated', "Updated news article: {$news->title} [{$news->status}]");

        return redirect()->route('admin.news.index')->with('success', 'Article updated.');
    }

    public function destroy(NewsArticle $news)
    {
        $title = $news->title;
        if ($news->featured_image && Storage::disk('public')->exists($news->featured_image)) {
            Storage::disk('public')->delete($news->featured_image);
        }
        $news->delete();

        ActivityLog::record('news_deleted', "Deleted news article: {$title}");

        return redirect()->route('admin.news.index')->with('success', 'Article deleted.');
    }
}
