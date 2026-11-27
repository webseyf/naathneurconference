@extends('layouts.admin')

@section('title', 'News & Communiqués Management')
@section('header_title', 'Secretariat Information & News Management')

@section('content')

<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">News Articles & Communiqués</h2>
            <p class="text-xs text-gray-500">Draft, review, schedule, and publish official Assembly announcements and statements.</p>
        </div>
        <a href="{{ route('admin.news.create') }}" class="btn-primary-blue !text-xs font-bold uppercase tracking-wider">
            + New Article
        </a>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex items-center gap-2">
        <a href="{{ route('admin.news.index') }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ !request('status') ? 'bg-primary-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            All Articles
        </a>
        <a href="{{ route('admin.news.index', ['status' => 'draft']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'draft' ? 'bg-yellow-500 text-white' : 'bg-yellow-50 text-yellow-800 hover:bg-yellow-100' }}">
            Drafts
        </a>
        <a href="{{ route('admin.news.index', ['status' => 'pending_review']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'pending_review' ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-800 hover:bg-blue-100' }}">
            Pending Review
        </a>
        <a href="{{ route('admin.news.index', ['status' => 'published']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'published' ? 'bg-green-600 text-white' : 'bg-green-50 text-green-800 hover:bg-green-100' }}">
            Published
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider border-b border-gray-200 text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Headline & Category</th>
                        <th class="py-3 px-4">Department / Issuer</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Publication Date</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($articles as $a)
                    <tr class="hover:bg-gray-50/80">
                        <td class="py-4 px-4">
                            <strong class="font-serif font-bold text-sm text-primary-950 block">{{ $a->title }}</strong>
                            <span class="text-gold-700 text-[11px] font-semibold uppercase">{{ $a->category ? $a->category->name : 'General Notice' }}</span>
                        </td>
                        <td class="py-4 px-4 text-gray-700">
                            <strong>{{ $a->department }}</strong>
                            <span class="text-gray-400 text-[11px] block">{{ $a->author_name }}</span>
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $a->status === 'published' ? 'bg-green-100 text-green-800 border border-green-200' : ($a->status === 'pending_review' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ str_replace('_', ' ', $a->status) }}
                            </span>
                            @if($a->is_featured)
                                <span class="block text-[10px] text-gold-600 font-bold mt-0.5">★ Featured</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-gray-600">
                            {{ $a->published_at ? $a->published_at->format('M d, Y') : 'Unscheduled' }}
                        </td>
                        <td class="py-4 px-4 text-right space-x-2">
                            <a href="{{ route('admin.news.edit', $a) }}" class="inline-flex items-center px-2.5 py-1 rounded bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold text-[11px]">
                                Edit
                            </a>
                            <form action="{{ route('admin.news.destroy', $a) }}" method="POST" class="inline" onsubmit="return confirm('Delete this article?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-[11px]">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-400">No news articles found under this filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $articles->links() }}
        </div>
    </div>

</div>

@endsection

