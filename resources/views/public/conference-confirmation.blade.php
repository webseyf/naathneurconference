@extends('layouts.public')

@section('title', 'Registration Confirmed | General Conference 2026')

@section('content')

<div class="py-20 bg-surface">
    <div class="container-institutional max-w-2xl">
        
        <div class="bg-white rounded-2xl border-2 border-green-500/30 p-8 sm:p-12 shadow-institutional text-center space-y-6">
            
            <div class="w-16 h-16 rounded-full bg-green-100 text-green-700 mx-auto flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>

            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-widest text-green-700 bg-green-50 border border-green-200 px-3 py-1 rounded-full">
                    Registration Transmitted
                </span>
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-primary-950 pt-2">
                    Delegate Registration Acknowledged
                </h1>
                <p class="text-xs sm:text-sm text-gray-600">
                    Thank you. Your delegate registration has been entered into the General Assembly conference management registry.
                </p>
            </div>

            @if($ref)
            <div class="p-6 bg-surface rounded-xl border border-surface-border text-left space-y-3">
                <div class="flex items-center justify-between border-b border-surface-border pb-3">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Registration Reference No.</span>
                    <strong class="text-base font-mono font-bold text-primary-800 bg-primary-50 px-3 py-1 rounded border border-primary-200">
                        {{ $ref }}
                    </strong>
                </div>

                @if($registration)
                <div class="grid grid-cols-2 gap-2 text-xs text-gray-700 pt-2">
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Delegate Name</span>
                        <strong class="text-gray-900">{{ $registration->full_name }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Category</span>
                        <span>{{ $registration->delegate_category }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Country</span>
                        <span>{{ $registration->country }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold">Status</span>
                        <span class="text-yellow-700 font-semibold bg-yellow-50 px-2 py-0.5 rounded border border-yellow-200">
                            {{ ucfirst($registration->status) }}
                        </span>
                    </div>
                </div>
                @endif
            </div>
            @endif

            <div class="text-xs text-gray-600 leading-relaxed text-left p-4 bg-blue-50 border border-blue-200 rounded-xl space-y-1">
                <strong class="text-primary-900 font-semibold block">Important Next Steps:</strong>
                <p>1. Please save your reference number (<strong>{{ $ref }}</strong>) for all communications with the Secretariat.</p>
                <p>2. The Conference Steering Committee reviews registrations on a rolling basis. Official badge collection and venue arrival details will be dispatched prior to the convening date.</p>
            </div>

            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('conference') }}" class="btn-secondary !py-2.5 !px-6 text-xs font-semibold">
                    &larr; Back to Conference Details
                </a>
                <a href="{{ route('home') }}" class="btn-primary-blue !py-2.5 !px-6 text-xs font-semibold">
                    Return to Homepage
                </a>
            </div>

        </div>

    </div>
</div>

@endsection

