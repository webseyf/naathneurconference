@extends('layouts.admin')

@section('title', 'Partnership Proposals')
@section('header_title', 'Institutional Cooperation & Sponsorship Desk')

@section('content')

<div class="space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Partnership Proposals</h2>
            <p class="text-xs text-gray-500">Inquiries and proposals from organizations, institutions, and community foundations.</p>
        </div>
        <a href="{{ route('admin.inquiries.contact') }}" class="btn-secondary !text-xs font-semibold">
            View Contact Messages &rarr;
        </a>
    </div>

    {{-- Filter bar --}}
    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex items-center gap-2">
        <a href="{{ route('admin.inquiries.partnerships') }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ !request('status') ? 'bg-primary-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            All Proposals
        </a>
        <a href="{{ route('admin.inquiries.partnerships', ['status' => 'pending']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'pending' ? 'bg-yellow-500 text-white' : 'bg-yellow-50 text-yellow-800 hover:bg-yellow-100' }}">
            Pending
        </a>
        <a href="{{ route('admin.inquiries.partnerships', ['status' => 'under_review']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'under_review' ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-800 hover:bg-blue-100' }}">
            Under Review
        </a>
        <a href="{{ route('admin.inquiries.partnerships', ['status' => 'accepted']) }}" class="px-3 py-1 rounded-full text-xs font-semibold {{ request('status') === 'accepted' ? 'bg-green-600 text-white' : 'bg-green-50 text-green-800 hover:bg-green-100' }}">
            Accepted
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider border-b border-gray-200 text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Organization & Contact</th>
                        <th class="py-3 px-4">Partnership Area</th>
                        <th class="py-3 px-4">Country</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Submitted</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($inquiries as $p)
                    <tr class="hover:bg-gray-50/80">
                        <td class="py-3.5 px-4">
                            <strong class="font-serif font-bold text-sm text-primary-950 block">{{ $p->organization_name }}</strong>
                            <span class="text-gray-500 text-[11px]">{{ $p->contact_person }} ({{ $p->email }})</span>
                        </td>
                        <td class="py-3.5 px-4 text-gray-700 font-semibold">{{ $p->partnership_type }}</td>
                        <td class="py-3.5 px-4 text-gray-700">{{ $p->country }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $p->status === 'accepted' ? 'bg-green-100 text-green-800' : ($p->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($p->status === 'under_review' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800')) }}">
                                {{ str_replace('_', ' ', $p->status) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-gray-400 text-[11px]">{{ $p->created_at->diffForHumans() }}</td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('admin.inquiries.partnerships.show', $p) }}" class="inline-flex items-center px-2.5 py-1 rounded bg-primary-50 text-primary-700 hover:bg-primary-100 font-semibold text-[11px] border border-primary-200">
                                Review Proposal &rarr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-400">No partnership proposals recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $inquiries->links() }}
        </div>
    </div>

</div>

@endsection

