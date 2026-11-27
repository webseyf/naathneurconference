@extends('layouts.admin')

@section('title', 'Membership Applications')
@section('header_title', 'Membership Department Registry')

@section('content')

<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Membership Applications</h2>
            <p class="text-xs text-gray-500">Review community membership submissions, verify eligibility, and assign membership credentials.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.membership.members') }}" class="btn-secondary !text-xs font-semibold">
                Approved Members Registry
            </a>
            <a href="{{ route('admin.membership.export') }}" class="btn-primary-blue !text-xs font-bold uppercase tracking-wider inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Export Applications CSV</span>
            </a>
        </div>
    </div>

    {{-- Filter bar --}}
    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.membership.index') }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ !request('status') ? 'bg-primary-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                All Applications
            </a>
            <a href="{{ route('admin.membership.index', ['status' => 'pending']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'pending' ? 'bg-yellow-500 text-white' : 'bg-yellow-50 text-yellow-800 hover:bg-yellow-100' }}">
                Pending
            </a>
            <a href="{{ route('admin.membership.index', ['status' => 'under_review']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'under_review' ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-800 hover:bg-blue-100' }}">
                Under Review
            </a>
            <a href="{{ route('admin.membership.index', ['status' => 'approved']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'approved' ? 'bg-green-600 text-white' : 'bg-green-50 text-green-800 hover:bg-green-100' }}">
                Approved
            </a>
        </div>

        <form action="{{ route('admin.membership.index') }}" method="GET" class="w-full md:w-64">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name, ref, email..."
                   class="w-full px-3 py-1.5 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-primary-500">
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider border-b border-gray-200 text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Ref No</th>
                        <th class="py-3 px-4">Applicant</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Location</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Applied</th>
                        <th class="py-3 px-4 text-right">Review Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($applications as $app)
                    <tr class="hover:bg-gray-50/80">
                        <td class="py-3.5 px-4 font-mono font-bold text-primary-850">
                            <a href="{{ route('admin.membership.show', $app) }}" class="hover:underline">
                                {{ $app->reference_no }}
                            </a>
                        </td>
                        <td class="py-3.5 px-4">
                            <strong class="text-gray-900 block font-semibold">{{ $app->full_name }}</strong>
                            <span class="text-gray-400 text-[11px]">{{ $app->email }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-gray-700 font-medium">
                            {{ $app->category ? $app->category->name : 'N/A' }}
                        </td>
                        <td class="py-3.5 px-4 text-gray-700">
                            {{ $app->country }}
                            @if($app->city)
                                <span class="text-gray-400 text-[11px] block">{{ $app->city }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $app->status === 'approved' ? 'bg-green-100 text-green-800' : ($app->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($app->status === 'under_review' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800')) }}">
                                {{ str_replace('_', ' ', $app->status) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-gray-400 text-[11px]">
                            {{ $app->created_at->format('M d, Y') }}
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('admin.membership.show', $app) }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-primary-50 text-primary-700 hover:bg-primary-100 font-semibold text-[11px] border border-primary-200">
                                Review Details &rarr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray-400">No applications found under this view.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $applications->links() }}
        </div>
    </div>

</div>

@endsection

