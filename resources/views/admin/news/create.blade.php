@extends('layouts.admin')

@section('title', 'Draft New Article')
@section('header_title', 'Create News Article or Notice')

@section('content')

<div class="max-w-4xl space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-serif font-bold text-gray-900">New Article / Communiqué</h2>
        <a href="{{ route('admin.news.index') }}" class="btn-secondary !text-xs font-semibold">&larr; Back to News</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-sm">
        <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Article Category *</label>
                    <select name="category_id" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Headline Title *</label>
                    <input type="text" name="title" required value="{{ old('title') }}" placeholder="Official Notice Headline"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Issuing Department *</label>
                    <input type="text" name="department" required value="{{ old('department', 'General Secretariat') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Author / Signatory *</label>
                    <input type="text" name="author_name" required value="{{ old('author_name', 'Secretariat Information Bureau') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Lead Excerpt (Summary)</label>
                <textarea name="excerpt" rows="2"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                          placeholder="Brief 1-2 sentence lead summary...">{{ old('excerpt') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Full Statement Content *</label>
                <textarea name="content" rows="10" required
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 leading-relaxed"
                          placeholder="Full text of the announcement or communiqué...">{{ old('content') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Featured Image (Optional)</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                       class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2 items-center">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Publication Status *</label>
                    <select name="status" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs font-semibold">
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft (Private)</option>
                        <option value="pending_review" {{ old('status') == 'pending_review' ? 'selected' : '' }}>Pending Review</option>
                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                        <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>

                <div class="pt-4 sm:pt-0">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold">
                        <input type="checkbox" name="is_featured" value="1" class="rounded border-gray-300 text-primary-600">
                        <span>Feature on News Index Top</span>
                    </label>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-200">
                <button type="submit" class="btn-primary-blue !py-2.5 !px-6 text-xs font-bold uppercase tracking-wider">
                    Save Article Record
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

