@extends('layouts.admin')

@section('title', 'Edit Page: ' . $page->title)
@section('header_title', 'Institutional Page Content Management')

@section('content')

<div class="max-w-4xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Edit: {{ $page->title }}</h2>
            <p class="text-xs text-gray-500">Route: <span class="font-mono text-primary-700">/{{ $page->slug }}</span></p>
        </div>
        <a href="{{ route('admin.pages.index') }}" class="btn-secondary !text-xs font-semibold">&larr; Back to Pages</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-sm">
        <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Page Title *</label>
                    <input type="text" name="title" required value="{{ old('title', $page->title) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Subtitle / Tagline</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $page->subtitle) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Page Content (HTML / Text) *</label>
                <textarea name="content" rows="14" required
                          class="w-full font-mono text-xs px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 leading-relaxed">{{ old('content', $page->content) }}</textarea>
                <span class="text-[11px] text-gray-400 mt-1 block">Supports standard HTML headings, lists, links, and paragraphs.</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Custom SEO Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">SEO Meta Description</label>
                    <input type="text" name="meta_description" value="{{ old('meta_description', $page->meta_description) }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 text-xs">
                </div>
            </div>

            <div class="pt-4 border-t border-gray-200 grid grid-cols-1 sm:grid-cols-2 gap-6 items-center">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Publication Approval Status *</label>
                    <select name="status" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs font-semibold">
                        <option value="draft" {{ old('status', $page->status) === 'draft' ? 'selected' : '' }}>Draft (Unpublished)</option>
                        <option value="pending_review" {{ old('status', $page->status) === 'pending_review' ? 'selected' : '' }}>Pending Review by Leadership Desk</option>
                        <option value="published" {{ old('status', $page->status) === 'published' ? 'selected' : '' }}>Published (Live on Website)</option>
                        <option value="archived" {{ old('status', $page->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                    @if(!auth()->user()->canApproveContent())
                        <span class="text-[11px] text-amber-600 block mt-1">Note: Only authorized leadership desks may set status to "Published".</span>
                    @endif
                </div>

                <div class="sm:text-right pt-4 sm:pt-0">
                    <button type="submit" class="btn-primary-blue !py-2.5 !px-8 text-xs font-bold uppercase tracking-wider">
                        Update Page & Content
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

@endsection

