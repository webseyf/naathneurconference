@extends('layouts.public')

@section('title', 'Programmes & Strategic Initiatives | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Explore the strategic focus areas, community initiatives and educational programmes of the Naath Nuer Leadership Global Assembly.')

@section('content')

{{-- Header Banner --}}
<div class="relative bg-gradient-to-br from-primary-950 via-primary-900 to-primary-850 text-white py-16 sm:py-20 border-b-2 border-gold-500/40 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(#d4af37_1px,transparent_1px)] [background-size:24px_24px] opacity-10"></div>
    <div class="container-institutional relative z-10">
        <div class="max-w-3xl space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold-500/20 border border-gold-400/40 text-gold-300 text-xs font-bold uppercase tracking-widest">
                <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
                Official Assembly Initiatives
            </div>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight">
                Programmes & Strategic Initiatives
            </h1>
            <p class="text-sm sm:text-base text-gray-200 leading-relaxed max-w-2xl">
                Dedicated action frameworks for leadership excellence, Thok Nath linguistic and cultural preservation, youth mentorship, and sustainable community advancement worldwide.
            </p>
        </div>
    </div>
</div>

{{-- Main Content --}}
<div class="py-16 bg-surface">
    <div class="container-institutional">
        
        {{-- Section Introduction --}}
        <div class="max-w-3xl space-y-3 mb-12">
            <span class="text-xs font-bold text-gold-600 uppercase tracking-widest">Strategic Framework</span>
            <h2 class="text-2xl sm:text-4xl font-serif font-bold text-primary-950">
                Assembly Core Thematic Pillars
            </h2>
            <p class="text-xs sm:text-sm text-gray-700 leading-relaxed">
                The Assembly coordinates initiatives across six core thematic areas. In accordance with institutional integrity, the objectives presented represent the Assembly’s strategic programme focus, clearly distinguished from individual completed project assessments.
            </p>
        </div>

        {{-- Programmes Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($programmes as $programme)
            <div class="group relative bg-white rounded-2xl border border-surface-border p-7 flex flex-col justify-between space-y-6 shadow-sm hover:shadow-xl hover:border-gold-400/80 transition-all duration-300">
                
                {{-- Decorative top accent line --}}
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-primary-900 via-gold-500 to-primary-900 rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>

                <div class="space-y-4">
                    {{-- Focus Badge & Icon --}}
                    <div class="flex items-center justify-between">
                        <span class="badge-institutional bg-primary-50 text-primary-800 border border-primary-200 text-[11px] font-bold">
                            {{ $programme->focus_area }}
                        </span>
                        <div class="w-10 h-10 rounded-xl bg-gold-500/10 border border-gold-500/20 text-gold-600 flex items-center justify-center font-serif font-bold text-sm group-hover:scale-110 group-hover:bg-gold-500 group-hover:text-primary-950 transition-all">
                            ✦
                        </div>
                    </div>

                    {{-- Title --}}
                    <h3 class="font-serif font-bold text-xl text-primary-950 group-hover:text-primary-700 transition leading-snug">
                        {{ $programme->title }}
                    </h3>

                    {{-- Summary --}}
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        {{ $programme->summary }}
                    </p>

                    @if($programme->strategic_objectives)
                    <div class="pt-3 border-t border-gray-100">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block mb-1.5">Strategic Highlights:</span>
                        <p class="text-xs text-gray-600 line-clamp-2 leading-relaxed">
                            {{ Str::limit(strip_tags($programme->strategic_objectives), 120) }}
                        </p>
                    </div>
                    @endif
                </div>

                {{-- Card Action --}}
                <div class="pt-4 border-t border-surface-border">
                    <a href="{{ route('programmes.detail', $programme->slug) }}" class="btn-secondary !text-xs !py-2.5 w-full text-center font-bold block group-hover:!border-gold-500 group-hover:!text-primary-950">
                        Explore Full Scope & Objectives &rarr;
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Institutional Collaboration Banner --}}
        <div class="mt-16 rounded-3xl bg-gradient-to-r from-primary-950 via-primary-900 to-primary-950 border border-gold-500/30 p-8 sm:p-12 text-white relative overflow-hidden shadow-institutional">
            <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-gold-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-3">
                    <span class="text-xs font-bold text-gold-400 uppercase tracking-widest">Cooperation & Grants</span>
                    <h3 class="text-2xl sm:text-3xl font-serif font-bold text-white">
                        Partner with Assembly Programme Units
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-300 leading-relaxed">
                        Are you an educational body, cultural foundation, or development partner interested in coordinating on any of our strategic pillars? Submit an official institutional partnership proposal.
                    </p>
                </div>
                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3">
                    <a href="{{ route('partnerships') }}" class="btn-gold !py-3 w-full text-center text-xs font-bold uppercase tracking-wider shadow-md">
                        Submit Cooperation Proposal &rarr;
                    </a>
                    <a href="{{ route('documents') }}" class="btn-secondary !py-3 w-full text-center text-xs font-bold text-white border-white/30 hover:bg-white/10">
                        Download Policy Frameworks
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
