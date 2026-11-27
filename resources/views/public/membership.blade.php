@extends('layouts.public')

@section('title', 'Membership Information | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Learn about membership categories, eligibility, benefits and procedures for joining the Naath Nuer Leadership Global Assembly.')

@section('content')

{{-- Header Banner --}}
<div class="bg-gradient-to-r from-primary-950 via-primary-900 to-primary-850 text-white py-16 border-b-2 border-gold-500/40">
    <div class="container-institutional">
        <div class="max-w-3xl space-y-3">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-400">Community Participation</span>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white">
                Assembly Membership
            </h1>
            <p class="text-sm sm:text-base text-gray-200">
                Connecting global community leaders, scholars, delegates, and supporters in shared commitment to good governance, cultural heritage, and unity.
            </p>
        </div>
    </div>
</div>

<div class="py-16 bg-white">
    <div class="container-institutional">
        
        {{-- Intro & Overview --}}
        <div class="max-w-3xl space-y-4 mb-16">
            <span class="text-xs font-bold text-gold-600 uppercase tracking-widest">Participation Framework</span>
            <h2 class="text-2xl sm:text-3xl font-serif font-bold text-primary-950">
                Joining the Assembly
            </h2>
            <p class="text-xs sm:text-sm text-gray-700 leading-relaxed">
                The Naath Nuer Leadership Global Assembly invites committed individuals, community organizations, youth leaders, and researchers to participate in our international forums and strategic initiatives.
            </p>
            <div class="p-4 bg-surface rounded-xl border border-surface-border text-xs text-gray-700 space-y-1">
                <strong class="font-bold text-primary-950 block">Membership Procedures & Review:</strong>
                <p>
                    All membership applications undergo administrative review by the Membership Department. Upon review and approval, members receive an official Assembly registration credential number (<code>NGA-MBR-XXXX</code>).
                </p>
            </div>
        </div>

        {{-- Categories Grid --}}
        <div class="space-y-6 mb-16">
            <h3 class="text-xl font-serif font-bold text-primary-950">
                Membership Categories
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($categories as $cat)
                <div class="card-institutional p-6 flex flex-col justify-between space-y-6 border-2 border-surface-border hover:border-gold-400 transition-colors">
                    <div class="space-y-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-primary-100 text-primary-850">
                            Assembly Tier
                        </span>
                        <h4 class="font-serif font-bold text-lg text-primary-950">
                            {{ $cat->name }}
                        </h4>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            {{ $cat->description }}
                        </p>

                        @if($cat->eligibility_criteria)
                        <div class="pt-3 border-t border-surface-border text-xs">
                            <strong class="text-gray-900 block font-semibold mb-1">Eligibility Criteria:</strong>
                            <p class="text-gray-600 leading-relaxed">{{ $cat->eligibility_criteria }}</p>
                        </div>
                        @endif

                        @if($cat->benefits)
                        <div class="pt-2 text-xs">
                            <strong class="text-gray-900 block font-semibold mb-1">Participation Benefits:</strong>
                            <p class="text-gray-600 leading-relaxed">{{ $cat->benefits }}</p>
                        </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-surface-border space-y-4">
                        <div class="text-[11px] text-gray-500">
                            <span class="block font-semibold text-gray-700">Dues / Fee Policy:</span>
                            <span>{{ $cat->fee_display }}</span>
                        </div>
                        <a href="{{ route('membership.apply', ['category' => $cat->id]) }}" class="btn-primary-blue !py-2.5 w-full text-center text-xs font-bold uppercase tracking-wider block">
                            Apply for this Category
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Honest Fee Policy & Terms --}}
        <div class="p-6 bg-ivory rounded-2xl border border-gold-300 max-w-4xl space-y-3 text-xs text-gray-800">
            <h4 class="font-serif font-bold text-base text-primary-950">
                Notice on Membership Dues and Payment Arrangements
            </h4>
            <p class="leading-relaxed">
                In strict adherence to institutional transparency, formal membership subscription fees and donation accounts are currently being formalized under the auspices of the Assembly charter. No online membership payments or financial transactions are solicited through this website until formally ratified and announced by the Executive Leadership.
            </p>
        </div>

    </div>
</div>

@endsection

