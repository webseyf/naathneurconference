@extends('layouts.admin')

@section('title', 'Review Application: ' . $application->reference_no)
@section('header_title', 'Membership Application Review')

@section('content')

<div class="max-w-4xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Application {{ $application->reference_no }}</h2>
            <p class="text-xs text-gray-500">Submitted on {{ $application->created_at->format('F d, Y \a\t H:i') }}</p>
        </div>
        <a href="{{ route('admin.membership.index') }}" class="btn-secondary !text-xs font-semibold">&larr; Back to Applications</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        {{-- Applicant Details Card --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm space-y-4 text-xs">
                <h3 class="font-serif font-bold text-base text-primary-950 pb-2 border-b border-gray-100">
                    Applicant Information
                </h3>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Full Name</span>
                        <strong class="text-gray-900 text-sm font-semibold">{{ $application->full_name }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Membership Tier</span>
                        <span class="text-primary-800 font-semibold">{{ $application->category ? $application->category->name : 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Email Address</span>
                        <a href="mailto:{{ $application->email }}" class="text-primary-700 hover:underline">{{ $application->email }}</a>
                    </div>
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Telephone</span>
                        <span class="text-gray-800">{{ $application->telephone }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Country & City</span>
                        <span class="text-gray-800">{{ $application->country }}{{ $application->city ? ', ' . $application->city : '' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Profession / Role</span>
                        <span class="text-gray-800">{{ $application->occupation ?? 'Not Specified' }}</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100">
                    <span class="text-gray-400 block text-[10px] uppercase font-bold mb-2">Statement of Intent & Community Commitment</span>
                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 text-gray-800 leading-relaxed whitespace-pre-line text-xs">
                        {{ $application->statement_of_intent }}
                    </div>
                </div>

                @if($application->memberRecord)
                <div class="p-4 bg-green-50 border border-green-200 rounded-xl space-y-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-green-700 block">Formal Member Record Created</span>
                    <p class="text-green-950 font-mono font-bold text-sm">Member ID: {{ $application->memberRecord->membership_no }}</p>
                    <span class="text-[11px] text-green-700 block">Active Member since {{ $application->memberRecord->joined_date ? $application->memberRecord->joined_date->format('M d, Y') : '' }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Review Action & Admin Notes --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm space-y-4 text-xs">
                <h3 class="font-serif font-bold text-base text-primary-950 pb-2 border-b border-gray-100">
                    Administrative Action
                </h3>

                <form action="{{ route('admin.membership.status', $application) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Application Status
                        </label>
                        <select name="status" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs">
                            <option value="pending" {{ $application->status === 'pending' ? 'selected' : '' }}>Pending Review</option>
                            <option value="under_review" {{ $application->status === 'under_review' ? 'selected' : '' }}>Under Review</option>
                            <option value="approved" {{ $application->status === 'approved' ? 'selected' : '' }}>Approved (Generates Member ID)</option>
                            <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="suspended" {{ $application->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                            <option value="archived" {{ $application->status === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Internal Department Notes
                        </label>
                        <textarea name="admin_notes" rows="4"
                                  class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs"
                                  placeholder="Record verification notes, committee recommendations or internal comments...">{{ old('admin_notes', $application->admin_notes) }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="btn-primary-blue !py-2.5 w-full text-xs font-bold uppercase tracking-wider">
                            Update Application Decision
                        </button>
                    </div>
                </form>

                @if($application->reviewed_by)
                <div class="pt-4 border-t border-gray-100 text-[11px] text-gray-400">
                    Last reviewed by <strong>{{ $application->reviewer ? $application->reviewer->name : 'Administrator' }}</strong> on {{ $application->reviewed_at ? $application->reviewed_at->format('M d, Y H:i') : '' }}
                </div>
                @endif
            </div>
        </div>

    </div>
</div>

@endsection

