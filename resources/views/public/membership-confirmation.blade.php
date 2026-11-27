@extends('layouts.public')

@section('title', 'Application Acknowledged | Assembly Membership')

@section('content')

<div class="py-20 bg-surface">
    <div class="container-institutional max-w-2xl">
        
        <div class="bg-white rounded-2xl border-2 border-primary-500/30 p-8 sm:p-12 shadow-institutional text-center space-y-6">
            
            <div class="w-16 h-16 rounded-full bg-primary-100 text-primary-700 mx-auto flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>

            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-widest text-primary-800 bg-primary-50 border border-primary-200 px-3 py-1 rounded-full">
                    Application Queued
                </span>
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-primary-950 pt-2">
                    Membership Application Received
                </h1>
                <p class="text-xs sm:text-sm text-gray-600">
                    Your membership application has been received and queued for review by the Membership Department.
                </p>
            </div>

            @if($ref)
            <div class="p-6 bg-surface rounded-xl border border-surface-border text-left space-y-3">
                <div class="flex items-center justify-between border-b border-surface-border pb-3">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Application Reference No.</span>
                    <strong class="text-base font-mono font-bold text-primary-800 bg-primary-50 px-3 py-1 rounded border border-primary-200">
                        {{ $ref }}
                    </strong>
                </div>

                @if($application)
                <div class="grid grid-cols-2 gap-2 text-xs text-gray-700 pt-2">
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Applicant</span>
                        <strong class="text-gray-900">{{ $application->full_name }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Category</span>
                        <span>{{ $application->category ? $application->category->name : 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Country</span>
                        <span>{{ $application->country }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Status</span>
                        <span class="text-blue-700 font-semibold bg-blue-50 px-2 py-0.5 rounded border border-blue-200">
                            {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                        </span>
                    </div>
                </div>
                @endif
            </div>
            @endif

            <div class="text-xs text-gray-600 leading-relaxed text-left p-4 bg-gray-50 border border-gray-200 rounded-xl space-y-1">
                <strong class="text-primary-900 font-semibold block">Review Procedure:</strong>
                <p>1. Keep this reference number (<strong>{{ $ref }}</strong>) safe for any status inquiries.</p>
                <p>2. The Secretariat verifies community standing and alignment with Assembly objectives. Upon approval, formal credential numbers (<code>NGA-MBR-XXXX</code>) are assigned.</p>
            </div>

            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('membership') }}" class="btn-secondary !py-2.5 !px-6 text-xs font-semibold">
                    &larr; Membership Overview
                </a>
                <a href="{{ route('home') }}" class="btn-primary-blue !py-2.5 !px-6 text-xs font-semibold">
                    Return to Homepage
                </a>
            </div>

        </div>

    </div>
</div>

@endsection

