@extends('layouts.admin')

@section('title', 'Partnership Proposal #' . $inquiry->id)
@section('header_title', 'Review Partnership Proposal')

@section('content')

<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-serif font-bold text-gray-900">{{ $inquiry->organization_name }}</h2>
        <a href="{{ route('admin.inquiries.partnerships') }}" class="btn-secondary !text-xs font-semibold">&larr; Back to Proposals</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-sm space-y-6 text-xs">
        <div class="grid grid-cols-2 gap-4 pb-4 border-b border-gray-100">
            <div>
                <span class="text-gray-400 block text-[10px] uppercase font-bold">Organization</span>
                <strong class="text-gray-900 text-sm font-semibold">{{ $inquiry->organization_name }}</strong>
            </div>
            <div>
                <span class="text-gray-400 block text-[10px] uppercase font-bold">Contact Person</span>
                <strong class="text-gray-900">{{ $inquiry->contact_person }}</strong>
            </div>
            <div>
                <span class="text-gray-400 block text-[10px] uppercase font-bold">Email Address</span>
                <a href="mailto:{{ $inquiry->email }}" class="text-primary-700 hover:underline">{{ $inquiry->email }}</a>
            </div>
            <div>
                <span class="text-gray-400 block text-[10px] uppercase font-bold">Country / Phone</span>
                <span>{{ $inquiry->country }} ({{ $inquiry->telephone ?? 'No phone' }})</span>
            </div>
        </div>

        <div>
            <span class="text-gray-400 block text-[10px] uppercase font-bold mb-1">Partnership Area</span>
            <span class="px-2.5 py-1 rounded bg-primary-100 text-primary-800 font-bold uppercase text-[11px] inline-block">
                {{ $inquiry->partnership_type }}
            </span>
        </div>

        <div>
            <span class="text-gray-400 block text-[10px] uppercase font-bold mb-1">Proposal Summary</span>
            <div class="p-5 bg-surface rounded-xl border border-surface-border text-gray-800 leading-relaxed text-xs sm:text-sm whitespace-pre-line">
                {{ $inquiry->proposal_summary }}
            </div>
        </div>

        <form action="{{ route('admin.inquiries.partnerships.update', $inquiry) }}" method="POST" class="pt-4 border-t border-gray-100 space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Update Status</label>
                <select name="status" class="w-full sm:w-64 px-3 py-2 rounded-lg border border-gray-300 text-xs">
                    <option value="pending" {{ $inquiry->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="under_review" {{ $inquiry->status === 'under_review' ? 'selected' : '' }}>Under Review</option>
                    <option value="accepted" {{ $inquiry->status === 'accepted' ? 'selected' : '' }}>Accepted / Proceeding to MoU</option>
                    <option value="declined" {{ $inquiry->status === 'declined' ? 'selected' : '' }}>Declined</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Executive Notes</label>
                <textarea name="admin_notes" rows="3"
                          class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs"
                          placeholder="Record review notes, assigned liaisons or committee instructions...">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
            </div>

            <div>
                <button type="submit" class="btn-primary-blue !py-2 !px-6 text-xs font-bold uppercase tracking-wider">
                    Update Proposal Decision
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

