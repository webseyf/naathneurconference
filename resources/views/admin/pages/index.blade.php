@extends('layouts.admin')

@section('title', 'Institutional Pages')
@section('header_title', 'Institutional Content & Approval Workflow')

@section('content')

<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Institutional Pages</h2>
            <p class="text-xs text-gray-500">Manage permanent institutional texts, mission statements, and editorial content.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider border-b border-gray-200 text-[10px]">
                    <tr>
                        <th class="py-3.5 px-4">Page Title & Slug</th>
                        <th class="py-3.5 px-4">Publication Status</th>
                        <th class="py-3.5 px-4">Published Date</th>
                        <th class="py-3.5 px-4">Last Updated</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pages as $page)
                    <tr class="hover:bg-gray-50/80">
                        <td class="py-4 px-4">
                            <strong class="font-serif font-bold text-sm text-primary-950 block">{{ $page->title }}</strong>
                            <span class="text-gray-400 font-mono text-[11px]">/{{ $page->slug }}</span>
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $page->status === 'published' ? 'bg-green-100 text-green-800 border border-green-200' : ($page->status === 'pending_review' ? 'bg-blue-100 text-blue-800 border border-blue-200' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ str_replace('_', ' ', $page->status) }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-gray-600">
                            {{ $page->published_at ? $page->published_at->format('M d, Y') : 'Not yet published' }}
                        </td>
                        <td class="py-4 px-4 text-gray-400 text-[11px]">
                            {{ $page->updated_at->diffForHumans() }}
                        </td>
                        <td class="py-4 px-4 text-right">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="inline-flex items-center px-3 py-1 rounded bg-primary-50 text-primary-700 hover:bg-primary-100 font-semibold text-[11px] border border-primary-200">
                                Edit & Workflow &rarr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-400">No pages registered.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

